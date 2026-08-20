@extends('candidate.layout')
@section('title', 'استكشاف الوظائف')
@section('content')
<style>
    .search-card { background: white; padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border-color); margin-bottom: 30px; box-shadow: var(--shadow-sm); }
    .search-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; align-items: end;}
    
    .jobs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
    .job-card { background: white; border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s; position: relative; border: 1px solid var(--border-color); display: flex; flex-direction: column;}
    .job-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: var(--accent-primary); }
    .job-title { font-size: 18px; color: var(--text-primary); margin: 0 0 12px 0; font-weight: 700; line-height: 1.4;}
    .job-category { color: var(--accent-primary); font-size: 12px; font-weight: 700; margin-bottom: 12px; display: inline-block; background: var(--accent-light); padding: 6px 12px; border-radius: 6px;}
    .job-meta { display: flex; flex-direction: column; gap: 10px; color: var(--text-secondary); font-size: 14px; margin-bottom: 24px; flex: 1;}
    .job-meta-item { display: flex; align-items: center; gap: 8px; font-weight: 500;}
    .job-meta-item i { font-size: 18px; color: var(--text-tertiary); }
    .job-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border-color); }
</style>

<div class="search-card">
    <form action="{{ route('candidate.jobs.index') }}" method="GET" class="search-grid">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">كلمة مفتاحية</label>
            <input type="text" name="search" class="form-control" placeholder="المسمى الوظيفي..." value="{{ request('search') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">القسم</label>
            <select name="category_id" class="form-control">
                <option value="">كل الأقسام</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">نظام العمل</label>
            <select name="work_type" class="form-control">
                <option value="">الكل</option>
                <option value="Remote" {{ request('work_type') == 'Remote' ? 'selected' : '' }}>عن بعد (Remote)</option>
                <option value="On-site" {{ request('work_type') == 'On-site' ? 'selected' : '' }}>مقر الشركة (On-site)</option>
                <option value="Hybrid" {{ request('work_type') == 'Hybrid' ? 'selected' : '' }}>هجين (Hybrid)</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">الموقع</label>
            <input type="text" name="location" class="form-control" placeholder="المدينة أو الدولة" value="{{ request('location') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="width: 100%; height: 50px;"><i class='bx bx-search'></i> بحث وتصفية</button>
        </div>
    </form>
</div>

@if($jobs->isEmpty())
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: var(--radius-lg); border: 1px dashed var(--border-color);">
        <div style="font-size: 50px; margin-bottom: 15px; color: var(--text-tertiary);"><i class='bx bx-search-alt-2'></i></div>
        <h3 style="color: var(--text-primary);">لا توجد وظائف تطابق بحثك</h3>
        <p style="color: var(--text-secondary);">حاول استخدام كلمات مفتاحية مختلفة أو إزالة بعض الفلاتر.</p>
        <a href="{{ route('candidate.jobs.index') }}" class="btn btn-light" style="margin-top: 15px;">مسح الفلاتر</a>
    </div>
@else
    <div class="jobs-grid">
        @foreach($jobs as $job)
            <div class="job-card">
                <div>
                    <span class="job-category">{{ $job->category ? $job->category->name : 'تصنيف عام' }}</span>
                    <h3 class="job-title">{{ $job->title }}</h3>
                </div>
                
                <div class="job-meta">
                    <div class="job-meta-item"><i class='bx bx-map'></i> {{ $job->location }}</div>
                    <div class="job-meta-item"><i class='bx bx-briefcase-alt'></i> {{ $job->work_type }}</div>
                    <div class="job-meta-item"><i class='bx bx-money'></i> {{ $job->salary ? '$'.$job->salary : 'غير محدد' }}</div>
                </div>
                
                <div class="job-footer">
                    <span style="font-size: 12px; color: var(--text-tertiary); font-weight: 600;">{{ $job->created_at->diffForHumans() ?? 'مؤخراً' }}</span>
                    <a href="{{ route('candidate.jobs.show', $job->id) }}" class="btn btn-primary" style="padding: 8px 16px; border-radius: 20px;">التفاصيل والتقديم</a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
