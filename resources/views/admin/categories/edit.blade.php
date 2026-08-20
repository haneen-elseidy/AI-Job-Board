@extends('admin.layout')
@section('title', 'تعديل القسم')
@section('content')
<div class="card">
    @if ($errors->any())
        <div style="color: #dc3545; margin-bottom: 15px; background: #f8d7da; padding: 10px; border-radius: 5px;">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>اسم القسم</label>
            <input type="text" name="name" value="{{ $category->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">تحديث القسم</button>
    </form>
</div>
@endsection
