@extends('admin.layout')
@section('title', 'إضافة وظيفة جديدة')
@section('content')
<div class="card">
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">يرجى مراجعة البيانات المدخلة.</div>
    @endif
    <form action="{{ route('admin.jobs.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>عنوان الوظيفة</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>القسم</label>
            <select name="category_id">
                <option value="">-- بدون قسم --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>وصف الوظيفة</label>
            <textarea name="description" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label>المهارات المطلوبة</label>
            <textarea name="required_skills" rows="3" required placeholder="مثال: PHP, Laravel, MySQL"></textarea>
        </div>
        <div class="form-group">
            <label>الموقع</label>
            <input type="text" name="location" required>
        </div>
        <div class="form-group">
            <label>نوع العمل</label>
            <select name="work_type" required>
                <option value="On-site">في مقر الشركة (On-site)</option>
                <option value="Remote">عن بعد (Remote)</option>
                <option value="Hybrid">هجين (Hybrid)</option>
            </select>
        </div>
        <div class="form-group">
            <label>الراتب المتوقع (اختياري)</label>
            <input type="number" name="salary" step="0.01">
        </div>
        <div class="form-group">
            <label>الموعد النهائي للتقديم</label>
            <input type="date" name="application_deadline">
        </div>
        <button type="submit" class="btn btn-primary">حفظ الوظيفة</button>
    </form>
</div>
@endsection
