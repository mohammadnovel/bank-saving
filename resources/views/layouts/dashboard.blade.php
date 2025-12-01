@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
            <!-- Header -->
            <header class="bg-white shadow-sm z-10 border-b border-gray-200">
                <div class="max-w-full mx-auto py-4 px-6 flex justify-between items-center">
                    <div>
                        <h2 class="font-bold text-2xl text-gray-800">@yield('title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ now()->format('l, F j, Y') }}</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</p>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                                {{ Auth::user()->getRoleNames()->first() }}
                            </span>
                        </div>
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="container mx-auto px-6 py-8">
                    @yield('dashboard-content')
                </div>
            </main>
        </div>
    </div>
@endsection