@extends('candidate.layout')
@section('title', 'إعدادات الملف الشخصي')
@section('content')
<style>
    .profile-grid { display: grid; grid-template-columns: 1fr 2.5fr; gap: 30px; }
    .profile-sidebar { background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); height: fit-content; }
    .profile-avatar { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; margin: 0 auto 15px; border: 4px solid #f3f4f6; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: block; }
    .profile-main { background: white; padding: 30px 40px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
    .section-title { font-size: 18px; color: #111827; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .cv-badge { display: inline-block; padding: 8px 15px; background: #eff6ff; color: #2563eb; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 14px; margin-bottom: 15px; border: 1px solid #bfdbfe; transition: all 0.2s;}
    .cv-badge:hover { background: #dbeafe; }
    
    @media (max-width: 768px) {
        .profile-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>

@if ($errors->any())
    <div class="alert-danger" style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-right: 4px solid #ef4444;">
        <ul style="margin:0; padding-right: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('candidate.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="profile-grid">
        <div class="profile-sidebar">
            @if(isset($profile->image))
                <img src="{{ asset('storage/' . $profile->image) }}" alt="Avatar" class="profile-avatar">
            @else
                <div class="profile-avatar" style="background:#f3f4f6; display:flex; align-items:center; justify-content:center; font-size:50px; color:#9ca3af;">👤</div>
            @endif
            <h3 style="margin: 10px 0 5px; color: #111827;">{{ $user->name }}</h3>
            <p style="color: #6b7280; font-size: 15px; margin-top: 0; font-weight:500;">{{ $profile->job_title ?? 'بدون مسمى وظيفي' }}</p>
            
            <div style="margin-top: 25px; text-align: right;">
                <label style="display:block; font-size:14px; font-weight:600; color:#374151; margin-bottom:8px;">تغيير الصورة الشخصية</label>
                <input type="file" name="image" accept="image/*" style="width:100%; font-size:13px; padding:8px; border:1px dashed #d1d5db; border-radius:6px; background:#f9fafb;">
            </div>
            
            <hr style="border:0; border-top:1px solid #e5e7eb; margin: 20px 0;">
            
            <div style="text-align: right;">
                <label style="display:block; font-size:14px; font-weight:600; color:#374151; margin-bottom:8px;">السيرة الذاتية (CV)</label>
                @if(isset($profile->cv))
                    <a href="{{ asset('storage/' . $profile->cv) }}" target="_blank" class="cv-badge">📄 عرض الـ CV الحالي</a>
                @endif
                <input type="file" name="cv" accept=".pdf,.doc,.docx" style="width:100%; font-size:13px; padding:8px; border:1px dashed #d1d5db; border-radius:6px; background:#f9fafb;">
            </div>
        </div>
        
        <div class="profile-main">
            <h3 class="section-title">المعلومات الأساسية</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>الاسم بالكامل</label>
                    <input type="text" name="name" value="{{ $user->name }}" required>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" value="{{ $user->email }}" disabled style="background-color: #f3f4f6; cursor: not-allowed; color:#9ca3af;">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>المسمى الوظيفي</label>
                    <input type="text" name="job_title" value="{{ $profile->job_title ?? '' }}" placeholder="مثال: مطور ويب">
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" value="{{ $profile->phone ?? '' }}" placeholder="مثال: 01000000000">
                </div>
            </div>
            
            <h3 class="section-title" style="margin-top: 15px;">التفاصيل والمهارات</h3>
            <div class="form-group">
                <label>العمر</label>
                <input type="number" name="age" value="{{ $profile->age ?? '' }}" style="width: 100%;">
            </div>
            <div class="form-group">
                <label>المهارات (افصل بينها بفاصلة)</label>
                <textarea name="skills" rows="3" placeholder="مثال: HTML, CSS, JavaScript, Laravel">{{ $profile->skills ?? '' }}</textarea>
            </div>
            <div class="form-group">
                <label>نبذة تعريفية (عنك)</label>
                <textarea name="description" rows="4" placeholder="تحدث عن خبراتك ومؤهلاتك بأسلوب جذاب...">{{ $profile->description ?? '' }}</textarea>
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 16px; padding: 14px; border-radius: 8px;">حفظ التحديثات</button>
            </div>
        </div>
    </div>
</form>
@endsection
