<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $applicationsCount = $user->jobApplications()->count();
        $profile = $user->candidateProfile;
        $profileComplete = $profile && $profile->skills && $profile->phone;

        $recommendedJobs = [];
        if ($profileComplete) {
            $allJobs = Job::all();
            $scoredJobs = [];
            
            $userSkills = array_map('trim', explode(',', strtolower($profile->skills)));
            $userSkills = array_filter($userSkills);
            
            foreach($allJobs as $job) {
                $jobText = strtolower($job->required_skills . ' ' . $job->description);
                $matchCount = 0;
                
                foreach($userSkills as $skill) {
                    if (str_contains($jobText, $skill)) {
                        $matchCount++;
                    }
                }
                
                if ($matchCount > 0) {
                    $percentage = min(100, round(($matchCount / max(1, count($userSkills))) * 100));
                    
                    if ($profile->job_title && str_contains(strtolower($job->title), strtolower($profile->job_title))) {
                        $percentage = min(100, $percentage + 30);
                    }
                    
                    if ($profile->description && $profile->job_title) {
                        $keyword = strtolower(explode(' ', $profile->job_title)[0]);
                        if (str_contains(strtolower($job->description), $keyword)) {
                            $percentage = min(100, $percentage + 10);
                        }
                    }
                    $scoredJobs[] = ['job' => $job, 'score' => $percentage];
                }
            }
            
            if (!empty($scoredJobs)) {
                usort($scoredJobs, function($a, $b) { return $b['score'] <=> $a['score']; });
                $recommendedJobs = array_slice($scoredJobs, 0, 3);
            }
        }

        return view('candidate.dashboard', compact('applicationsCount', 'profileComplete', 'recommendedJobs'));
    }

    public function profile()
    {
        $user = Auth::user();
        $profile = $user->candidateProfile ?? new CandidateProfile();
        return view('candidate.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer',
            'job_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'nullable|string',
            'skills' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $user->update(['name' => $data['name']]);
        unset($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profiles', 'public');
        } else {
            unset($data['image']);
        }

        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')->store('cvs', 'public');
        } else {
            unset($data['cv']);
        }

        if ($user->candidateProfile) {
            $user->candidateProfile->update($data);
        } else {
            $user->candidateProfile()->create($data);
        }

        return redirect()->back()->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    public function jobs(Request $request)
    {
        $query = Job::with('category')->latest();
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        
        if ($request->filled('work_type')) {
            $query->where('work_type', $request->work_type);
        }

        $jobs = $query->get();
        $categories = \App\Models\Category::all();
        
        return view('candidate.jobs.index', compact('jobs', 'categories'));
    }

    public function showJob(Job $job)
    {
        $user = Auth::user();
        $hasApplied = $user->jobApplications()->where('job_id', $job->id)->exists();
        return view('candidate.jobs.show', compact('job', 'hasApplied'));
    }

    public function apply(Job $job)
    {
        $user = Auth::user();
        if (!$user->jobApplications()->where('job_id', $job->id)->exists()) {
            $application = JobApplication::create([
                'user_id' => $user->id,
                'job_id' => $job->id,
                'status' => 'pending'
            ]);
            
            $admin = \App\Models\User::where('role', 'admin')->first();
            if ($admin) {
                $admin->notify(new \App\Notifications\NewApplicationReceived($application));
            }
        }
        return redirect()->route('candidate.applications')->with('success', 'تم التقديم على الوظيفة بنجاح');
    }

    public function applications()
    {
        $applications = Auth::user()->jobApplications()->with('job')->latest()->get();
        return view('candidate.applications', compact('applications'));
    }

    public function cancelApplication(JobApplication $application)
    {
        if ($application->user_id === Auth::id()) {
            $application->delete();
        }
        return redirect()->back()->with('success', 'تم إلغاء التقديم');
    }
}
