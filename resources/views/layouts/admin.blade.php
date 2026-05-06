<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard')</title>
    <!-- Tailwind CSS (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Smooth transition for sidebar */
        .sidebar-transition {
            transition: width 0.3s ease, margin 0.3s ease;
        }
        /* When sidebar is hidden */
        .sidebar-hidden {
            width: 0 !important;
            overflow: hidden;
            padding: 0;
            margin: 0;
        }
        .sidebar-hidden .sidebar-content {
            opacity: 0;
            visibility: hidden;
        }
        /* Modern scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        /* Make sidebar narrower */
        #sidebar {
            width: 240px;
        }
        
        /* Adjust content for narrower sidebar */
        .sidebar-content {
            width: 240px;
        }
        
        /* Make navigation items more compact */
        .sidebar-content nav a {
            padding: 8px 12px;
        }
        
        .sidebar-content nav a .w-8.h-8 {
            width: 28px;
            height: 28px;
        }
        
        .sidebar-content nav a i {
            font-size: 0.875rem;
        }
        
        .sidebar-content nav a span {
            font-size: 0.75rem;
        }
        
        /* Logo area more compact */
        .sidebar-content .p-6 {
            padding: 16px;
        }
        
        .sidebar-content .p-6 .w-10.h-10 {
            width: 36px;
            height: 36px;
        }
        
        .sidebar-content .p-6 h1 {
            font-size: 1rem;
        }
        
        .sidebar-content .p-6 p {
            font-size: 0.625rem;
        }
        
        /* Footer more compact */
        .sidebar-content .p-4 {
            padding: 12px;
        }
        
        /* Space between items */
        .sidebar-content nav {
            padding: 12px;
        }
        
        .sidebar-content nav .space-y-1 > * + * {
            margin-top: 2px;
        }
        
        /* Logo image styles */
        .logo-image {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            #sidebar {
                width: 220px;
            }
            .sidebar-content {
                width: 220px;
            }
        }
        
        @media (max-width: 768px) {
            #sidebar {
                width: 200px;
            }
            .sidebar-content {
                width: 200px;
            }
        }

        /* Badge styles */
        .inc-badge {
            background-color: #ef4444;
            color: white;
            font-size: 0.625rem;
            font-weight: 600;
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            margin-left: auto;
            animation: pulse 2s infinite;
        }

        .alumni-badge {
            background-color: #8b5cf6;
            color: white;
            font-size: 0.625rem;
            font-weight: 600;
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            margin-left: auto;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        /* Dropdown animation */
        .dropdown-enter {
            animation: dropdownFade 0.2s ease-out;
        }
        
        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar - Narrower version -->
        <aside id="sidebar" class="bg-gradient-to-b from-red-700 to-red-800 text-white flex-shrink-0 sidebar-transition shadow-2xl">
            <div class="sidebar-content h-full flex flex-col sidebar-scroll overflow-y-auto">
                <!-- Logo Area - More compact with actual logo -->
                <div class="p-4 border-b border-red-600/50">
                    <div class="flex items-center space-x-2">
                        <div class="w-9 h-9 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center overflow-hidden p-1">
                            <!-- Replace graduation cap with actual logo -->
                            <img src="{{ asset('shclogo.png') }}" 
                                 alt="SHC Logo" 
                                 class="logo-image"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'32\' height=\'32\' viewBox=\'0 0 100 100\'%3E%3Crect width=\'100\' height=\'100\' fill=\'%23dc2626\'/%3E%3Ctext x=\'50\' y=\'55\' font-size=\'14\' text-anchor=\'middle\' fill=\'white\' font-family=\'Arial\'%3ESHC%3C/text%3E%3C/svg%3E'">
                        </div>
                        <div>
                            <h1 class="text-base font-bold tracking-tight">Sacred Heart College</h1>
                            <p class="text-[10px] text-red-200 font-medium">of Lucena City</p>
                        </div>
                    </div>
                </div>

                <!-- Main Navigation -->
                <nav class="flex-1 px-3 py-4 space-y-0.5">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-tachometer-alt text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Dashboard</span>
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- Students (Active) - COUNT REMOVED -->
                    <a href="{{ route('admin.students.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.students.*') && !request()->routeIs('admin.students.alumni') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-users text-sm {{ request()->routeIs('admin.students.*') && !request()->routeIs('admin.students.alumni') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Students</span>
                        @if(request()->routeIs('admin.students.*') && !request()->routeIs('admin.students.alumni'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- Alumni & Inactive - COUNT REMOVED -->
                    <a href="{{ route('admin.students.alumni') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.students.alumni') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-graduation-cap text-sm {{ request()->routeIs('admin.students.alumni') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Alumni & Inactive</span>
                        @if(request()->routeIs('admin.students.alumni'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- Courses -->
                    <a href="{{ route('admin.courses.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.courses.*') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-book-open text-sm {{ request()->routeIs('admin.courses.*') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Courses</span>
                        @if(request()->routeIs('admin.courses.*'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- Academic Rules -->
                    <a href="{{ route('admin.rules.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.rules.*') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-gavel text-sm {{ request()->routeIs('admin.rules.*') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Academic Rules</span>
                        @if(request()->routeIs('admin.rules.*'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- INC MANAGEMENT - COUNT KEPT (NO CHANGE) -->
                    <a href="{{ route('admin.inc.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.inc.*') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-exclamation-circle text-sm {{ request()->routeIs('admin.inc.*') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">INC Management</span>
                        
                        <!-- Active INC Count Badge - KEPT -->
                        @php
                            use App\Models\Grade;
                            $activeIncCount = Grade::activeInc()->count();
                        @endphp
                        @if($activeIncCount > 0)
                            <span class="inc-badge">{{ $activeIncCount }}</span>
                        @endif
                        
                        @if(request()->routeIs('admin.inc.*'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>

                    <!-- Downloads -->
                    <a href="{{ route('admin.downloads.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-white/10 transition-all duration-200 group {{ request()->routeIs('admin.downloads.*') ? 'bg-white/15 shadow-md' : '' }}">
                        <div class="w-7 h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover:bg-white/10 transition">
                            <i class="fas fa-download text-sm {{ request()->routeIs('admin.downloads.*') ? 'text-white' : 'text-red-200' }}"></i>
                        </div>
                        <span class="text-xs font-medium flex-1">Downloads</span>
                        @if(request()->routeIs('admin.downloads.*'))
                            <span class="w-1 h-1 bg-white rounded-full"></span>
                        @endif
                    </a>
                </nav>

                <!-- Simple Footer -->
                <div class="p-3 border-t border-red-600/50">
                    <p class="text-[10px] text-red-300 text-center">v1.0.0</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center border-b border-gray-200">
                <div class="flex items-center">
                    <!-- Hamburger Menu Button -->
                    <button id="menuToggle" class="text-gray-600 hover:text-gray-900 focus:outline-none mr-4 p-2 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
                </div>
                
                <!-- User Dropdown - UPDATED to match student design -->
                <div class="relative text-gray-600">
                    <button id="userDropdownBtn" class="flex items-center space-x-2 focus:outline-none bg-gray-50 hover:bg-gray-100 px-3 py-2 rounded-lg transition">
                        @php
                            $adminName = Auth::guard('admin')->user()->full_name ?? 'Admin';
                            $adminEmail = Auth::guard('admin')->user()->email ?? 'admin@shc.edu.ph';
                            $initials = strtoupper(substr($adminName, 0, 1) . (strpos($adminName, ' ') !== false ? substr(explode(' ', $adminName)[1] ?? '', 0, 1) : 'A'));
                        @endphp
                        <div class="w-8 h-8 bg-gradient-to-br from-red-700 to-red-800 rounded-full flex items-center justify-center text-white shadow-md">
                            <span class="text-xs font-bold">{{ $initials }}</span>
                        </div>
                        <span class="text-sm font-medium text-gray-700 max-w-[120px] truncate">{{ $adminName }}</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50 dropdown-enter">
                        <!-- User Header - Same as student design -->
                        <div class="bg-gradient-to-r from-red-700 to-red-800 px-4 py-3 text-white">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-base">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <p class="font-bold text-sm">{{ $adminName }}</p>
                                    <p class="text-xs text-red-200">{{ $adminEmail }}</p>
                                    <p class="text-xs text-white/60">System Administrator</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dropdown Menu Items -->
                        <div class="p-1">
                            <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200">
                                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 mr-3">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="text-sm font-medium">My Profile</span>
                            </a>
                            
                            <a href="{{ route('admin.notifications') }}" class="flex items-center px-4 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200">
                                <div class="w-8 h-8 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600 mr-3">
                                    <i class="fas fa-bell text-sm"></i>
                                </div>
                                <span class="text-sm font-medium">Notifications</span>
                            </a>
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <a href="{{ route('admin.help') }}" class="flex items-center px-4 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200">
                                <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 mr-3">
                                    <i class="fas fa-question-circle text-sm"></i>
                                </div>
                                <span class="text-sm font-medium">Help / Support</span>
                            </a>
                            
                            <a href="{{ route('admin.contact') }}" class="flex items-center px-4 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200">
                                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center text-green-600 mr-3">
                                    <i class="fas fa-envelope text-sm"></i>
                                </div>
                                <span class="text-sm font-medium">Contact Support</span>
                            </a>
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200 group">
                                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center text-red-600 mr-3">
                                        <i class="fas fa-sign-out-alt text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium text-red-600">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                {{-- Success Message - RESTORED for all pages --}}
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            <span>{{ session('info') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                            <span>{{ session('warning') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Safe error checking --}}
                @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const userDropdownBtn = document.getElementById('userDropdownBtn');
        const userDropdown = document.getElementById('userDropdown');

        // Toggle sidebar
        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-hidden');
            });
        }

        // Toggle user dropdown
        if (userDropdownBtn && userDropdown) {
            userDropdownBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!userDropdown.contains(e.target) && !userDropdownBtn.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }

        // Handle responsive sidebar
        function handleResize() {
            if (window.innerWidth < 768) {
                sidebar.classList.add('sidebar-hidden');
            } else {
                sidebar.classList.remove('sidebar-hidden');
            }
        }

        handleResize();
        window.addEventListener('resize', handleResize);
    </script>
</body>
</html>