<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Http\Request;

// Sends admins back to their product list with a success message, sellers to the product page
class ProductSaveResponse
{
    public static function make(Request $request, Product $product, string $message)
    {
        $url = $request->user()->can(\App\Enums\AdminPermission::ManageProducts->value)
            ? route('admin.products.index')
            : route('products.added', $product->id);

        // Shown by the next page, whether the script or the server does the redirect
        session()->flash('success', $message);

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $message, 'redirect_url' => $url])
            : redirect($url);
    }
}
