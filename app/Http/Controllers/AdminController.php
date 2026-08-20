<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $candidatesCount = User::where('role', 'candidate')->count();
        $jobsCount = Job::count();
        $applicationsCount = JobApplication::count();
        
        $recentApplications = JobApplication::with(['user.candidateProfile', 'job'])->latest()->take(5)->get();
        $recentJobs = Job::with('category')->latest()->take(4)->get();
        
        return view('admin.dashboard', compact('candidatesCount', 'jobsCount', 'applicationsCount', 'recentApplications', 'recentJobs'));
    }

    public function candidates()
    {
        $candidates = User::where('role', 'candidate')->with('candidateProfile')->latest()->get();
        return view('admin.candidates.index', compact('candidates'));
    }

    public function applications()
    {
        $applications = JobApplication::with(['job', 'user.candidateProfile'])->latest()->get();
        return view('admin.applications.index', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
        $request->validate(['status' => 'required|in:pending,accepted,rejected,canceled']);
        $application->update(['status' => $request->status]);
        
        if (in_array($request->status, ['accepted', 'rejected'])) {
            $application->user->notify(new \App\Notifications\ApplicationStatusUpdated($application));
        }
        
        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}
