@extends('candidate.layout')
@section('title', 'طلبات التقديم')
@section('content')
<style>
    .app-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); padding: 25px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;}
    .app-card::before { content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 5px; background: var(--primary); }
    .app-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
    
    .status-badge { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-accepted { background: #dcfce7; color: #166534; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-canceled { background: #f1f5f9; color: #475569; }

    .job-title { margin: 0 0 8px 0; font-size: 18px; color: var(--text-main); font-weight: 700; }
    .job-title a { color: inherit; text-decoration: none; transition: 0.2s; }
    .job-title a:hover { color: var(--primary); }
    .job-meta { margin: 0; font-size: 14px; color: var(--text-muted); display: flex; align-items: center; gap: 10px;}
    .job-meta i { font-size: 16px; }
</style>

@if($applications->isEmpty())
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px dashed #cbd5e1;">
        <div style="font-size: 50px; margin-bottom: 15px;">🚀</div>
        <h3 style="color: var(--text-main); margin-bottom: 10px;">لم تقدم على أي وظيفة بعد!</h3>
        <p style="color: var(--text-muted); margin-bottom: 20px;">اكتشف الفرص المتاحة وابدأ في بناء مستقبلك.</p>
        <a href="{{ route('candidate.jobs.index') }}" class="btn btn-primary" style="padding: 12px 24px; border-radius: 30px;">تصفح الوظائف الآن</a>
    </div>
@else
    <div style="display: flex; flex-direction: column; gap: 15px;">
        @foreach($applications as $app)
            <div class="app-card" style="border-right-color: 
                {{ $app->status == 'accepted' ? '#10b981' : ($app->status == 'rejected' ? '#ef4444' : ($app->status == 'canceled' ? '#94a3b8' : '#f59e0b')) }}">
                
                <div>
                    <h3 class="job-title"><a href="{{ route('candidate.jobs.show', $app->job->id) }}">{{ $app->job->title ?? 'وظيفة غير متاحة' }}</a></h3>
                    <p class="job-meta">
                        <i class='bx bx-calendar'></i> تم التقديم في: {{ $app->created_at->format('M d, Y') }}
                    </p>
                </div>
                
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div>
                        @if($app->status === 'pending') <span class="status-badge status-pending"><i class='bx bx-time'></i> قيد الانتظار</span>
                        @elseif($app->status === 'accepted') <span class="status-badge status-accepted"><i class='bx bx-check-circle'></i> تم القبول</span>
                        @elseif($app->status === 'rejected') <span class="status-badge status-rejected"><i class='bx bx-x-circle'></i> تم الرفض</span>
                        @else <span class="status-badge status-canceled"><i class='bx bx-block'></i> ملغي</span> @endif
                    </div>
                    
                    @if($app->status == 'pending')
                        <div style="border-right: 1px solid var(--border-color); padding-right: 20px; height: 40px; display: flex; align-items: center;">
                            <form action="{{ route('candidate.applications.cancel', $app->id) }}" method="POST" style="margin: 0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light" style="color: var(--danger); font-size: 13px; padding: 8px 12px;" onclick="return confirm('هل أنت متأكد من سحب التقديم؟')"><i class='bx bx-trash'></i> سحب الطلب</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
