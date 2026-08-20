@extends('admin.layout')
@section('title', 'المرشحين')
@section('content')
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>المرشح</th>
                    <th>المسمى الوظيفي</th>
                    <th>رقم الهاتف</th>
                    <th>تاريخ التسجيل</th>
                </tr>
            </thead>
            <tbody>
                @foreach($candidates as $candidate)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="user-avatar" style="background:#f1f5f9; color:#475569;">
                                @if(isset($candidate->candidateProfile->image))
                                    <img src="{{ asset('storage/' . $candidate->candidateProfile->image) }}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                                @else
                                    <i class='bx bx-user'></i>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight: 600;">{{ $candidate->name }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $candidate->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $candidate->candidateProfile->job_title ?? 'غير محدد' }}</td>
                    <td>{{ $candidate->candidateProfile->phone ?? 'غير محدد' }}</td>
                    <td>{{ $candidate->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
                @if($candidates->isEmpty())
                    <tr><td colspan="4" style="text-align:center; padding: 40px; color: var(--text-muted);">لا يوجد مرشحين حتى الآن.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
