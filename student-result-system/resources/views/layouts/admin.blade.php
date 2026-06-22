<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-white to-cyan-50">
    <div class="min-h-full">
        <!-- Modern Sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
            <div class="flex flex-col flex-grow bg-gradient-to-b from-blue-600 via-blue-500 to-cyan-500 shadow-2xl">
                <!-- Logo Section -->
                <div class="flex items-center flex-shrink-0 px-6 py-6 bg-white/10 backdrop-blur-sm">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white p-2 rounded-xl shadow-lg">
                            <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-white text-lg font-bold leading-tight">CMS</h1>
                            <p class="text-blue-100 text-xs">Admin Dashboard</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 flex-1 px-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) bg-white/20 shadow-lg @else hover:bg-white/10 @endif group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-white transition-all duration-200">
                        <div class="@if(request()->routeIs('admin.dashboard')) bg-white shadow-lg @else bg-white/20 @endif p-2 rounded-lg mr-3 transition-all duration-200">
                            <i class="fas fa-chart-line @if(request()->routeIs('admin.dashboard')) text-blue-600 @else text-white @endif text-base"></i>
                        </div>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="@if(request()->routeIs('admin.students.*')) bg-white/20 shadow-lg @else hover:bg-white/10 @endif group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-white transition-all duration-200">
                        <div class="@if(request()->routeIs('admin.students.*')) bg-white shadow-lg @else bg-white/20 @endif p-2 rounded-lg mr-3 transition-all duration-200">
                            <i class="fas fa-user-graduate @if(request()->routeIs('admin.students.*')) text-blue-600 @else text-white @endif text-base"></i>
                        </div>
                        Students
                    </a>
                    <a href="{{ route('admin.subjects.index') }}" class="@if(request()->routeIs('admin.subjects.*')) bg-white/20 shadow-lg @else hover:bg-white/10 @endif group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-white transition-all duration-200">
                        <div class="@if(request()->routeIs('admin.subjects.*')) bg-white shadow-lg @else bg-white/20 @endif p-2 rounded-lg mr-3 transition-all duration-200">
                            <i class="fas fa-book @if(request()->routeIs('admin.subjects.*')) text-blue-600 @else text-white @endif text-base"></i>
                        </div>
                        Subjects
                    </a>
                    <a href="{{ route('admin.results.index') }}" class="@if(request()->routeIs('admin.results.*')) bg-white/20 shadow-lg @else hover:bg-white/10 @endif group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-white transition-all duration-200">
                        <div class="@if(request()->routeIs('admin.results.*')) bg-white shadow-lg @else bg-white/20 @endif p-2 rounded-lg mr-3 transition-all duration-200">
                            <i class="fas fa-clipboard-check @if(request()->routeIs('admin.results.*')) text-blue-600 @else text-white @endif text-base"></i>
                        </div>
                        Results
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="@if(request()->routeIs('admin.settings.*')) bg-white/20 shadow-lg @else hover:bg-white/10 @endif group flex items-center px-4 py-3.5 text-sm font-medium rounded-xl text-white transition-all duration-200">
                        <div class="@if(request()->routeIs('admin.settings.*')) bg-white shadow-lg @else bg-white/20 @endif p-2 rounded-lg mr-3 transition-all duration-200">
                            <i class="fas fa-cog @if(request()->routeIs('admin.settings.*')) text-blue-600 @else text-white @endif text-base"></i>
                        </div>
                        Settings
                    </a>
                </nav>

                <!-- User Profile & Logout -->
                <div class="flex-shrink-0 p-4 bg-white/10 backdrop-blur-sm">
                    <div class="flex items-center justify-between mb-3 p-3 bg-white/10 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white p-2 rounded-full">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">{{ Auth::user()->name }}</p>
                                <p class="text-blue-100 text-xs">Administrator</p>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full group flex items-center justify-center px-4 py-3 text-sm font-medium rounded-xl text-white bg-red-500/80 hover:bg-red-500 transition-all duration-200 shadow-lg">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="lg:pl-72 flex flex-col flex-1">
            <!-- Top navbar - STICKY -->
            <div class="sticky top-0 z-50 flex-shrink-0 flex h-20 bg-white shadow-md border-b border-blue-100">
                <div class="flex-1 px-6 flex justify-between items-center">
                    <div class="flex-1 flex items-center">
                        <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-400 text-xl cursor-pointer hover:text-blue-600 transition"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="flex items-center space-x-2">
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-500 p-1.5 rounded-full">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Admin</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scrollable Content Area -->
            <main class="flex-1 overflow-y-auto">
                <div class="py-8">
                    <div class="max-w-7xl mx-auto px-6">
                        @if(session('success'))
                            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-r-xl shadow-lg animate-fade-in">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                                    <span class="font-medium">{{ session('success') }}</span>
                                </div>
                            </div>
                        @endif
                        
                        @if(session('error'))
                            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-xl shadow-lg animate-fade-in">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-red-500 mr-3 text-xl"></i>
                                    <span class="font-medium">{{ session('error') }}</span>
                                </div>
                            </div>
                        @endif
                        
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
