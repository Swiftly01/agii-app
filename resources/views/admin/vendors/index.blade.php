@extends('layout.marketer')

@section('title', 'Manage Vendors - Agii')
@section('page-title', 'Vendors Management')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="card-title mb-0">All Vendors</h6>
                    @if ($pendingCount > 0)
                        <a href="{{ route('admin.vendors.index', ['vendor_status' => 'pending']) }}"
                            class="badge bg-warning text-dark text-decoration-none">
                            {{ $pendingCount }} awaiting approval
                        </a>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <div class="input-group me-3" style="max-width: 300px;">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search vendors..."
                                value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <button onclick="exportTableToCSV('table.csv')">Export CSV</button>

        {{-- Monthly PDF report, admins only --}}
        @if (auth()->user()->isAdmin())
            <form method="GET" action="{{ route('admin.reports.vendors') }}" class="d-flex gap-2 px-3 py-2">
                <input type="month" name="month" class="form-control w-auto" value="{{ now()->format('Y-m') }}" required>
                <button class="btn btn-primary">Download PDF report</button>
            </form>
        @endif

        <!-- Filters -->
        <div class="card-body border-bottom">
            <form id="filterForm" method="GET" action="{{ route('admin.vendors.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="vendor_status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Approval States</option>
                            <option value="pending" {{ request('vendor_status') == 'pending' ? 'selected' : '' }}>Pending
                                Approval</option>
                            <option value="approved" {{ request('vendor_status') == 'approved' ? 'selected' : '' }}>Approved
                            </option>
                            <option value="rejected" {{ request('vendor_status') == 'rejected' ? 'selected' : '' }}>Rejected
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_from" class="form-control" placeholder="From Date"
                            value="{{ request('date_from') }}" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date_to" class="form-control" placeholder="To Date"
                            value="{{ request('date_to') }}" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                    </div>
                </div>
                <input type="hidden" name="search" id="searchHidden" value="{{ request('search') }}">
            </form>
        </div>

        <div class="card-body">


            @if ($vendors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="myTable">
                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th>Business</th>
                                <th>Contact</th>
                                <th>Products</th>
                                <th>Status</th>
                                <th>Approval</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vendors as $vendor)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $vendor->profile_image ? asset($vendor->profile_image) : asset('images/default-avatar.png') }}"
                                                alt="{{ $vendor->first_name }}" class="rounded-circle me-3" width="45"
                                                height="45">
                                            <div>
                                                <h6 class="mb-1">{{ $vendor->first_name }} {{ $vendor->last_name }}</h6>
                                                <small class="text-muted">ID: #{{ $vendor->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $vendor->business_name ?? 'N/A' }}</strong>
                                        @if ($vendor->business_category)
                                            <br><small class="text-muted">{{ $vendor->business_category }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div><i class="fas fa-envelope me-2 text-muted"></i>{{ $vendor->email }}</div>
                                        <div><i class="fas fa-phone me-2 text-muted"></i>{{ $vendor->phone }}</div>
                                        @if ($vendor->city)
                                            <div><i class="fas fa-map-marker-alt me-2 text-muted"></i>{{ $vendor->city }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <h5 class="mb-0">{{ $vendor->products_count }}</h5>
                                            <small class="text-muted">Active</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = $vendor->products_count > 0 ? 'success' : 'warning';
                                            $statusText = $vendor->products_count > 0 ? 'Active' : 'Inactive';
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        @php $vs = \App\Enums\VendorStatus::tryFrom($vendor->vendor_status ?? ''); @endphp
                                        @if ($vs)
                                            <span class="badge {{ $vs->badgeClass() }}">{{ $vs->label() }}</span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                        <div class="btn-group btn-group-sm mt-1" role="group">
                                            @if ($vendor->vendor_status !== 'approved')
                                                <form action="{{ route('admin.vendors.approve', $vendor->id) }}"
                                                    method="POST" onsubmit="return confirm('Approve this vendor?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success"
                                                        title="Approve Vendor">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($vendor->vendor_status !== 'rejected')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    title="Reject Vendor"
                                                    onclick="openVendorRejectModal({{ $vendor->id }})">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        {{ $vendor->created_at->format('M d, Y') }}
                                        <br><small class="text-muted">{{ $vendor->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.vendors.show', $vendor->id) }}"
                                                class="btn btn-sm btn-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.products.index', ['vendor' => $vendor->id]) }}"
                                                class="btn btn-sm btn-info" title="View Products">
                                                <i class="fas fa-box"></i>
                                            </a>
                                            <a href="{{ route('admin.vendors.edit', $vendor->id) }}"
                                                class="btn btn-sm btn-warning" title="Edit Vendor">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="confirmDelete({{ $vendor->id }})" title="Delete Vendor">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Form -->
                                        <form id="deleteForm{{ $vendor->id }}"
                                            action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST"
                                            class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $vendors->firstItem() }} to {{ $vendors->lastItem() }} of {{ $vendors->total() }}
                        vendors
                    </div>
                    <div>
                        {{ $vendors->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state-icon">
                        <i class="fas fa-store fa-3x text-muted"></i>
                    </div>
                    <h4 class="mt-3">No Vendors Found</h4>
                    <p class="text-muted">No vendors match your search criteria.</p>
                    <button class="btn btn-primary mt-2" onclick="resetFilters()">
                        <i class="fas fa-redo me-2"></i>Reset Filters
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Vendor Reject Modal -->
    <div class="modal fade" id="vendorRejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="vendorRejectForm" method="POST" action="">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Vendor Application</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label for="vendorRejectReason" class="form-label">Reason (shown to the vendor)</label>
                        <textarea name="reason" id="vendorRejectReason" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Vendor</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Search functionality
        document.getElementById('searchButton').addEventListener('click', function() {
            document.getElementById('searchHidden').value = document.getElementById('searchInput').value;
            document.getElementById('filterForm').submit();
        });

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('searchHidden').value = this.value;
                document.getElementById('filterForm').submit();
            }
        });

        // Reset filters
        function resetFilters() {
            window.location.href = "{{ route('admin.vendors.index') }}";
        }

        // Confirm delete
        function confirmDelete(vendorId) {
            if (confirm('Are you sure you want to delete this vendor? This action cannot be undone.')) {
                document.getElementById('deleteForm' + vendorId).submit();
            }
        }

        // Vendor rejection modal
        function openVendorRejectModal(vendorId) {
            const form = document.getElementById('vendorRejectForm');
            form.action = '/admin/vendors/' + vendorId + '/reject';
            document.getElementById('vendorRejectReason').value = '';
            new bootstrap.Modal(document.getElementById('vendorRejectModal')).show();
        }
    </script>
    <script>
        function exportTableToCSV(filename) {
            const table = document.getElementById("myTable");
            let csv = [];

            for (let row of table.rows) {
                let cols = [];
                for (let cell of row.cells) {
                    cols.push('"' + cell.innerText.replace(/"/g, '""') + '"');
                }
                csv.push(cols.join(","));
            }

            const csvFile = new Blob([csv.join("\n")], {
                type: "text/csv"
            });
            const link = document.createElement("a");
            link.download = filename;
            link.href = window.URL.createObjectURL(csvFile);
            link.click();
        }
    </script>
@endpush
