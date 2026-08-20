@extends('candidate.layout')
@section('title', 'تفاصيل الوظيفة')
@section('content')
<style>
    .job-header { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); text-align: center; margin-bottom: 30px; position: relative; overflow: hidden; }
    .job-header::before { content: ''; position: absolute; top: 0; right: 0; left: 0; height: 5px; background: var(--primary); }
    .job-header h1 { margin: 0 0 10px 0; color: #111827; font-size: 32px; font-weight: 800; }
    .job-header .category { display: inline-block; padding: 6px 15px; background: #ecfdf5; color: #059669; border-radius: 20px; font-weight: 600; margin-bottom: 15px; font-size: 14px;}
    
    .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 25px; border-top: 1px solid #f3f4f6; padding-top: 25px; }
    .meta-item { text-align: center; }
    .meta-item span { display: block; color: #6b7280; font-size: 13px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;}
    .meta-item strong { color: #111827; font-size: 16px; }

    .content-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); margin-bottom: 30px; }
    .content-card h3 { color: #111827; font-size: 20px; border-right: 4px solid var(--primary); padding-right: 15px; margin-top: 0; margin-bottom: 20px;}
    .content-card p { color: #4b5563; line-height: 1.8; font-size: 16px; margin-bottom: 0; white-space: pre-wrap; }
    
    .apply-section { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; position: sticky; bottom: 20px; border: 1px solid #f3f4f6; z-index: 50; }
</style>

<a href="{{ route('candidate.jobs.index') }}" style="color: #6b7280; text-decoration: none; display: inline-block; margin-bottom: 15px; font-weight: 500;">&larr; العودة للوظائف</a>

<div class="job-header">
    <span class="category">{{ $job->category ? $job->category->name : 'تصنيف عام' }}</span>
    <h1>{{ $job->title }}</h1>
    
    <div class="meta-grid">
        <div class="meta-item"><span>الموقع</span><strong>📍 {{ $job->location }}</strong></div>
        <div class="meta-item"><span>نظام العمل</span><strong>💼 {{ $job->work_type }}</strong></div>
        <div class="meta-item"><span>الراتب المتوقع</span><strong>💰 {{ $job->salary ? '$'.$job->salary : 'يحدد لاحقاً' }}</strong></div>
        <div class="meta-item"><span>آخر موعد</span><strong>⏳ {{ $job->application_deadline ?? 'مفتوح' }}</strong></div>
    </div>
</div>

<div class="content-card">
    <h3>الوصف الوظيفي</h3>
    <p>{{ $job->description }}</p>
</div>

<div class="content-card">
    <h3>المهارات المطلوبة</h3>
    <p>{{ $job->required_skills }}</p>
</div>

<div class="apply-section">
    @if($hasApplied)
        <div style="color: #059669; font-size: 18px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 10px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            لقد قمت بالتقديم على هذه الوظيفة مسبقاً بنجاح
        </div>
        <a href="{{ route('candidate.applications') }}" class="btn btn-primary" style="margin-top: 15px; padding: 10px 20px;">متابعة طلباتك</a>
    @else
        <h3 style="margin-top: 0; color: #111827; margin-bottom: 15px;">هل أنت مستعد للانضمام؟</h3>
        <form action="{{ route('candidate.jobs.apply', $job->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="font-size: 18px; padding: 15px 40px; border-radius: 30px; box-shadow: 0 4px 15px rgba(16,185,129,0.3); width: 100%; max-width: 300px; transition: transform 0.2s;">
                تأكيد التقديم (Apply Now)
            </button>
        </form>
    @endif
</div>
@endsection
