<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <!--<i class="fas fa-leaf logo-icon"></i>-->
            <!--<span class="logo-text">Agii</span>-->
            <img src="{{ asset('images/agiilogo3.png') }}" class='logo-text ' width='100' />
        </div>
        <button class="toggle-sidebar" id="toggleSidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
    @php($awaitingApproval = Auth::user()->user_type == 'marketer' && !Auth::user()->marketer?->isApproved())
    <div class="sidebar-menu">

        @if (Auth::user()->user_type == 'marketer')
        <a href="{{ route('marketer.dashboard') }}" class="menu-item">
            <i class="fas fa-home menu-icon"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        @unless ($awaitingApproval)
        <a href="{{ route('marketer.vendors.index') }}" class="menu-item ">
            <i class="fas fa-users menu-icon"></i>
            <span class="menu-text">All Vendors</span>
            <span class="menu-badge">{{ $stats['total_vendors'] ?? session('total_vendors') }}</span>
        </a>

        <a href="{{ url('chat') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Chat</span>
        </a>

        <a href="{{ route('staff.tasks.index') }}"
            class="menu-item {{ request()->routeIs('staff.tasks.*') ? 'active' : '' }}">
            <i class="fas fa-clipboard-list menu-icon"></i>
            <span class="menu-text">My Tasks</span>
        </a>
        @endunless
        @elseif (Auth::user()->isStaff())
        <a href="{{ route('chat.index') }}" class="menu-item">
            <i class="fas fa-comments menu-icon"></i>
            <span class="menu-text">Chat</span>
        </a>
        @include('layout.components.access-menu')

        @else
        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <i class="fas fa-home menu-icon"></i>
            <span class="menu-text">Dashboard</span>
        </a>
        <a href="{{ route('admin.analytics') }}" class="menu-item">
            <i class="fas fa-chart-line menu-icon"></i>
            <span class="menu-text">Analytics</span>
        </a>

        <a href="{{ route('admin.vendors.index') }}" class="menu-item">
            <i class="fas fa-home menu-icon"></i>
            <span class="menu-text">Vendor</span>
        </a>

        <a href="{{ route('admin.marketers.index') }}"
            class="menu-item {{ request()->routeIs('admin.marketers.*') ? 'active' : '' }}">
            <i class="fas fa-bullhorn menu-icon"></i>
            <span class="menu-text">Marketers</span>
        </a>

        {{-- Spotlight, boost and payment records --}}
        @include('layout.components.admin-revenue-menu')

        <a href="{{ route('admin.employment.index') }}" class="menu-item">
            <i class="fas fa-user menu-icon"></i>
            <span class="menu-text">HR</span>
        </a>

        <a href="{{ route('admin.staff.index') }}"
            class="menu-item {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
            <i class="fas fa-id-badge menu-icon"></i>
            <span class="menu-text">Staff</span>
        </a>
        {{--
        <a href="{{ url('https://agii.ng/public/admin/offer-letters') }}" class="menu-item">
            <i class="fas fa-user menu-icon"></i>
            <span class="menu-text">Offer Letter</span>
        </a>

        <a href="{{ url('https://agii.ng/public/admin/documents/pending') }}" class="menu-item">
            <i class="fas fa-user menu-icon"></i>
            <span class="menu-text">Staff Document</span>
        </a>
        --}}




        <a href="{{ route('admin.customers.index') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Customer</span>
        </a>

        <a href="{{ route('admin.users.create') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Add User</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Assign Role </span>
        </a>

        <a href="{{ route('admin.roles.index') }}"
            class="menu-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="fas fa-user-shield menu-icon"></i>
            <span class="menu-text">Role Management</span>
        </a>

        @if (auth()->user()?->isSuperAdmin())
            <a href="{{ route('admin.accounts.index') }}"
                class="menu-item {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog menu-icon"></i>
                <span class="menu-text">Admin Management</span>
            </a>
        @endif

        @if (auth()->user()?->isAdmin())
            <a href="{{ route('admin.password.edit') }}"
                class="menu-item {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                <i class="fas fa-key menu-icon"></i>
                <span class="menu-text">Change Password</span>
            </a>
        @endif

        <a href="{{ route('admin.products.pendinglist') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Pending Advert</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">All Advert</span>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="menu-item">
            <i class="fas fa-sitemap menu-icon"></i>
            <span class="menu-text">Categories</span>
        </a>


        <a href="{{ route('admin.tasks.index') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Tasks</span>
        </a>

        <a href="{{ url('chat') }}" class="menu-item">
            <i class="fas fa-box menu-icon"></i>
            <span class="menu-text">Chat</span>
        </a>
        @endif


        @unless ($awaitingApproval || Auth::user()->isStaff())
        <a href="{{ url('https://agii.ng:2096/cpsess5708345621/3rdparty/roundcube/?_task=mail&_mbox=INBOX') }}"
            class="menu-item">
            <i class="fas fa-lock menu-icon"></i>
            <span class="menu-text">Email</span>
        </a>
        @endunless

        <a href="{{ url('/logout') }}" class="menu-item">
            <i class="fas fa-lock menu-icon"></i>
            <span class="menu-text">Log Out</span>
        </a>



        {{--
        <a href="#" class="menu-item">
            <i class="fas fa-money-bill-wave menu-icon"></i>
            <span class="menu-text">Commissions</span>
        </a> --}}
        {{--
        <a href="#" class="menu-item">
            <i class="fas fa-chart-line menu-icon"></i>
            <span class="menu-text">Analytics</span>
        </a>

        <div class="menu-divider"></div>

        <a href="#" class="menu-item">
            <i class="fas fa-user-cog menu-icon"></i>
            <span class="menu-text">Profile</span>
        </a> --}}
        {{--
        <a href="#" class="menu-item">
            <i class="fas fa-cog menu-icon"></i>
            <span class="menu-text">Settings</span>
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-question-circle menu-icon"></i>
            <span class="menu-text">Help & Support</span>
        </a> --}}
    </div>
</div>