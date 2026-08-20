@extends('admin.layout')
@section('title', 'إدارة الوظائف')
@section('content')
<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h2 style="margin:0; font-size: 18px; font-weight: 600;">الوظائف المتاحة</h2>
    <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary"><i class='bx bx-plus'></i> إضافة وظيفة جديدة</a>
</div>
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>الوظيفة</th>
                    <th>القسم</th>
                    <th>نوع العمل</th>
                    <th>الموقع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td><div style="font-weight: 600;">{{ $job->title }}</div></td>
                    <td><span class="badge badge-secondary">{{ $job->category->name ?? 'بدون قسم' }}</span></td>
                    <td>{{ $job->work_type }}</td>
                    <td>{{ $job->location }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-light" style="padding: 6px 12px;"><i class='bx bx-edit'></i></a>
                            <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px;" onclick="return confirm('هل أنت متأكد من الحذف؟')"><i class='bx bx-trash'></i></button>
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
