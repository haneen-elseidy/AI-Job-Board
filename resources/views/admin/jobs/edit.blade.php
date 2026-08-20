@extends('admin.layout')
@section('title', 'تعديل الوظيفة')
@section('content')
<div class="card">
    @if ($errors->any())
        <div style="color: #dc3545; margin-bottom: 15px; background: #f8d7da; padding: 10px; border-radius: 5px;">يرجى مراجعة البيانات المدخلة.</div>
    @endif
    <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>عنوان الوظيفة</label>
            <input type="text" name="title" value="{{ $job->title }}" required>
        </div>
        <div class="form-group">
            <label>القسم</label>
            <select name="category_id">
                <option value="">-- بدون قسم --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $job->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>وصف الوظيفة</label>
            <textarea name="description" rows="4" required>{{ $job->description }}</textarea>
        </div>
        <div class="form-group">
            <label>المهارات المطلوبة</label>
            <textarea name="required_skills" rows="3" required>{{ $job->required_skills }}</textarea>
        </div>
        <div class="form-group">
            <label>الموقع</label>
            <input type="text" name="location" value="{{ $job->location }}" required>
        </div>
        <div class="form-group">
            <label>نوع العمل</label>
            <select name="work_type" required>
                <option value="On-site" {{ $job->work_type == 'On-site' ? 'selected' : '' }}>في مقر الشركة (On-site)</option>
                <option value="Remote" {{ $job->work_type == 'Remote' ? 'selected' : '' }}>عن بعد (Remote)</option>
                <option value="Hybrid" {{ $job->work_type == 'Hybrid' ? 'selected' : '' }}>هجين (Hybrid)</option>
            </select>
        </div>
        <div class="form-group">
            <label>الراتب المتوقع (اختياري)</label>
            <input type="number" name="salary" step="0.01" value="{{ $job->salary }}">
        </div>
        <div class="form-group">
            <label>الموعد النهائي للتقديم</label>
            <input type="date" name="application_deadline" value="{{ $job->application_deadline }}">
        </div>
        <button type="submit" class="btn btn-primary">تحديث الوظيفة</button>
    </form>
</div>
@endsection
