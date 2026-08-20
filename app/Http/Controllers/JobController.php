<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('category')->get();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'required|string',
            'required_skills' => 'required|string',
            'location' => 'required|string',
            'work_type' => 'required|in:Remote,On-site,Hybrid',
            'salary' => 'nullable|numeric',
            'application_deadline' => 'nullable|date',
        ]);
        
        Job::create($data);
        return redirect()->route('admin.jobs.index')->with('success', 'تم إضافة الوظيفة بنجاح');
    }

    public function edit(Job $job)
    {
        $categories = Category::all();
        return view('admin.jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'required|string',
            'required_skills' => 'required|string',
            'location' => 'required|string',
            'work_type' => 'required|in:Remote,On-site,Hybrid',
            'salary' => 'nullable|numeric',
            'application_deadline' => 'nullable|date',
        ]);
        
        $job->update($data);
        return redirect()->route('admin.jobs.index')->with('success', 'تم تعديل الوظيفة بنجاح');
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'تم حذف الوظيفة');
    }
}
