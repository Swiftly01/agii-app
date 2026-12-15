<?php

namespace App\Http\Controllers;

use App\Services\Products\ListingPricing;
use App\Models\Category;
use App\Models\CommissionTransaction;
use App\Models\User;
use App\Models\Marketer;
use App\Models\MarketerWithdrawal;
use App\Models\PaymentPlan;
use App\Models\Product;
use App\Models\VendorSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Services\PaystackService;
use App\Services\Marketer\ProductPostingPolicy;
use App\Services\Marketer\ReferralCommissionService;
use App\Exceptions\SubscriptionCheckoutFailed;
use App\Services\Subscription\SettlementOutcome;
use App\Services\Subscription\SubscriptionActivator;
use App\Services\Subscription\SubscriptionCheckout;
use App\Services\Subscription\SubscriptionPricing;
use App\Support\AddressRules;
use Illuminate\Validation\Rule;

class MarketerController extends Controller
{
    protected $paystackService;

    public function __construct(
        PaystackService $paystackService,
        private readonly ReferralCommissionService $commissions,
        private readonly ProductPostingPolicy $postingPolicy,
        private readonly SubscriptionPricing $subscriptionPricing,
        private readonly SubscriptionCheckout $subscriptionCheckout,
        private readonly SubscriptionActivator $subscriptionActivator,
    ) {
        $this->paystackService = $paystackService;
    }

    /**
     * Show payment checkout page
     */
     
     public function checkout(PaymentPlan $plan, Request $request)
{
    $request->validate([
        'vendor_id' => 'required|exists:vendors,id',
        'billing_cycle' => 'required|in:monthly,yearly',
        'months' => 'required|integer|min:1|max:60',
    ]);

    $vendorId = $request->vendor_id;
    $billingCycle = $request->billing_cycle;
    $months = $request->months;

    // Get the vendor
    $vendor = Vendor::findOrFail($vendorId);
    
    // Calculate total amount with VAT
    $pricing = $plan->getPriceWithVat($billingCycle, $months);

    return view('vendor.checkout', compact('plan', 'vendor', 'billingCycle', 'months', 'pricing'));
}
    public function showCheckout($vendorId, $planId, Request $request)
    {
        $vendor = User::where('user_type', 'vendor')
            ->where('id', $vendorId)
            ->firstOrFail();

        if ($vendor->referred_by !== Auth::id()) {
            abort(403);
        }

        if ($reason = $this->subscriptionCheckout->blockedReason($vendor)) {
            return redirect()->route('marketer.vendors.show', $vendor->id)->with('error', $reason);
        }

        $request->validate(['months' => ['required', 'integer', Rule::in($this->subscriptionPricing->durations())]]);

        $plan = $this->subscriptionPricing->plan((int) $planId);
        $quote = $this->subscriptionPricing->quote($plan, (int) $request->months);

        // Commission is shown on the amount after VAT is taken out, matching what is credited on activation
        $commission = $this->commissions->previewFor($quote->subtotal);
        $commissionRate = $this->commissions->rate();

        return view('marketer.vendors.checkout', compact('vendor', 'plan', 'quote', 'commission', 'commissionRate'));
    }

    /**
     * Process vendor subscription payment
     */
    public function processVendorPayment(Request $request, $vendorId)
    {
        $request->validate([
            'plan_id' => 'required|exists:payment_plans,id',
            'months' => ['required', 'integer', Rule::in($this->subscriptionPricing->durations())],
        ]);

        $vendor = User::where('user_type', 'vendor')
            ->where('id', $vendorId)
            ->firstOrFail();

        // Verify marketer owns this vendor
        if ($vendor->referred_by !== Auth::id()) {
            return redirect()->back()
                ->with('error', 'Unauthorized action. This vendor is not associated with your account.');
        }

        $marketer = Auth::user()->marketer;

        try {
            $paymentUrl = $this->subscriptionCheckout->start(
                vendor: $vendor,
                plan: $this->subscriptionPricing->plan((int) $request->plan_id),
                months: (int) $request->months,
                // The marketer pays, so Paystack receipts go to them
                payerEmail: $marketer->user->email ?? Auth::user()->email,
                callbackUrl: route('marketer.payment.callback'),
                metadata: [
                    'vendor_email' => $vendor->email,
                    'marketer_id' => $marketer->id,
                    'marketer_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                    'type' => 'marketer_payment',
                ],
            );
        } catch (SubscriptionCheckoutFailed $e) {
            return redirect()->back()
                ->with('error', 'Payment initialization failed: ' . $e->getMessage())
                ->withInput();
        }

        return redirect()->away($paymentUrl);
    }

    /**
     * Handle payment callback for marketer-initiated payments
     */
    public function handlePaymentCallback(Request $request)
    {
        $reference = $request->query('reference') ?? $request->query('trxref');

        if (! $reference) {
            Log::warning('Payment callback called without reference');

            return redirect()->route('marketer.dashboard')->with('error', 'Invalid payment reference.');
        }

        $outcome = $this->subscriptionActivator->settle($reference);
        $subscription = VendorSubscription::where('payment_reference', $reference)->first();

        if (! $subscription) {
            return redirect()->route('marketer.dashboard')->with('error', $outcome->message());
        }

        $vendorId = $subscription->user_id;

        if ($outcome === SettlementOutcome::Activated) {
            $commission = $this->commissions->previewFor((float) ($subscription->subtotal ?? $subscription->amount));

            return redirect()->route('marketer.vendors.show', $vendorId)
                ->with('success', 'Payment successful! Vendor account is now active. You earned ₦' . number_format($commission, 2) . ' commission.');
        }

        if ($outcome->isPaid()) {
            return redirect()->route('marketer.vendors.show', $vendorId)->with('success', $outcome->message());
        }

        // A failed payment goes back to the length picker, anything else waits on the vendor page
        if ($outcome === SettlementOutcome::Failed) {
            return redirect()->route('marketer.vendors.payment', $vendorId)->with('error', $outcome->message());
        }

        $flash = in_array($outcome, [SettlementOutcome::StillPending, SettlementOutcome::VerificationUnavailable], true) ? 'warning' : 'error';

        return redirect()->route('marketer.vendors.show', $vendorId)->with($flash, $outcome->message());
    }

    
    
     public function dashboard()
    {
        $user = Auth::user();

        if (!$user->isMarketer()) {
            return redirect()->route('home')->with('error', 'Access denied. Marketer account required.');
        }

        $marketer = $user->marketer;

        // Pending and rejected marketers only see their application status
        if (! $marketer?->isApproved()) {
            return view('marketer.pending-approval', compact('marketer'));
        }

        // Get recent vendors (last 10)
        $recentVendors = User::where('referred_by', Auth::id())
            ->where('user_type', 'vendor')
            ->with(['store', 'activeSubscription'])
            ->withCount('products')
            ->latest()
            ->take(10)
            ->get();

        // Get recent commissions
        $recentCommissions = CommissionTransaction::where('marketer_id', $marketer->id)
            ->with(['vendor', 'subscription'])
            ->latest()
            ->take(10)
            ->get();


        $vendors = User::where('user_type', 'vendor')
            ->where('referred_by', $user->id)
            ->get();

        // Calculate statistics
        $stats = [
            'total_vendors' => $vendors->count(),
            'active_vendors' => $vendors->where('activeSubscription', '!=', null)->count(),
            'total_earnings' => $marketer->total_earnings,
            'pending_earnings' => $marketer->pending_earnings,
            'paid_earnings' => $marketer->paid_earnings,
            'total_products' => $marketer->getTotalProductsAttribute(),
            'total_sales' => $marketer->getTotalSalesAttribute(),
        ];

        return view('marketer.dashboard', compact('marketer', 'recentVendors', 'recentCommissions', 'stats'));
    }
    
     public function requestWithdrawal(Request $request)
    {
        // Earnings keep building up, but nothing can be withdrawn until MARKETER_WITHDRAWALS_ENABLED is switched on
        if (! config('marketer.withdrawals_enabled')) {
            return response()->json([
                'success' => false,
                'message' => 'Withdrawals are not available yet. Your earnings are safe and keep building up.',
            ], 403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:5000',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        $marketer = Auth::user()->marketer;

        if ($marketer->pending_earnings < $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient pending earnings.'
            ]);
        }

        try {
            // Create withdrawal request
            $withdrawal = MarketerWithdrawal::create([
                'marketer_id' => $marketer->id,
                'amount' => $request->amount,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'status' => 'pending',
            ]);


            // Update marketer's pending earnings
            $marketer->update([
                'pending_earnings' => $marketer->pending_earnings - $request->amount
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted successfully. It will be processed within 24-48 hours.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Withdrawal request failed. Please try again.'
            ]);
        }
    }
    public function createVendor()
    {
        return view('marketer.vendors.create');
    }
    
    public function storeVendor(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'business_name' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'business_category' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'local_government' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => AddressRules::required(),
        ]);



        try {
            $marketer = Auth::user()->marketer;

            // Generate unique referral code for vendor
            $vendorReferralCode = strtoupper(Str::random(8));

            $vendor = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'user_type' => 'vendor',
                'business_name' => $request->business_name,
                'business_type' => $request->business_type,
                'business_category' => $request->business_category,
                'state' => $request->state,
                'local_government' => $request->local_government,
                'city' => $request->city,
                'address' => $request->address,
                'referral_code' => $vendorReferralCode,
                'vendor_status' => \App\Enums\VendorStatus::Approved->value,
                'vendor_approved_at' => now(),
                'referred_by' => Auth::id(),
                'email_verified_at' => now(), // Auto-verify since marketer is adding
                'terms_accepted' => true,
            ]);

            return redirect()->route('marketer.vendors.show', $vendor->id)
                ->with('success', 'Vendor created successfully. You can start adding products for them.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create vendor: ' . $e->getMessage());
        }
    }


    public function showVendorPayment($vendorId)
    {
        $vendor = User::where('user_type', 'vendor')
            ->where('id', $vendorId)
            ->firstOrFail();

        // Verify marketer owns this vendor
        if ($vendor->referred_by !== Auth::id()) {
            abort(403);
        }

        if ($reason = $this->subscriptionCheckout->blockedReason($vendor)) {
            return redirect()->route('marketer.vendors.show', $vendor->id)->with('error', $reason);
        }

        $plan = $this->subscriptionPricing->plan();
        $options = $this->subscriptionPricing->options($plan);
        $commissionRate = $this->commissions->rate();

        return view('marketer.vendors.payment', compact('vendor', 'plan', 'options', 'commissionRate'));
    }

    public function createProduct($vendorId, string $type = 'product')
    {
        $vendor = User::where('user_type', 'vendor')
            ->where('id', $vendorId)
            ->firstOrFail();

        $marketer = Auth::user()->marketer;
        if ($vendor->referred_by !== Auth::id()) {
            abort(403);
        }

        if (! $this->postingPolicy->canPostFor($vendor)) {
            return redirect()->route('marketer.vendors.show', $vendor->id)
                ->with('error', $this->postingPolicy->deniedMessage($vendor));
        }

        // Main categories of the chosen type, the same list vendors get on their own sell page
        $categories = Category::active()->mainCategories()->byType($type)->get();

        return view('marketer.products.create', compact('vendor', 'categories', 'type'));
    }
    
    
       public function storeProduct(Request $request, $vendorId)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'description' => 'required|string',
                ...ListingPricing::rules($request->category_id),
                'condition' => 'required|in:new,used_like_new,used_good,used_fair',
                'location' => 'required|string|max:255',
                'quantity' => 'required|integer|min:1',
                'images' => 'required|array|min:1|max:10',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'specifications' => 'nullable|array',
                'negotiable' => 'boolean',
            ]);

            $vendor = User::where('user_type', 'vendor')
                ->where('id', $vendorId)
                ->firstOrFail();

            $marketer = Auth::user()->marketer;
            if ($vendor->referred_by !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            if (! $this->postingPolicy->canPostFor($vendor)) {
                return response()->json([
                    'success' => false,
                    'message' => $this->postingPolicy->deniedMessage($vendor)
                ], 403);
            }

            // Handle image uploads
            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $directory = public_path('product-images');
                    if (!file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move($directory, $filename);
                    $imagePaths[] = 'product-images/' . $filename;
                }
            }

            // Generate slug
            $slug = $this->generateUniqueSlug($request->title);

            // Handle specifications
            $specifications = [];
            if ($request->has('specifications') && is_array($request->specifications)) {
                $specifications = array_filter($request->specifications, function ($value) {
                    return !empty($value) && $value !== '';
                });
            }

            $storeId = $vendor->store ? $vendor->store->id : null;

            // Create product
            $product = Product::create([
                'user_id' => $vendor->id,
                'store_id' => $storeId,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                ...ListingPricing::attributes($request),
                'condition' => $request->condition,
                'location' => $request->location,
                'quantity' => $request->quantity,
                'images' => $imagePaths,
                'specifications' => $specifications,
                'tags' => $request->tags ?? [],
                // Marketer posted products are reviewed like any other listing and go live only after an admin approves them
                'status' => 'pending',
                'meta_title' => $request->title,
                'meta_description' => Str::limit($request->description, 160),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product submitted for review! It will appear on the site once an admin approves it.',
                'redirect_url' => route('marketer.vendors.show', $vendor->id)
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create product: ' . $e->getMessage()
            ], 500);
        }
    }
 public function showVendor($vendorId)
    {
        // $vendor = User::where('user_type', 'vendor')
        //     ->where('id', $vendorId)
        //     ->with('store', 'activeSubscription', 'products')
        //     ->firstOrFail();

        $vendor = User::where('user_type', 'vendor')
            ->where('id', $vendorId)
            ->with([
                'store',
                'products',
                'activeSubscription.paymentPlan' // ðŸ‘ˆ Add this
            ])
            ->firstOrFail();


        $marketer = Auth::user()->marketer;
        if ($vendor->referred_by !== Auth::id()) {
            abort(403);
        }

        return view('marketer.vendors.show', compact('vendor'));
    }

private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
    
    public function showProduct(Product $product)
    {

        try {
            // Get the vendor associated with this product
            $vendor = $product->user;

            // Verify that the current marketer has access to this vendor
            // $marketer = Auth::user()->marketer;
            // if ($vendor->referred_by !== Auth::id() || Auth::user()->user_type !== 'admin') {
            //     abort(403, 'Unauthorized action');
            // }

            $categories = Category::all();



            return view('marketer.products.show-edit', compact('product', 'vendor', 'categories'));
        } catch (\Exception $e) {


            dd($e->getMessage());

            return redirect()->back()->with('error', 'Product not found: ' . $e->getMessage());
        }
    }
    
    public function updateProduct(Request $request, Product $product)
    {
        try {
                        // Admins can edit any product, marketers only products of vendors they referred
            $user = Auth::user();
            $isReferrer = (int) $product->user?->referred_by === (int) $user->id;

            $canManageAny = $user->can(\App\Enums\AdminPermission::ManageProducts->value);

            if (! $canManageAny && ! $isReferrer) {
                if (! $request->expectsJson()) {
                    return redirect()->back()->with('error', 'You are not allowed to edit this product.');
                }

                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to edit this product.'
                ], 403);
            }
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'description' => 'required|string',
                ...ListingPricing::rules($request->category_id),
                'condition' => 'required|in:new,used_like_new,used_good,used_fair',
                'location' => 'required|string|max:255',
                'quantity' => 'required|integer|min:1',
                'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'removed_images.*' => 'nullable|integer',
                'negotiable' => 'boolean',
            ]);

            // Handle image updates
            $currentImages = $product->storedImages();

            // Remove specified images
            if ($request->has('removed_images')) {
                foreach ($request->removed_images as $index) {
                    if (isset($currentImages[$index])) {
                        // Optional: Delete the file from storage
                        // Storage::delete($currentImages[$index]);
                        unset($currentImages[$index]);
                    }
                }
                // Reindex array
                $currentImages = array_values($currentImages);
            }

            // Add new images
            $newImagePaths = [];
            if ($request->hasFile('new_images')) {
                foreach ($request->file('new_images') as $image) {
                    $directory = public_path('product-images');
                    if (!file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move($directory, $filename);
                    $newImagePaths[] = 'product-images/' . $filename;
                }
            }

            $allImages = array_merge($currentImages, $newImagePaths);

            // Handle specifications, lists and booleans aren't editable in the form so they are carried over as-is
            $specifications = collect($product->specifications ?? [])
                ->filter(fn ($value) => is_array($value) || is_bool($value))
                ->all();
            if ($request->has('specifications_keys')) {
                foreach ($request->specifications_keys as $index => $key) {
                    $value = $request->specifications_values[$index] ?? '';
                    if (!empty($key) && !empty($value)) {
                        $specifications[$key] = $value;
                    }
                }
            }

            // Update product
            $product->update([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                ...ListingPricing::attributes($request),
                'condition' => $request->condition,
                'location' => $request->location,
                'quantity' => $request->quantity,
                'images' => $allImages,
                'specifications' => $specifications,
                'meta_title' => $request->title,
                'meta_description' => Str::limit($request->description, 160),
            ]);

            // A marketer edit on a live listing goes back to admin review, same as when a vendor edits their own listing
            if (! $canManageAny && $product->status === 'active') {
                $product->forceFill(['status' => 'pending'])->save();
            }

            // The edit page submits by script and reads JSON, a plain form post gets a flash message
            if (! $request->expectsJson()) {
                return redirect()->back()->with('success', 'Product updated successfully!');
            }

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (! $request->expectsJson()) {
                return redirect()->back()->withErrors($e->errors())->withInput();
            }

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            if (! $request->expectsJson()) {
                return redirect()->back()->with('error', 'Failed to update product: ' . $e->getMessage())->withInput();
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to update product: ' . $e->getMessage()
            ], 500);
        }
    }
    
      public function showVendorList()
    {
        $user = Auth::user();

        // Get vendors based on user type
        if ($user->user_type === 'marketer') {
            // Get vendors referred by this marketer
            $vendors = User::where('user_type', 'vendor')
                ->where('referred_by', $user->id)
                ->withCount('products')
                ->with('activeSubscription')
                ->latest()
                ->get();
        } else {
            // Admin or other user types - get all vendors
            $vendors = User::where('user_type', 'vendor')
                ->withCount('products')
                ->with('activeSubscription')
                ->latest()
                ->get();
        }

        $stats = [
            'total_vendors' => $vendors->count(),
            'active_vendors' => $vendors->where('activeSubscription', '!=', null)->count(),
            'total_products' => $vendors->sum('products_count'),
        ];


        session(['vendor_stats' => $stats]);

        return view('marketer.vendors.showvendor', compact('vendors', 'stats'));
    }
    
    // Product approval belongs to admins only, marketers cannot approve products of the vendors they referred
    public function approve(Product $product)
    {
        abort_unless(Auth::user()?->can(\App\Enums\AdminPermission::ApproveProducts->value), 403, 'You do not have permission to review products.');

        app(\App\Services\ProductApprovalService::class)->approve($product, Auth::user());

        return response()->json([
            'success' => true,
            'message' => 'Product approved successfully!'
        ]);
    }

    public function disapprove(Product $product)
    {
        abort_unless(Auth::user()?->can(\App\Enums\AdminPermission::ApproveProducts->value), 403, 'You do not have permission to review products.');

        app(\App\Services\ProductApprovalService::class)->reject($product, Auth::user(), 'Disapproved by admin.');

        return response()->json([
            'success' => true,
            'message' => 'Product disapproved successfully!'
        ]);
    }

}
