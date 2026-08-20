<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة | AI Job Board</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class='bx bx-briefcase-alt-2'></i> <span>AI Job Board</span>
        </div>
        <div class="sidebar-menu">
            <span style="font-size: 11px; font-weight: 700; color: var(--text-muted); padding: 0 16px 8px; text-transform: uppercase;">لوحة الإدارة</span>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class='bx bx-grid-alt'></i> الرئيسية
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class='bx bx-category'></i> إدارة الأقسام
            </a>
            <a href="{{ route('admin.jobs.index') }}" class="sidebar-link {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">
                <i class='bx bx-briefcase'></i> إدارة الوظائف
            </a>
            <a href="{{ route('admin.candidates.index') }}" class="sidebar-link {{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}">
                <i class='bx bx-group'></i> المرشحين
            </a>
            <a href="{{ route('admin.applications.index') }}" class="sidebar-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class='bx bx-file'></i> طلبات التوظيف
            </a>
        </div>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light" style="width: 100%; justify-content: flex-start; color: var(--danger);"><i class='bx bx-log-out'></i> تسجيل الخروج</button>
            </form>
        </div>
    </div>
    
    <div class="main-wrapper">
        <div class="topbar">
            <h1 class="topbar-title">@yield('title', 'نظرة عامة')</h1>
            <div style="display: flex; align-items: center;">
                @include('components.notifications')
                <div class="user-profile">
                    <span>{{ Auth::user()->name }}</span>
                    <div class="user-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</div>
                </div>
            </div>
        </div>
        <div class="content-area">
            <div class="container">
                @if(session('success'))
                    <div class="alert alert-success"><i class='bx bx-check-circle' style="font-size: 20px;"></i> {{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error"><i class='bx bx-error-circle' style="font-size: 20px;"></i> {{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    @include('components.chatbot')
</body>
</html>
