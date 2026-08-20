<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة المرشح | AI Job Board</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --sidebar-active-bg: #ecfdf5;
            --sidebar-active-text: #059669;
        }
        .user-avatar { background: var(--primary); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class='bx bx-briefcase-alt-2' style="color: var(--primary);"></i> <span>بوابة المرشحين</span>
        </div>
        <div class="sidebar-menu">
            <span style="font-size: 11px; font-weight: 700; color: var(--text-muted); padding: 0 16px 8px; text-transform: uppercase;">لوحة التحكم</span>
            <a href="{{ route('candidate.dashboard') }}" class="sidebar-link {{ request()->routeIs('candidate.dashboard') ? 'active' : '' }}">
                <i class='bx bx-home-alt'></i> الرئيسية
            </a>
            <a href="{{ route('candidate.profile') }}" class="sidebar-link {{ request()->routeIs('candidate.profile') ? 'active' : '' }}">
                <i class='bx bx-user-circle'></i> الملف الشخصي
            </a>
            <a href="{{ route('candidate.jobs.index') }}" class="sidebar-link {{ request()->routeIs('candidate.jobs.*') ? 'active' : '' }}">
                <i class='bx bx-search'></i> استكشاف الوظائف
            </a>
            <a href="{{ route('candidate.applications') }}" class="sidebar-link {{ request()->routeIs('candidate.applications') ? 'active' : '' }}">
                <i class='bx bx-history'></i> طلبات التقديم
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
                    <div class="user-avatar">
                        @if(isset(Auth::user()->candidateProfile->image))
                            <img src="{{ asset('storage/' . Auth::user()->candidateProfile->image) }}" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        @else
                            {{ mb_substr(Auth::user()->name, 0, 1) }}
                        @endif
                    </div>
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
