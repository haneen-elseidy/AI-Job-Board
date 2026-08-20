<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Category;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $question = $request->input('question');
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            return response()->json(['answer' => $this->handleAdminQuestion($question)]);
        } else {
            return response()->json(['answer' => $this->handleCandidateQuestion($question, $user)]);
        }
    }

    private function handleAdminQuestion($question)
    {
        switch ($question) {
            case 'candidates_count':
                $count = User::where('role', 'candidate')->count();
                return "حالياً، يوجد <strong>{$count}</strong> مرشح(ين) مسجلين في النظام.";
                
            case 'most_applied_job':
                $job = Job::withCount('applications')->orderByDesc('applications_count')->first();
                if ($job && $job->applications_count > 0) {
                    return "الوظيفة الأكثر طلباً هي <strong>{$job->title}</strong>، حيث تم التقديم عليها {$job->applications_count} مرة.";
                }
                return "لا توجد طلبات تقديم كافية لتحديد الوظيفة الأكثر طلباً بعد.";
                
            case 'list_jobs':
                $jobs = Job::latest()->take(5)->get();
                if ($jobs->isEmpty()) return "لا توجد وظائف متاحة حالياً.";
                $res = "إليك أحدث الوظائف المتاحة:<br><ul style='margin-top:8px; padding-right:20px;'>";
                foreach($jobs as $job) {
                    $res .= "<li>{$job->title} ({$job->work_type})</li>";
                }
                $res .= "</ul>";
                return $res;
                
            case 'category_jobs':
                $category = Category::withCount('jobs')->orderByDesc('jobs_count')->first();
                if ($category && $category->jobs_count > 0) {
                    return "قسم <strong>{$category->name}</strong> هو الأكثر نشاطاً ويحتوي على أكبر عدد من الوظائف حالياً بـ {$category->jobs_count} وظيفة.";
                }
                return "لا توجد بيانات كافية عن الأقسام والوظائف حالياً.";
                
            default:
                return "عذراً، لم أفهم السؤال.";
        }
    }

    private function handleCandidateQuestion($question, $user)
    {
        $profile = $user->candidateProfile;
        if (!$profile) {
            return "يرجى إكمال ملفك الشخصي أولاً لأتمكن من مساعدتك وتقديم توصيات دقيقة بناءً على بيانات المنصة.";
        }

        switch ($question) {
            case 'best_jobs':
                if (!$profile->job_title) {
                    return "لم تقم بتحديد المسمى الوظيفي الخاص بك. يرجى إضافته لأتمكن من اقتراح الوظائف المناسبة لك من قاعدة بياناتنا.";
                }
                
                
                $jobs = Job::where('title', 'like', '%' . $profile->job_title . '%')
                           ->orWhere('description', 'like', '%' . $profile->job_title . '%')
                           ->latest()->take(3)->get();
                           
                if ($jobs->isNotEmpty()) {
                    $res = "بناءً على مسماك الوظيفي ({$profile->job_title})، وجدت هذه الفرص القوية لك:<br><ul style='margin-top:8px; padding-right:20px;'>";
                    foreach($jobs as $job) {
                        $url = route('candidate.jobs.show', $job->id);
                        $salaryText = $job->salary ? " (براتب ${$job->salary})" : "";
                        $res .= "<li><a href='{$url}' style='color:var(--accent-primary)'>{$job->title}</a>{$salaryText}</li>";
                    }
                    $res .= "</ul>";
                    return $res;
                }
                return "لقد بحثت بعمق، ولم أجد حالياً وظائف تتطابق تماماً مع ({$profile->job_title}). أنصحك بتوسيع بحثك في قسم الوظائف.";

            case 'match_skills':
                if (empty($profile->skills)) {
                    return "ملفك الشخصي لا يحتوي على مهارات. يرجى إضافة مهاراتك لأبحث لك عن الوظائف التي تتطلبها.";
                }
                
                $userSkills = array_map('trim', explode(',', strtolower($profile->skills)));
                $userSkills = array_filter($userSkills);
                
                
                $allJobs = Job::all();
                $scoredJobs = [];
                
                foreach($allJobs as $job) {
                    $jobText = strtolower($job->required_skills . ' ' . $job->description);
                    $matchCount = 0;
                    
                    foreach($userSkills as $skill) {
                        if (str_contains($jobText, $skill)) {
                            $matchCount++;
                        }
                    }
                    
                    if ($matchCount > 0) {
                        $percentage = min(100, round(($matchCount / count($userSkills)) * 100));
                        
                        if ($profile->job_title && str_contains(strtolower($job->title), strtolower($profile->job_title))) {
                            $percentage = min(100, $percentage + 20);
                        }
                        $scoredJobs[] = ['job' => $job, 'score' => $percentage];
                    }
                }
                
                if (!empty($scoredJobs)) {
                    
                    usort($scoredJobs, function($a, $b) { return $b['score'] <=> $a['score']; });
                    $topJobs = array_slice($scoredJobs, 0, 3);
                    
                    $res = "لقد قمت بتحليل مهاراتك باستخدام خوارزمية المطابقة. هذه هي الوظائف الأنسب لك بناءً على نسبة التوافق:<br><ul style='margin-top:8px; padding-right:20px;'>";
                    foreach($topJobs as $item) {
                        $job = $item['job'];
                        $url = route('candidate.jobs.show', $job->id);
                        $badgeColor = $item['score'] > 70 ? 'var(--success)' : 'var(--warning)';
                        $res .= "<li style='margin-bottom:6px;'><a href='{$url}' style='color:var(--accent-primary)'>{$job->title}</a> <span style='font-size:11px; background:{$badgeColor}; color:white; padding:2px 6px; border-radius:4px;'>توافق {$item['score']}%</span></li>";
                    }
                    $res .= "</ul>";
                    return $res;
                }
                return "لم أجد وظائف حالية تتطابق مباشرة مع مهاراتك. حاول تحديث مهاراتك أو اكتساب مهارات جديدة.";

            case 'learn_skills':
                
                
                $careerJobs = Job::where('title', 'like', '%' . $profile->job_title . '%')->get();
                if ($careerJobs->isEmpty()) {
                    $careerJobs = Job::all();
                }
                
                if ($careerJobs->isEmpty()) {
                    return "لا توجد بيانات كافية في سوق العمل حالياً لتقديم توصيات تعليمية دقيقة.";
                }
                
                $allSkills = [];
                foreach ($careerJobs as $job) {
                    if ($job->required_skills) {
                        $skillsList = preg_split('/[,|\n|-]+/', strtolower($job->required_skills));
                        foreach ($skillsList as $s) {
                            $s = trim($s);
                            if (strlen($s) > 2) {
                                $allSkills[] = $s;
                            }
                        }
                    }
                }
                
                if (empty($allSkills)) {
                    return "لا تتوفر حالياً بيانات مهارات كافية في مجال عملك لتحليلها.";
                }
                
                $skillCounts = array_count_values($allSkills);
                arsort($skillCounts); 
                
                $userSkills = [];
                if (!empty($profile->skills)) {
                    $userSkills = array_map('trim', explode(',', strtolower($profile->skills)));
                }
                
                $recommendedSkills = [];
                foreach ($skillCounts as $skill => $count) {
                    if (!in_array($skill, $userSkills) && count($recommendedSkills) < 3) {
                        $recommendedSkills[] = "<strong>" . strtoupper($skill) . "</strong> (مطلوبة في {$count} وظائف بمجالك)";
                    }
                }
                
                if (!empty($recommendedSkills)) {
                    $scope = $profile->job_title ? "في مجال ({$profile->job_title})" : "في سوق العمل";
                    $res = "من خلال تحليل بيانات الوظائف المتاحة {$scope}، اكتشفت أن هذه المهارات ينقصك تعلمها وسترفع فرصة قبولك جداً:<br><ul style='margin-top:8px; padding-right:20px;'>";
                    foreach($recommendedSkills as $rs) {
                        $res .= "<li style='margin-bottom:4px;'>{$rs}</li>";
                    }
                    $res .= "</ul><div style='font-size:12px; color:var(--text-tertiary); margin-top:5px;'><i class='bx bx-bulb'></i> تعلم هذه المهارات سيجعلك متوافقاً مع " . array_sum($skillCounts) . " متطلب وظيفي.</div>";
                    return $res;
                }
                
                return "رائع! أنت تمتلك بالفعل جميع المهارات الأساسية الأكثر طلباً في مجال عملك حالياً. يمكنك التركيز على المهارات الناعمة (Soft Skills).";

            default:
                return "عذراً، لم أفهم السؤال.";
        }
    }
}
