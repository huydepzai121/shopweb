{{-- Admin Sidebar Navigation --}}
<aside class="admin-sidebar bg-white border-end d-flex flex-column" id="adminSidebar">
    {{-- Logo --}}
    <div class="sidebar-header p-4 border-bottom">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <div class="logo-icon bg-primary rounded d-flex align-items-center justify-content-center me-2"
                 style="width: 36px; height: 36px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <span class="fw-semibold text-dark fs-5">ShopWeb</span>
        </a>
    </div>

    {{-- Navigation Menu --}}
    <nav class="sidebar-nav flex-grow-1 overflow-auto py-3">
        <ul class="nav flex-column">
            {{-- Dashboard --}}
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    <span>{{ __('messages.overview') }}</span>
                </a>
            </li>

            {{-- Orders --}}
            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span>{{ __('messages.orders') }}</span>
                </a>
            </li>

            {{-- Products --}}
            <li class="nav-item">
                <a href="{{ route('admin.products.index') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>{{ __('messages.products') }}</span>
                </a>
            </li>

            {{-- Customers --}}
            <li class="nav-item">
                <a href="{{ route('admin.customers.index') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>{{ __('messages.customers') }}</span>
                </a>
            </li>

            {{-- Shippers --}}
            <li class="nav-item">
                <a href="{{ route('admin.shippers.index') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('admin.shippers.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <span>{{ __('messages.shippers') }}</span>
                </a>
            </li>

            {{-- Users (Admin only) --}}
            @can('view-users')
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>{{ __('messages.users') }}</span>
                </a>
            </li>
            @endcan

            {{-- Divider --}}
            <li class="nav-divider my-3 mx-4 border-top"></li>

            {{-- Settings --}}
            <li class="nav-item">
                <a href="{{ route('profile.edit') }}"
                   class="nav-link d-flex align-items-center px-4 py-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg class="nav-icon me-3" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <span>{{ __('messages.settings') }}</span>
                </a>
            </li>
        </ul>
    </nav>

    {{-- User Info & Logout --}}
    <div class="sidebar-footer border-top p-3">
        <div class="d-flex align-items-center">
            <div class="avatar bg-primary-light rounded-circle d-flex align-items-center justify-content-center me-3"
                 style="width: 40px; height: 40px;">
                <span class="text-primary fw-semibold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="fw-medium text-truncate">{{ auth()->user()->name ?? __('messages.user') }}</div>
                <small class="text-muted text-truncate d-block">{{ auth()->user()->email ?? '' }}</small>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ms-2">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-muted" data-bs-toggle="tooltip" title="{{ __('messages.logout') }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

