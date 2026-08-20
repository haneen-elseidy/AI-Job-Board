<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\JobApplication;

class ApplicationStatusUpdated extends Notification
{
    use Queueable;

    public $application;

    public function __construct(JobApplication $application)
    {
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $statusText = '';
        if ($this->application->status === 'accepted') $statusText = 'قبول';
        elseif ($this->application->status === 'rejected') $statusText = 'رفض';
        else $statusText = 'تحديث';
        
        return [
            'title' => 'تحديث حالة طلب التوظيف',
            'message' => "تم {$statusText} طلب توظيفك في وظيفة ({$this->application->job->title}).",
            'url' => route('candidate.applications'),
            'type' => $this->application->status
        ];
    }
}
