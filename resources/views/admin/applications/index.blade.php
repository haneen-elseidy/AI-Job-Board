@extends('admin.layout')
@section('title', 'طلبات التوظيف')
@section('content')
<style>
    .app-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); padding: 20px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s; }
    .app-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: #cbd5e1; }
    .app-info { display: flex; align-items: center; gap: 20px; flex: 1; }
    .app-avatar { width: 50px; height: 50px; border-radius: 12px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--primary); }
    .app-avatar img { width: 100%; height: 100%; border-radius: 12px; object-fit: cover; }
    .app-details h4 { margin: 0 0 5px 0; font-size: 16px; color: var(--text-main); }
    .app-details p { margin: 0; font-size: 13px; color: var(--text-muted); }
    .app-job { font-weight: 600; color: var(--text-main); background: #f8fafc; padding: 4px 10px; border-radius: 6px; font-size: 12px; }
    .app-actions { display: flex; align-items: center; gap: 15px; }
    .cv-link { display: inline-flex; align-items: center; gap: 5px; color: var(--primary); text-decoration: none; font-weight: 600; font-size: 14px; background: #eff6ff; padding: 8px 12px; border-radius: 8px; transition: 0.2s; }
    .cv-link:hover { background: #dbeafe; }
</style>

@if($applications->isEmpty())
    <div style="text-align: center; padding: 50px; background: white; border-radius: 12px; border: 1px dashed #cbd5e1;">
        <div style="font-size: 40px; color: #94a3b8; margin-bottom: 10px;"><i class='bx bx-folder-open'></i></div>
        <h3 style="color: var(--text-main);">لا توجد طلبات توظيف حالياً</h3>
    </div>
@else
    <div style="display: flex; flex-direction: column; gap: 10px;">
        @foreach($applications as $app)
            <div class="app-card">
                <div class="app-info">
                    <div class="app-avatar">
                        @if(isset($app->user->candidateProfile->image))
                            <img src="{{ asset('storage/' . $app->user->candidateProfile->image) }}">
                        @else
                            <i class='bx bxs-user'></i>
                        @endif
                    </div>
                    <div class="app-details">
                        <h4>{{ $app->user->name }}</h4>
                        <p>{{ $app->user->email }} • <span class="app-job">{{ $app->job->title ?? 'وظيفة محذوفة' }}</span></p>
                    </div>
                </div>
                
                <div style="flex: 1; text-align: center;">
                    <p style="margin: 0; font-size: 12px; color: var(--text-muted);">تاريخ التقديم</p>
                    <div style="font-weight: 500; font-size: 14px; margin-top: 2px;">{{ $app->created_at->format('M d, Y') }}</div>
                </div>

                <div class="app-actions">
                    @if(isset($app->user->candidateProfile->cv))
                        <a href="{{ asset('storage/' . $app->user->candidateProfile->cv) }}" target="_blank" class="cv-link"><i class='bx bxs-file-pdf'></i> عرض الـ CV</a>
                    @else
                        <span style="color: #94a3b8; font-size: 13px; padding: 8px 12px; background: #f8fafc; border-radius: 8px;">لا يوجد CV</span>
                    @endif

                    @if($app->status !== 'canceled')
                        <form action="{{ route('admin.applications.update', $app->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <select name="status" onchange="this.form.submit()" style="
                                padding: 8px 36px 8px 16px; 
                                font-size: 13px; 
                                border-radius: 8px; 
                                font-weight: 700;
                                appearance: none;
                                cursor: pointer;
                                outline: none;
                                border: 1px solid var(--border-color);
                                box-shadow: var(--shadow-sm);
                                transition: all 0.2s;
                                background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%239CA3AF%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E');
                                background-repeat: no-repeat;
                                background-position: left 10px center;
                                background-size: 16px;
                                {{ $app->status == 'pending' ? 'background-color: var(--warning-light); color: #92400E; border-color: #FDE68A;' : '' }}
                                {{ $app->status == 'accepted' ? 'background-color: var(--success-light); color: #065F46; border-color: #A7F3D0;' : '' }}
                                {{ $app->status == 'rejected' ? 'background-color: var(--danger-light); color: #991B1B; border-color: #FECACA;' : '' }}
                            ">
                                <option value="pending" {{ $app->status == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                                <option value="accepted" {{ $app->status == 'accepted' ? 'selected' : '' }}>✅ قبول المرشح</option>
                                <option value="rejected" {{ $app->status == 'rejected' ? 'selected' : '' }}>❌ رفض المرشح</option>
                            </select>
                        </form>
                    @else
                        <span class="badge badge-secondary" style="padding: 8px 12px; font-size: 13px;">🚫 مُلغى من المرشح</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
