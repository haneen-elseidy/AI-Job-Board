@extends('admin.layout')
@section('title', 'إدارة الأقسام')
@section('content')
<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h2 style="margin:0; font-size: 18px; font-weight: 600;">الأقسام الحالية</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class='bx bx-plus'></i> إضافة قسم جديد</a>
</div>
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم القسم</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td><div style="font-weight: 500;">{{ $category->name }}</div></td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-light" style="padding: 6px 12px;"><i class='bx bx-edit'></i> تعديل</a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px;" onclick="return confirm('هل أنت متأكد من الحذف؟')"><i class='bx bx-trash'></i> حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
