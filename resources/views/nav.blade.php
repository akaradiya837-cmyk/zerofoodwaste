@php
    $isAuthenticated = auth()->check();
    $userType = auth()->user()?->user_type ?? null;
    $isRestaurantDashboard = request()->routeIs('restaurant.dashboard');
    $isRestaurantFoodPortal = request()->routeIs('restaurant.foodPortal');
    $isOrganizationDashboard = request()->routeIs('organization.dashboard');
    $isDashboardRoute = $isRestaurantDashboard || $isRestaurantFoodPortal || $isOrganizationDashboard;
@endphp

<nav class="navbar navbar-expand-lg py-3 px-4" style="background: rgba(14, 10, 23, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid #3d2557;">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}" style="color: #dcc7f0;">
            <i class="fas fa-seedling text-orchid anim-float" style="animation-duration: 4s;"></i>
            <span style="color: #c9a8e8;">ZeroFoodWaste</span>
        </a>

        <!-- Portal Badge (Authenticated Users Only) -->
        @if ($isAuthenticated && $isDashboardRoute)
            <div class="d-flex align-items-center gap-3 ms-auto ms-lg-0">
                <span class="text-orchid-light small fw-semibold text-uppercase tracking-wide">
                    @if ($userType === 'restaurant')
                        Restaurant Portal
                    @elseif ($userType === 'organization')
                        Organization Portal
                    @elseif ($userType === 'admin')
                        Admin Portal
                    @endif
                </span>
            </div>
        @elseif (!$isAuthenticated && !$isDashboardRoute)
            <a href="{{ route('home') }}" class="text-orchid ms-3 d-none d-lg-inline-flex align-items-center" aria-label="Home" style="font-size: 1.05rem;">
                <i class="fas fa-home"></i>
            </a>
        @endif

        <!-- Hamburger Menu Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" style="color: #c9a8e8;">
            <span class="navbar-toggler-icon" style="filter: invert(0.7);"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-2 fw-medium align-items-center">
                <!-- Guest Navigation (Not Authenticated) -->
                @if (!$isAuthenticated)
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('home') . '#how-it-works' }}">
                            <i class="fas fa-question-circle me-1"></i> How it Works
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-orchid rounded-pill px-4 py-2 d-block d-lg-inline-block mt-2 mt-lg-0" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-orchid rounded-pill px-4 py-2 d-block d-lg-inline-block mt-2 mt-lg-0" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </a>
                    </li>
                @endif

                <!-- Restaurant User Navigation -->
                @if ($isAuthenticated && $userType === 'restaurant')
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('restaurant.dashboard') }}">
                            <i class="fas fa-chart-line me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('restaurant.foodPortal') }}">
                            <i class="fas fa-utensils me-1"></i> Food Portal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('restaurant.requests') }}">
                            <i class="fas fa-tasks me-1"></i> Requests
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-orchid-light" href="#" id="restaurantDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="restaurantDropdown">
                            <li><a class="dropdown-item text-orchid-light" href="{{ route('restaurant.profile') }}"><i class="fas fa-user me-2"></i> Profile</a></li>
                        </ul>
                    </li>
                @endif

                <!-- Organization User Navigation -->
                @if ($isAuthenticated && $userType === 'organization')
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('organization.dashboard') }}">
                            <i class="fas fa-chart-line me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('organization.surplus') }}">
                            <i class="fas fa-search me-1"></i> Browse Food
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('organization.requests') }}">
                            <i class="fas fa-tasks me-1"></i> My Requests
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-orchid-light" href="#" id="orgDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-building me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="orgDropdown">
                            <li><a class="dropdown-item text-orchid-light" href="{{ route('organization.profile') }}"><i class="fas fa-cog me-2"></i> Organization Settings</a></li>
                            <li><a class="dropdown-item text-orchid-light" href="{{ route('organization.statistics') }}"><i class="fas fa-chart-bar me-2"></i> Statistics</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline" novalidate>
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger w-100 text-start">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Admin User Navigation -->
                @if ($isAuthenticated && $userType === 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-orchid-light hover-effect" href="{{ route('admin.restaurants') }}">
                            <i class="fas fa-building me-1"></i> Restaurants
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-orchid-light" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item text-orchid-light" href="{{ route('admin.restaurants') }}"><i class="fas fa-cog me-2"></i> Administration</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline" novalidate>
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger w-100 text-start">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif

                @if ($isAuthenticated)
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline" novalidate>
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        position: relative;
        z-index: 1040;
    }

    .navbar-collapse {
        overflow: visible !important;
    }

    .hover-effect {
        transition: all 0.3s ease;
    }
    
    .hover-effect:hover {
        color: #d4a5ff !important;
        transform: translateY(-2px);
    }

    .dropdown-menu-dark {
        background-color: rgba(45, 27, 64, 0.95) !important;
        border: 1px solid #3d2557;
        z-index: 1060;
    }

    .dropdown-item {
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background-color: rgba(212, 165, 255, 0.1) !important;
    }
</style>