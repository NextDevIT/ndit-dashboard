<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', 'Dashboard') - {{ $branding['app_name'] ?? config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @include('ndit-dashboard::partials.styles')
    @stack('styles')
</head>

<body>
    @include('ndit-dashboard::partials.admin-bar')
    <div class="dashboard-layout">
        <!-- Sidebar - Conditional based on role -->
        @if(array_intersect(config('ndit-dashboard.admin_roles', ['admin', 'super-admin']), auth()->user()?->nditRoleSlugs() ?? []))
            @include('ndit-dashboard::partials.admin-sidebar')
        @else
            @include('ndit-dashboard::partials.user-sidebar')
        @endif

        <!-- Main Content -->
        <div class="main-content">
            <!-- App banner (banner_view) -->
            @if(filled(config('ndit-dashboard.banner_view')))
                @include(config('ndit-dashboard.banner_view'))
            @endif

            <!-- Top Bar -->
            @include('ndit-dashboard::partials.topbar')

            <!-- Impersonation Banner -->
            @include('ndit-dashboard::partials.impersonation-banner')

            <!-- Page Content -->
            <main class="page-content">
                <!-- Flash Messages -->
                @include('ndit-dashboard::partials.flash-messages')

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Global Modal -->
    @include('ndit-dashboard::partials.modal')

    @include('ndit-dashboard::partials.scripts')
    @stack('scripts')
</body>

</html>