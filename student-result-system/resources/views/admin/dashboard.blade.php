@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 rounded-2xl shadow-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-blue-100 text-lg">Here's what's happening with your school today.</p>
                </div>
                <div class="hidden lg:block">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <div class="text-center">
                            <p class="text-blue-100 text-sm">Today's Date</p>
                            <p class="text-white font-bold text-xl">{{ now()->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Students Card -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-blue-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-transparent rounded-bl-full transform group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl shadow-lg">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <span class="text-green-500 text-sm font-semibold bg-green-50 px-3 py-1 rounded-full">
                        <i class="fas fa-arrow-up text-xs"></i> Active
                    </span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total Students</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $stats['total_students'] }}</h3>
                    <p class="text-xs text-gray-400 mt-2">
                        <span class="text-green-600 font-semibold">{{ $stats['active_students'] }}</span> Active
                    </p>
                </div>
            </div>
        </div>

        <!-- Active Students Card -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-green-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500/10 to-transparent rounded-bl-full transform group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-xl shadow-lg">
                        <i class="fas fa-user-check text-white text-2xl"></i>
                    </div>
                    <span class="text-blue-500 text-sm font-semibold bg-blue-50 px-3 py-1 rounded-full">
                        {{ round(($stats['active_students'] / max($stats['total_students'], 1)) * 100) }}%
                    </span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Active Students</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $stats['active_students'] }}</h3>
                    <p class="text-xs text-gray-400 mt-2">Currently enrolled</p>
                </div>
            </div>
        </div>

        <!-- Total Results Card -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-yellow-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-yellow-500/10 to-transparent rounded-bl-full transform group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-4 rounded-xl shadow-lg">
                        <i class="fas fa-clipboard-list text-white text-2xl"></i>
                    </div>
                    <span class="text-green-500 text-sm font-semibold bg-green-50 px-3 py-1 rounded-full">
                        <i class="fas fa-check text-xs"></i> {{ $stats['published_results'] }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total Results</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $stats['total_results'] }}</h3>
                    <p class="text-xs text-gray-400 mt-2">
                        <span class="text-green-600 font-semibold">{{ $stats['published_results'] }}</span> Published
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Subjects Card -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-purple-100 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-transparent rounded-bl-full transform group-hover:scale-110 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-xl shadow-lg">
                        <i class="fas fa-book text-white text-2xl"></i>
                    </div>
                    <span class="text-blue-500 text-sm font-semibold bg-blue-50 px-3 py-1 rounded-full">
                        {{ $stats['active_subjects'] }} Active
                    </span>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-medium mb-1">Total Subjects</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $stats['total_subjects'] }}</h3>
                    <p class="text-xs text-gray-400 mt-2">Available courses</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Activity Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-blue-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Quick Actions</h3>
                <i class="fas fa-bolt text-yellow-500"></i>
            </div>
            <div class="space-y-3">
                <a href="{{ route('admin.students.create') }}" class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 rounded-xl transition-all duration-200 group">
                    <div class="bg-blue-600 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Add Student</p>
                        <p class="text-xs text-gray-500">Register new student</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600 transition"></i>
                </a>
                <a href="{{ route('admin.results.create') }}" class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 rounded-xl transition-all duration-200 group">
                    <div class="bg-green-600 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-clipboard-check text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Add Result</p>
                        <p class="text-xs text-gray-500">Create student result</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-600 transition"></i>
                </a>
                <a href="{{ route('admin.subjects.create') }}" class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 rounded-xl transition-all duration-200 group">
                    <div class="bg-purple-600 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-book-medical text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Add Subject</p>
                        <p class="text-xs text-gray-500">Register new subject</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-purple-600 transition"></i>
                </a>
            </div>
        </div>

        <!-- Recent Results -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-blue-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">Recent Results</h3>
                    <a href="{{ route('admin.results.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center">
                        View All
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Result ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Term</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recent_results as $result)
                            <tr class="hover:bg-blue-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-gradient-to-br from-blue-500 to-cyan-500 p-2 rounded-full mr-3">
                                            <i class="fas fa-user text-white text-xs"></i>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $result->student->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs font-mono bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $result->result_id }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    Term {{ $result->term }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($result->status === 'published') bg-green-100 text-green-800
                                        @elseif($result->status === 'draft') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        @if($result->status === 'published')
                                            <i class="fas fa-check-circle mr-1"></i>
                                        @elseif($result->status === 'draft')
                                            <i class="fas fa-clock mr-1"></i>
                                        @endif
                                        {{ ucfirst($result->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $result->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                                        <p class="text-sm text-gray-500">No results found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
