<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Reporting System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    @auth
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Mobile Menu Button -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold">Maintenance System</h1>
                    </div>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex md:items-center md:space-x-4 md:ml-6">
                        <!-- Dashboard Link (Role-based) -->
                        @php
                            $userRole = Auth::user()->role_id;
                            $dashboardRoute = match($userRole) {
                                'Admin' => 'admin.dashboard',
                                'Property Manager' => 'manager.dashboard',
                                'Contractor' => 'contractor.dashboard',
                                'Tenant' => 'tenant.dashboard',
                                default => 'dashboard'
                            };
                        @endphp
                        <a href="{{ route($dashboardRoute) }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                            <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                        </a>

                        <!-- Admin Menu -->
                        @if($userRole === 'Admin')
                            <a href="{{ url('/admin/users') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-users mr-1"></i>Users
                            </a>
                            <a href="{{ url('/admin/roles') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-user-tag mr-1"></i>Roles
                            </a>
                            <a href="{{ url('/maintenance-requests') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-clipboard-list mr-1"></i>All Requests
                            </a>
                        @endif

                        <!-- Property Manager Menu -->
                        @if($userRole === 'Property Manager')
                            <a href="{{ url('/maintenance-requests') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-clipboard-list mr-1"></i>Maintenance Requests
                            </a>
                            <a href="{{ url('manager/properties') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-building mr-1"></i>Properties
                            </a>
                            <a href="{{ url('manager/units') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-door-open mr-1"></i>Units
                            </a>
                            <a href="{{ url('manager/assets') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-cube mr-1"></i>Assets
                            </a>
                        @endif

                        <!-- Contractor Menu -->
                        @if($userRole === 'Contractor')
                            <a href="{{ url('/maintenance-requests') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-clipboard-list mr-1"></i>My Assignments
                            </a>
                        @endif

                        <!-- Tenant Menu -->
                        @if($userRole === 'Tenant')
                            <a href="{{ url('/maintenance-requests') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                                <i class="fas fa-clipboard-list mr-1"></i>My Requests
                            </a>
                        @endif
                    </div>
                </div>

                <!-- User Info and Desktop Logout -->
                <div class="hidden md:flex md:items-center md:space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="bg-blue-500 px-2 py-1 rounded text-sm">
                            {{ Auth::user()->role_id }}
                        </span>
                        <span>Welcome, {{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </button>
                    </form>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" id="mobile-menu-button" class="text-white hover:bg-blue-700 focus:outline-none focus:bg-blue-700 p-2 rounded">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (hidden by default) -->
        <div id="mobile-menu" class="md:hidden hidden bg-blue-700 border-t border-blue-500">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <!-- Dashboard Link -->
                <a href="{{ route($dashboardRoute) }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>

                <!-- Admin Mobile Menu -->
                @if($userRole === 'Admin')
                    <a href="{{ url('/admin/users') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-users mr-2"></i>Users
                    </a>
                    <a href="{{ url('/admin/roles') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-user-tag mr-2"></i>Roles
                    </a>
                    <a href="{{ url('/maintenance-requests') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-clipboard-list mr-2"></i>All Requests
                    </a>
                @endif

                <!-- Property Manager Mobile Menu -->
                @if($userRole === 'Property Manager')
                    <a href="{{ url('/maintenance-requests') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-clipboard-list mr-2"></i>Maintenance Requests
                    </a>
                    <a href="{{ url('/properties') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-building mr-2"></i>Properties
                    </a>
                    <a href="{{ url('/units') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-door-open mr-2"></i>Units
                    </a>
                    <a href="{{ url('/assets') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-cube mr-2"></i>Assets
                    </a>
                @endif

                <!-- Contractor Mobile Menu -->
                @if($userRole === 'Contractor')
                    <a href="{{ url('/contractor/assigned-requests') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-clipboard-list mr-2"></i>My Assignments
                    </a>
                @endif

                <!-- Tenant Mobile Menu -->
                @if($userRole === 'Tenant')
                    <a href="{{ url('/maintenance-requests') }}" class="block hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-clipboard-list mr-2"></i>My Requests
                    </a>
                @endif

                <!-- Mobile User Info and Logout -->
                <div class="border-t border-blue-500 pt-3 mt-3">
                    <div class="flex items-center justify-between px-3 py-2">
                        <div class="flex items-center space-x-2">
                            <span class="bg-blue-500 px-2 py-1 rounded text-sm">
                                {{ Auth::user()->role_id }}
                            </span>
                            <span class="text-sm">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ url('/logout') }}" class="px-3 py-2">
                        @csrf
                        <button type="submit" class="w-full text-left hover:bg-blue-600 px-3 py-2 rounded transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <main>
        @yield('content')
    </main>

    @stack('scripts')
    
    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-button').click(function() {
                $('#mobile-menu').slideToggle(200);
                // Toggle hamburger icon
                const icon = $(this).find('i');
                if (icon.hasClass('fa-bars')) {
                    icon.removeClass('fa-bars').addClass('fa-times');
                } else {
                    icon.removeClass('fa-times').addClass('fa-bars');
                }
            });

            // Close mobile menu when clicking outside
            $(document).click(function(event) {
                if (!$(event.target).closest('#mobile-menu, #mobile-menu-button').length) {
                    if ($('#mobile-menu').is(':visible')) {
                        $('#mobile-menu').slideUp(200);
                        $('#mobile-menu-button i').removeClass('fa-times').addClass('fa-bars');
                    }
                }
            });

            // Close mobile menu when window is resized to desktop
            $(window).resize(function() {
                if ($(window).width() > 768) {
                    $('#mobile-menu').hide();
                    $('#mobile-menu-button i').removeClass('fa-times').addClass('fa-bars');
                }
            });
        });
    </script>
</body>
</html>