@extends('candidate.layout')
@section('title', 'نظرة عامة')
@section('content')
<style>
    .welcome-banner { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2); }
    .welcome-banner h2 { margin-top: 0; font-size: 28px; }
    .stat-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .stat-card { background: white; padding: 25px; border-radius: 12px; border-right: 5px solid var(--primary); box-shadow: 0 2px 10px rgba(0,0,0,0.02); display: flex; align-items: center; justify-content: space-between; }
    .stat-card h3 { margin: 0; color: #6b7280; font-size: 16px; font-weight: 500; }
    .stat-card h2 { margin: 10px 0 0 0; color: #1f2937; font-size: 32px; }
    .stat-icon { background: #d1fae5; color: #10b981; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .btn-outline { border: 1px solid var(--primary); color: var(--primary); background: transparent; }
    .btn-outline:hover { background: var(--primary); color: white; }

    .ai-recommendations { margin-top: 40px; }
    .ai-header { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 18px; font-weight: 700; color: var(--text-primary); }
    .ai-header i { color: #8b5cf6; font-size: 24px; }
    
    .jobs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; }
    .job-card { background: white; border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s; position: relative; border: 1px solid var(--border-color); display: flex; flex-direction: column;}
    .job-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: #8b5cf6; }
    .job-title { font-size: 18px; color: var(--text-primary); margin: 0 0 12px 0; font-weight: 700; line-height: 1.4;}
    .job-category { color: white; font-size: 12px; font-weight: 700; margin-bottom: 12px; display: inline-block; background: #8b5cf6; padding: 6px 12px; border-radius: 6px;}
    .job-meta { display: flex; flex-direction: column; gap: 10px; color: var(--text-secondary); font-size: 14px; margin-bottom: 24px; flex: 1;}
    .job-meta-item { display: flex; align-items: center; gap: 8px; font-weight: 500;}
    .job-meta-item i { font-size: 18px; color: var(--text-tertiary); }
    .job-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border-color); }
</style>

@if(!$profileComplete)
    <div class="alert-warning" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div><strong>تنبيه:</strong> ملفك الشخصي غير مكتمل! يرجى إكمال المهارات والمسمى الوظيفي لتفعيل ترشيحات الذكاء الاصطناعي.</div>
        <a href="{{ route('candidate.profile') }}" class="btn btn-primary" style="padding: 6px 12px; font-size: 14px;">إكمال الملف</a>
    </div>
@endif

<div class="welcome-banner">
    <h2>مرحباً بك مجدداً، {{ Auth::user()->name }}! 👋</h2>
    <p style="opacity: 0.9; font-size: 16px;">مستقبلك المهني يبدأ من هنا. اكتشف أحدث الوظائف المناسبة لمهاراتك.</p>
    <a href="{{ route('candidate.jobs.index') }}" class="btn" style="background: white; color: #059669; font-weight: bold; margin-top: 15px;">استكشف الوظائف</a>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <div>
            <h3>الوظائف المُقدم عليها</h3>
            <h2>{{ $applicationsCount }}</h2>
            <a href="{{ route('candidate.applications') }}" style="color: var(--primary); text-decoration: none; font-size: 14px; display: inline-block; margin-top: 10px;">عرض التفاصيل &larr;</a>
        </div>
        <div class="stat-icon">📄</div>
    </div>
    <div class="stat-card" style="border-right-color: #3b82f6;">
        <div>
            <h3>حالة الملف الشخصي</h3>
            <h2 style="font-size: 24px; margin-top: 15px; color: {{ $profileComplete ? '#10b981' : '#f59e0b' }}">{{ $profileComplete ? 'مكتمل 100%' : 'بحاجة لإكمال' }}</h2>
            <a href="{{ route('candidate.profile') }}" style="color: #3b82f6; text-decoration: none; font-size: 14px; display: inline-block; margin-top: 10px;">تحديث البيانات &larr;</a>
        </div>
        <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;">👤</div>
    </div>
</div>

@if($profileComplete)
<div class="ai-recommendations">
    <div class="ai-header">
        <i class='bx bx-brain'></i> ترشيحات الذكاء الاصطناعي بناءً على مهاراتك
    </div>
    
    @if(empty($recommendedJobs))
        <div style="text-align: center; padding: 40px; background: white; border-radius: var(--radius-lg); border: 1px dashed var(--border-color);">
            <i class='bx bx-search-alt' style="font-size: 40px; color: var(--text-tertiary); margin-bottom: 10px;"></i>
            <p style="color: var(--text-secondary); margin: 0;">نحن نبحث باستمرار عن وظائف تطابق مهاراتك بشكل مثالي. لا توجد ترشيحات دقيقة حالياً.</p>
        </div>
    @else
        <div class="jobs-grid">
            @foreach($recommendedJobs as $item)
                @php $job = $item['job']; @endphp
                <div class="job-card">
                    <div>
                        <span class="job-category"><i class='bx bx-target-lock'></i> توافق {{ $item['score'] }}%</span>
                        <h3 class="job-title">{{ $job->title }}</h3>
                    </div>
                    
                    <div class="job-meta">
                        <div class="job-meta-item"><i class='bx bx-map'></i> {{ $job->location }}</div>
                        <div class="job-meta-item"><i class='bx bx-briefcase-alt'></i> {{ $job->work_type }}</div>
                        <div class="job-meta-item"><i class='bx bx-money'></i> {{ $job->salary ? '$'.$job->salary : 'غير محدد' }}</div>
                    </div>
                    
                    <div class="job-footer">
                        <span style="font-size: 12px; color: var(--text-tertiary); font-weight: 600;">{{ $job->created_at->diffForHumans() ?? 'مؤخراً' }}</span>
                        <a href="{{ route('candidate.jobs.show', $job->id) }}" class="btn btn-primary" style="padding: 8px 16px; border-radius: 20px; background: #8b5cf6;">التقديم الآن</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif
@endsection
