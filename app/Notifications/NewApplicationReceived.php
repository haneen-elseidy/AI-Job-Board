<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\JobApplication;

class NewApplicationReceived extends Notification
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
        return [
            'title' => 'طلب توظيف جديد',
            'message' => "قام {$this->application->user->name} بالتقديم على وظيفة ({$this->application->job->title}).",
            'url' => route('admin.applications.index'),
            'type' => 'new_application'
        ];
    }
}
