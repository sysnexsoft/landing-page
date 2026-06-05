<div class="nav-left-sidebar sidebar-dark">
    <div class="menu-list">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="d-xl-none d-lg-none" href="#">Dashboard</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav flex-column">

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}"
                                href="{{ route('admin.home') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-desktop"></i>
                                Dashboard
                            </a>
                        @elseif(Auth::guard('manager')->check())
                            <a class="nav-link {{ request()->is('manager') ? 'active' : '' }}"
                                href="{{ route('manager.home') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-desktop"></i>
                                Dashboard
                            </a>
                        @elseif(Auth::guard('employee')->check())
                            <a class="nav-link {{ request()->is('employee') ? 'active' : '' }}"
                                href="{{ route('employee.home') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-desktop"></i>
                                Dashboard
                            </a>
                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-customers*') ? 'active' : '' }}"
                                href="{{ route('admin.customers') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-users"></i>
                                Customers
                            </a>
                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-orders*') || request()->is('admin-orders*') ? 'active' : '' }}"
                                href="{{ route('admin.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Orders
                            </a>
                        @elseif(Auth::guard('manager')->check())
                            <a class="nav-link {{ request()->is('manager-orders*') || request()->is('manager-p_orders*') ? 'active' : '' }}"
                                href="{{ route('manager.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Orders
                            </a>
                        @elseif(Auth::guard('employee')->check())
                            <a class="nav-link {{ request()->is('employee-orders*') || request()->is('employee-orders*') ? 'active' : '' }}"
                                href="{{ route('employee.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Orders
                            </a>
                        @endif
                    </li>
                    <li class="nav-item" style="position: relative;">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-incomplete-orders*') ? 'active' : '' }}"
                                href="{{ route('admin.incomplete.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Inc. Orders
                                @php
                                    $incomplete_orders = \App\AbandonedCart::count();
                                @endphp
                                @if ($incomplete_orders > 0)
                                    <span class="badge badge-danger" style="position: absolute; right: 10px;">
                                        {{ $incomplete_orders }}
                                    </span>
                                @endif
                            </a>
                        @elseif (Auth::guard('manager')->check())
                            <a class="nav-link {{ request()->is('manager-incomplete-orders*') ? 'active' : '' }}"
                                href="{{ route('manager.incomplete.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Inc. Orders
                                @php
                                    $incomplete_orders = \App\AbandonedCart::count();
                                @endphp
                                @if ($incomplete_orders > 0)
                                    <span class="badge badge-danger" style="position: absolute; right: 10px;">
                                        {{ $incomplete_orders }}
                                    </span>
                                @endif
                            </a>
                        @elseif (Auth::guard('employee')->check())
                            <a class="nav-link {{ request()->is('employee-incomplete-orders*') ? 'active' : '' }}"
                                href="{{ route('employee.incomplete.orders') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-cart-plus"></i>
                                Inc. Orders
                                @php
                                    $incomplete_orders = \App\AbandonedCart::count();
                                @endphp
                                @if ($incomplete_orders > 0)
                                    <span class="badge badge-danger" style="position: absolute; right: 10px;">
                                        {{ $incomplete_orders }}
                                    </span>
                                @endif
                            </a>

                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-courier*') ? 'active' : '' }}"
                                href="{{ route('admin.courier') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-truck"></i>
                                Courier
                            </a>
                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-shipping_methods*') ? 'active' : '' }}"
                                href="{{ route('admin.shipping_methods') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-truck-moving"></i>
                                Shipping Methods
                            </a>
                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin-roles*') ? 'active' : '' }}"
                                href="{{ route('admin.roles') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-user"></i>
                                User
                            </a>
                        @elseif(Auth::guard('manager')->check())
                            <a class="nav-link {{ request()->is('manager-roles*') ? 'active' : '' }}"
                                href="{{ route('manager.roles') }}"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-user"></i>
                                User
                            </a>
                        @endif
                    </li>

                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link d-flex align-items-center {{ request()->is('admin/product*') || request()->is('admin/package*') || request()->is('admin/combo*') ? 'active' : '' }}"
                                href="#" data-toggle="collapse"
                                aria-expanded="{{ request()->is('admin/product*') || request()->is('admin/package*') || request()->is('admin/combo*') ? 'true' : 'false' }}"
                                data-target="#submenu-product" aria-controls="submenu-product"
                                style="display: flex !important; align-items: center !important;">

                                <i class="fas fa-fw fa-box"></i>
                                Products
                            </a>

                            <div id="submenu-product"
                                class="collapse submenu {{ request()->is('admin/product*') || request()->is('admin/package*') || request()->is('admin/combo*') ? 'show' : '' }}">

                                <ul class="nav flex-column">

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/product*') ? 'active' : '' }}"
                                            href="{{ route('admin.product') }}">
                                            Single Product
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/package*') ? 'active' : '' }}"
                                            href="{{ route('admin.package.index') }}">
                                            Package Product
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/combo*') ? 'active' : '' }}"
                                            href="{{ route('admin.combo.index') }}">
                                            Combo Product
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        @elseif(Auth::guard('manager')->check())
                            <a class="nav-link d-flex align-items-center {{ request()->is('manager/product*') || request()->is('manager/package*') || request()->is('manager/combo*') ? 'active' : '' }}"
                                href="#" data-toggle="collapse" data-target="#submenu-product-manager"
                                style="display: flex !important; align-items: center !important;">

                                <i class="fas fa-fw fa-box"></i>
                                Products
                            </a>

                            <div id="submenu-product-manager"
                                class="collapse submenu {{ request()->is('manager/product*') || request()->is('manager/package*') || request()->is('manager/combo*') ? 'show' : '' }}">

                                <ul class="nav flex-column">

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('manager/product*') ? 'active' : '' }}"
                                            href="{{ route('manager.product') }}">
                                            Single Product
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('manager/package*') ? 'active' : '' }}"
                                            href="{{ route('manager.package.index') }}">
                                            Package Product
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('manager/combo*') ? 'active' : '' }}"
                                            href="{{ route('manager.combo.index') }}">
                                            Combo Product
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        @endif
                    </li>
                    <li class="nav-item">
                        @if (Auth::guard('admin')->check())
                            <a class="nav-link {{ request()->is('admin/landing*') ? 'active' : '' }}" href="#"
                                data-toggle="collapse"
                                aria-expanded="{{ request()->is('admin/landing*') ? 'true' : 'false' }}"
                                data-target="#submenu-landing" aria-controls="submenu-landing"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-fw fa-file-alt"></i>
                                Landing Pages
                            </a>
                            <div id="submenu-landing"
                                class="collapse submenu {{ request()->is('admin/landing*') ? 'show' : '' }}"
                                style="">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/landing/pages*') ? 'active' : '' }}"
                                            href="{{ route('admin.landing.pages.index') }}">Landing Page</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/landing/theme*') ? 'active' : '' }}"
                                            href="{{ route('admin.landing.theme.index') }}">Manage Theme</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin/landing/category*') ? 'active' : '' }}"
                                            href="{{ route('admin.landing.category.index') }}">Manage Category</a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </li>

                    @if (Auth::guard('admin')->check())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin-settings*') ? 'active' : '' }}" href="#"
                                data-toggle="collapse"
                                aria-expanded="{{ request()->is('admin-settings*') ? 'true' : 'false' }}"
                                data-target="#submenu-2" aria-controls="submenu-2"
                                style="display: flex !important; align-items: center !important;">
                                <i class="fas fa-cogs"></i>
                                Settings
                            </a>
                            <div id="submenu-2"
                                class="collapse submenu {{ request()->is('admin-settings*') ? 'show' : '' }}"
                                style="">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin-settings-web') ? 'active' : '' }}"
                                            href="{{ route('admin.settings.web') }}">Web</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin-settings-steadfast-api') ? 'active' : '' }}"
                                            href="{{ route('admin.settings.stead_fast.api') }}">Stead Fast API</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is('admin-settings-page') ? 'active' : '' }}"
                                            href="{{ route('admin.settings.page') }}">Page</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </nav>
    </div>
</div>
