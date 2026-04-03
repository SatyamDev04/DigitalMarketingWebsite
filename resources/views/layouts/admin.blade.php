<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — NexusGrow Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-body">

<div class="admin-layout">
    {{-- Sidebar --}}
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <span class="logo-mark">N</span>
            <span>NexusGrow <em>Admin</em></span>
        </div>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge"></i> Dashboard
            </a>
            <a href="{{ route('admin.leads') }}" class="{{ request()->routeIs('admin.leads*') ? 'active' : '' }}">
                <i class="fas fa-inbox"></i> Leads
            </a>
            <a href="{{ route('admin.posts') }}" class="{{ request()->routeIs('admin.posts*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Blog Posts
            </a>
            <a href="{{ route('home') }}" target="_blank">
                <i class="fas fa-globe"></i> View Site
            </a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="admin-logout">
            @csrf
            <button type="submit"><i class="fas fa-right-from-bracket"></i> Logout</button>
        </form>
    </aside>

    {{-- Main --}}
    <main class="admin-main">
        <div class="admin-topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <span class="admin-user"><i class="fas fa-user-circle"></i> {{ session('admin_user', 'Admin') }}</span>
        </div>

        @if(session('success'))
            <div class="admin-alert admin-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="admin-alert admin-alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <div class="admin-content">
            @yield('admin-content')
        </div>
    </main>
</div>

</body>
</html>
