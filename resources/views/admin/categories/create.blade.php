@extends('admin.layout')
@section('title', 'إضافة قسم جديد')
@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">اسم القسم</label>
            <input type="text" name="name" class="form-control" placeholder="مثال: هندسة البرمجيات" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">حفظ القسم</button>
    </form>
</div>
@endsection
