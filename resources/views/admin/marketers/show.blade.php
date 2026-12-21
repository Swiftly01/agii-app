@extends('layout.marketer')

@section('title', 'Marketer Details - Agii')
@section('page-title', 'Marketer Details')

@section('content')
    @include('staff.partials.flash')

    @php
        $user = $marketer->user;
        $location = collect([$user?->address, $user?->local_government, $user?->state])->filter()->implode(', ');
    @endphp

    {{-- Header: who this is, their status and the admin actions --}}
    <div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">{{ $user?->first_name }} {{ $user?->last_name }}</h5>
                <div class="text-muted">{{ $user?->email }} · {{ $user?->phone }}</div>
                <div class="mt-2">
                    Referral code: <code class="fs-6">{{ $marketer->referral_code }}</code>
                    <span class="badge bg-{{ $marketer->is_active ? 'success' : 'secondary' }} ms-2">
                        {{ $marketer->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="badge {{ $marketer->status->badgeClass() }} ms-1">{{ $marketer->status->label() }}</span>
                    @if ($marketer->isSubscriptionExempt())
                        <span class="badge bg-info ms-1">Vendors exempt from subscription</span>
                    @endif
                </div>
                @if ($marketer->isRejected() && $marketer->rejection_reason)
                    <p class="mt-2 mb-0 text-danger"><strong>Rejected:</strong> {{ $marketer->rejection_reason }}</p>
                @endif
            </div>
            <div class="d-flex gap-2 align-items-start">
                @include('admin.marketers.partials.review-actions', ['marketer' => $marketer])
                @if ($marketer->isApproved())
                    {{-- Exempt marketers add vendors who can post without a subscription --}}
                    <form method="POST" action="{{ route('admin.marketers.subscription-exemption', $marketer) }}">
                        @csrf
                        <input type="hidden" name="exempt" value="{{ $marketer->isSubscriptionExempt() ? 0 : 1 }}">
                        <button type="submit" class="btn btn-outline-primary">
                            {{ $marketer->isSubscriptionExempt() ? 'Require subscription again' : 'Exempt vendors from subscription' }}
                        </button>
                    </form>
                @endif
                @include('admin.marketers.partials.export-form', ['marketer' => $marketer])
                <a href="{{ route('admin.marketers.payouts.index', ['marketer' => $marketer->id]) }}" class="btn btn-success">Payouts</a>
                <a href="{{ route('admin.marketers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Marketers
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        {{-- Personal and contact details --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title mb-0">Personal &amp; Contact</h6></div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-5">Full name</dt>
                        <dd class="col-7">{{ $user?->full_name ?? 'N/A' }}</dd>

                        <dt class="col-5">Email</dt>
                        <dd class="col-7 text-break">
                            {{ $user?->email ?? 'N/A' }}
                            @if ($user?->email_verified_at)
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-warning text-dark">Not verified</span>
                            @endif
                        </dd>

                        <dt class="col-5">Phone</dt>
                        <dd class="col-7">
                            {{ $user?->phone ?? 'N/A' }}
                            @if ($user?->phone_verified_at)
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-secondary">Not verified</span>
                            @endif
                        </dd>

                        <dt class="col-5">State</dt>
                        <dd class="col-7">{{ $user?->state ?: 'N/A' }}</dd>

                        <dt class="col-5">Local government</dt>
                        <dd class="col-7">{{ $user?->local_government ?: 'N/A' }}</dd>

                        <dt class="col-5">Address</dt>
                        <dd class="col-7 mb-0">{{ $user?->address ?: 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Qualifications and the application itself --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title mb-0">Application &amp; Qualifications</h6></div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-5">Experience</dt>
                        <dd class="col-7">
                            @if ($marketer->years_of_experience !== null)
                                {{ $marketer->years_of_experience }} {{ Str::plural('year', (int) $marketer->years_of_experience) }}
                            @else
                                N/A
                            @endif
                        </dd>

                        <dt class="col-5">Education</dt>
                        <dd class="col-7">{{ $marketer->education_level?->label() ?? 'N/A' }}</dd>

                        <dt class="col-5">Applied on</dt>
                        <dd class="col-7">{{ $marketer->created_at?->format('M d, Y · h:i A') ?? 'N/A' }}</dd>

                        <dt class="col-5">Reviewed</dt>
                        <dd class="col-7">
                            @if ($marketer->approved_at)
                                {{ $marketer->approved_at->format('M d, Y') }}
                                @if ($marketer->reviewer)
                                    <br><span class="text-muted">by {{ $marketer->reviewer->full_name }}</span>
                                @else
                                    <br><span class="text-muted">automatically at sign up</span>
                                @endif
                            @else
                                <span class="text-muted">Not reviewed yet</span>
                            @endif
                        </dd>

                        <dt class="col-5">Commission rate</dt>
                        <dd class="col-7">{{ rtrim(rtrim(number_format((float) config('marketer.commission_rate'), 2), '0'), '.') }}%</dd>

                        <dt class="col-5">Application note</dt>
                        <dd class="col-7 mb-0">{{ $marketer->application_note ?: 'None provided' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Uploaded CV / certificate / record, with a clear state when there is none --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title mb-0">CV / Certificate / Record</h6></div>
                <div class="card-body">
                    @if ($document)
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas {{ $document['is_pdf'] ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary' }} fa-2x me-3"></i>
                            <div class="small">
                                <div class="fw-semibold">Document uploaded</div>
                                <div class="text-muted">
                                    {{ strtoupper($document['extension']) }} ·
                                    {{ $document['size'] >= 1048576 ? number_format($document['size'] / 1048576, 1) . ' MB' : number_format(max($document['size'], 1) / 1024) . ' KB' }}
                                    · {{ $document['uploaded_at']->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <a href="{{ route('admin.marketers.certificate.view', $marketer) }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            <a href="{{ route('admin.marketers.certificate', $marketer) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download me-1"></i>Download
                            </a>
                        </div>

                        @if ($document['is_image'])
                            <a href="{{ route('admin.marketers.certificate.view', $marketer) }}" target="_blank" rel="noopener">
                                <img src="{{ route('admin.marketers.certificate.view', $marketer) }}" alt="Uploaded document preview"
                                    class="img-fluid rounded border" style="max-height: 220px; object-fit: contain; width: 100%;">
                            </a>
                        @elseif ($document['is_pdf'])
                            <iframe src="{{ route('admin.marketers.certificate.view', $marketer) }}#toolbar=0" title="Uploaded document preview"
                                class="w-100 rounded border" style="height: 220px;"></iframe>
                        @endif
                    @elseif ($marketer->hasCertificate())
                        {{-- A path is saved but the file is gone from storage --}}
                        <div class="text-center text-muted py-4 border rounded" style="border-style: dashed !important;">
                            <i class="fas fa-triangle-exclamation fa-2x mb-2 text-warning"></i>
                            <div class="fw-semibold">File missing</div>
                            <div class="small px-3">A document was uploaded at sign up, but it can no longer be found on the server. Ask the marketer to send it again.</div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4 border rounded" style="border-style: dashed !important;">
                            <i class="fas fa-folder-open fa-2x mb-2"></i>
                            <div class="fw-semibold">No CV or record uploaded</div>
                            <div class="small px-3">This marketer did not attach a document when they signed up. It is optional, so you can ask them to send one if you need it.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- This marketer's headline numbers --}}
    <div class="row mb-4">
        @foreach ([['Vendors Onboarded', number_format($marketer->referred_vendors_count)], ['Vendors With Products', number_format($marketer->vendors_with_products_count)], ['Total Earnings', '₦' . number_format($marketer->total_earnings, 2)], ['Pending', '₦' . number_format($marketer->pending_earnings, 2)], ['Paid Out', '₦' . number_format($marketer->paid_earnings, 2)]] as [$label, $value])
            <div class="col-lg col-md-4 col-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <small class="text-muted">{{ $label }}</small>
                        <h5 class="mb-0">{{ $value }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <x-marketer.monthly-payouts :marketer="$marketer" />

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="card-title mb-0">Referrals</h6>
            @if ($referrals->total() > 0)
                @include('admin.marketers.partials.export-form', ['marketer' => $marketer, 'label' => 'Export Referrals PDF'])
            @endif
        </div>
        <div class="card-body">
            @if ($referrals->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Referee (Vendor)</th>
                                <th>Referrer</th>
                                <th>Referral Code</th>
                                <th>Referred On</th>
                                <th>Products</th>
                                <th>Subscription</th>
                                <th>Commission</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($referrals as $vendor)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.vendors.show', $vendor->id) }}">
                                            {{ $vendor->first_name }} {{ $vendor->last_name }}
                                        </a>
                                        <br><small
                                            class="text-muted">{{ $vendor->business_name ?? $vendor->email }}</small>
                                    </td>
                                    <td>{{ $marketer->user?->first_name }} {{ $marketer->user?->last_name }}</td>
                                    <td><code>{{ $marketer->referral_code }}</code></td>
                                    <td>
                                        {{ $vendor->created_at?->format('M d, Y') ?? 'N/A' }}
                                        <br><small class="text-muted">{{ $vendor->created_at?->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $vendor->products_count > 0 ? 'success' : 'warning' }}">
                                            {{ $vendor->products_count > 0 ? $vendor->products_count . ' product(s)' : 'No products' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $vendor->activeSubscription ? 'success' : 'secondary' }}">
                                            {{ $vendor->activeSubscription ? 'Active' : 'None' }}
                                        </span>
                                    </td>
                                    <td>₦{{ number_format($vendor->commission_earned, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $referrals->links() }}
                </div>
            @else
                <div class="text-center py-5 text-muted">This marketer has not referred any vendors yet.</div>
            @endif
        </div>
    </div>
    @include('admin.marketers.partials.reject-modal')
    @can(\App\Enums\AdminPermission::ManageMarketers->value)
        @include('admin.marketers.payouts.partials.paid-modal')
    @endcan
@endsection