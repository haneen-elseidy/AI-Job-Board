@extends('admin.layout')
@section('title', 'الرئيسية (لوحة التحكم)')
@section('content')
<style>
    .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-top: 10px; }
    @media (max-width: 992px) { .dashboard-grid { grid-template-columns: 1fr; } }
    .section-title { font-size: 16px; font-weight: 700; color: var(--text-primary); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    
    .recent-item { display: flex; align-items: center; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-color); transition: 0.2s;}
    .recent-item:last-child { border-bottom: none; padding-bottom: 0; }
    .recent-item:hover { background: #f9fafb; border-radius: 8px; padding-right: 10px; padding-left: 10px; margin-left: -10px; margin-right: -10px; }
    
    .job-icon { width: 40px; height: 40px; border-radius: 10px; background: var(--accent-light); color: var(--accent-primary); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;}
    
    
    .clean-table th { background: transparent; padding: 12px 0; border-bottom: 1px solid var(--border-color); color: var(--text-tertiary); font-size: 11px;}
    .clean-table td { padding: 16px 0; border-bottom: 1px solid var(--border-color); background: transparent !important;}
    .clean-table tr:last-child td { border-bottom: none; }
</style>

<div class="stat-grid">
    <div class="stat-box" style="border-top: 4px solid var(--accent-primary);">
        <div class="stat-header">إجمالي المرشحين <div class="stat-icon" style="background: var(--accent-light); color: var(--accent-primary);"><i class='bx bx-user'></i></div></div>
        <h2 class="stat-value">{{ $candidatesCount }}</h2>
    </div>
    <div class="stat-box" style="border-top: 4px solid var(--success);">
        <div class="stat-header">الوظائف المتاحة <div class="stat-icon" style="background: var(--success-light); color: var(--success);"><i class='bx bx-briefcase'></i></div></div>
        <h2 class="stat-value">{{ $jobsCount }}</h2>
    </div>
    <div class="stat-box" style="border-top: 4px solid var(--warning);">
        <div class="stat-header">طلبات التوظيف <div class="stat-icon" style="background: var(--warning-light); color: var(--warning);"><i class='bx bx-file'></i></div></div>
        <h2 class="stat-value">{{ $applicationsCount }}</h2>
    </div>
</div>

<div class="dashboard-grid">
    
    <div class="card" style="padding: 24px;">
        <div class="section-title">
            أحدث طلبات التوظيف 
            <a href="{{ route('admin.applications.index') }}" style="font-size: 13px; color: var(--accent-primary); text-decoration: none; display: flex; align-items: center; gap: 4px;">عرض الكل <i class='bx bx-right-arrow-alt'></i></a>
        </div>
        
        <table class="table clean-table" style="margin: 0;">
            <thead>
                <tr>
                    <th>المرشح</th>
                    <th>الوظيفة</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentApplications as $app)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width:36px; height:36px; border-radius:50%; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8; overflow:hidden;">
                                @if(isset($app->user->candidateProfile->image))
                                    <img src="{{ asset('storage/' . $app->user->candidateProfile->image) }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <i class='bx bxs-user'></i>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight: 700; color: var(--text-primary); font-size: 14px;">{{ $app->user->name }}</div>
                                <div style="font-size: 12px; color: var(--text-tertiary);">{{ $app->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">{{ $app->job->title ?? 'وظيفة محذوفة' }}</span>
                    </td>
                    <td>
                        @if($app->status == 'pending') <span class="badge badge-warning">⏳ انتظار</span>
                        @elseif($app->status == 'accepted') <span class="badge badge-success">✅ قبول</span>
                        @elseif($app->status == 'rejected') <span class="badge badge-danger">❌ رفض</span>
                        @else <span class="badge badge-secondary">🚫 ملغي</span> @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align: center; padding: 40px 20px; color: var(--text-tertiary);">لا توجد طلبات حديثة.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    <div class="card" style="padding: 24px;">
        <div class="section-title">
            أحدث الوظائف المضافة
            <a href="{{ route('admin.jobs.index') }}" style="font-size: 13px; color: var(--accent-primary); text-decoration: none;">إدارة الوظائف</a>
        </div>
        
        <div style="display: flex; flex-direction: column;">
            @forelse($recentJobs as $job)
            <div class="recent-item">
                <div class="job-icon"><i class='bx bx-briefcase-alt'></i></div>
                <div>
                    <div style="font-weight: 700; font-size: 14px; color: var(--text-primary); margin-bottom: 2px;">{{ $job->title }}</div>
                    <div style="font-size: 12px; color: var(--text-tertiary); font-weight: 500;">
                        {{ $job->category->name ?? 'تصنيف عام' }} • {{ $job->work_type }}
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 30px 20px; color: var(--text-tertiary);">لا توجد وظائف مضافة.</div>
            @endforelse
        </div>
        
        <a href="{{ route('admin.jobs.create') }}" class="btn btn-light" style="width: 100%; margin-top: 24px; border: 2px dashed #D1D5DB; background: transparent; color: var(--text-secondary);">
            <i class='bx bx-plus' style="font-size: 18px;"></i> إضافة وظيفة جديدة
        </a>
    </div>
</div>
@endsection
