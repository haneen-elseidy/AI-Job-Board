<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Job;
use App\Models\CandidateProfile;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        
        $categories = [
            'هندسة البرمجيات',
            'التصميم والجرافيك',
            'التسويق الرقمي',
            'إدارة المشاريع',
            'المبيعات وتطوير الأعمال'
        ];
        
        $catIds = [];
        $slugs = ['software', 'design', 'marketing', 'management', 'sales'];
        foreach ($categories as $i => $cat) {
            $category = Category::firstOrCreate(['name' => $cat], ['slug' => $slugs[$i]]);
            $catIds[] = $category->id;
        }

        
        $users = [];
        $candidatesData = [
            ['name' => 'أحمد محمود', 'email' => 'ahmed@test.com', 'title' => 'مطور واجهات أمامية', 'skills' => 'HTML, CSS, JavaScript, React'],
            ['name' => 'سارة محمد', 'email' => 'sara@test.com', 'title' => 'مصممة واجهات', 'skills' => 'Figma, Adobe XD, UI/UX'],
            ['name' => 'عمر خالد', 'email' => 'omar@test.com', 'title' => 'مطور خلفي', 'skills' => 'PHP, Laravel, MySQL, Docker'],
            ['name' => 'نور حسن', 'email' => 'nour@test.com', 'title' => 'مسوقة رقمية', 'skills' => 'SEO, Social Media, Google Ads'],
            ['name' => 'يوسف كمال', 'email' => 'youssef@test.com', 'title' => 'مدير مشاريع', 'skills' => 'Agile, Scrum, Jira'],
            ['name' => 'ليلى علي', 'email' => 'laila@test.com', 'title' => 'محللة بيانات', 'skills' => 'Python, SQL, Tableau'],
            ['name' => 'كريم مجدي', 'email' => 'karim@test.com', 'title' => 'مهندس DevOps', 'skills' => 'AWS, Docker, CI/CD, Linux'],
            ['name' => 'منى سمير', 'email' => 'mona@test.com', 'title' => 'كاتبة محتوى', 'skills' => 'Copywriting, SEO, Arabic']
        ];

        foreach ($candidatesData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => Hash::make('password'), 'role' => 'candidate']
            );
            $users[] = $user;

            CandidateProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'job_title' => $data['title'],
                    'skills' => $data['skills'],
                    'phone' => '01' . rand(0, 9) . rand(10000000, 99999999),
                    'description' => 'أنا ' . $data['title'] . ' شغوف بتطوير مهاراتي والعمل في بيئة ديناميكية.'
                ]
            );
        }

        
        $jobsData = [
            ['title' => 'مطور Laravel أول', 'cat' => 0, 'skills' => 'PHP, Laravel, MySQL', 'type' => 'Remote', 'salary' => 1500, 'location' => 'الرياض (عن بعد)'],
            ['title' => 'مصمم UI/UX', 'cat' => 1, 'skills' => 'Figma, UI/UX', 'type' => 'Hybrid', 'salary' => 800, 'location' => 'القاهرة'],
            ['title' => 'أخصائي SEO', 'cat' => 2, 'skills' => 'SEO, Google Analytics', 'type' => 'On-site', 'salary' => 1000, 'location' => 'دبي'],
            ['title' => 'مطور React.js', 'cat' => 0, 'skills' => 'JavaScript, React, CSS', 'type' => 'Remote', 'salary' => 1200, 'location' => 'عن بعد'],
            ['title' => 'Scrum Master', 'cat' => 3, 'skills' => 'Scrum, Agile, Jira', 'type' => 'On-site', 'salary' => 2000, 'location' => 'جدة'],
            ['title' => 'مهندس بيانات', 'cat' => 0, 'skills' => 'Python, SQL, ETL', 'type' => 'On-site', 'salary' => 1800, 'location' => 'الدوحة'],
            ['title' => 'مسؤول مبيعات B2B', 'cat' => 4, 'skills' => 'Sales, B2B, CRM', 'type' => 'Hybrid', 'salary' => 1200, 'location' => 'الكويت'],
            ['title' => 'مطور Full Stack', 'cat' => 0, 'skills' => 'PHP, Laravel, React, MySQL', 'type' => 'Remote', 'salary' => 2500, 'location' => 'عن بعد'],
            ['title' => 'صانع محتوى إبداعي', 'cat' => 2, 'skills' => 'Content Creation, Copywriting', 'type' => 'Remote', 'salary' => 500, 'location' => 'عمان'],
            ['title' => 'مهندس Cloud / DevOps', 'cat' => 0, 'skills' => 'AWS, CI/CD, Docker', 'type' => 'On-site', 'salary' => 2200, 'location' => 'الرياض']
        ];

        $createdJobs = [];
        foreach ($jobsData as $index => $jd) {
            $job = Job::firstOrCreate(
                ['title' => $jd['title']],
                [
                    'category_id' => $catIds[$jd['cat']],
                    'description' => 'نحن نبحث عن ' . $jd['title'] . ' للانضمام إلى فريقنا المتميز. ستكون مسؤولاً عن أداء المهام المطلوبة بكفاءة عالية.',
                    'required_skills' => $jd['skills'],
                    'location' => $jd['location'],
                    'work_type' => $jd['type'],
                    'salary' => $jd['salary'],
                    'created_at' => Carbon::now()->subDays(rand(1, 10))
                ]
            );
            $createdJobs[] = $job;
        }

        
        foreach ($users as $user) {
            shuffle($createdJobs);
            $jobsToApply = array_slice($createdJobs, 0, rand(2, 4));
            
            foreach ($jobsToApply as $j) {
                $status = ['pending', 'accepted', 'rejected'][rand(0, 2)];
                JobApplication::firstOrCreate(
                    ['user_id' => $user->id, 'job_id' => $j->id],
                    ['status' => $status, 'created_at' => Carbon::now()->subDays(rand(1, 5))]
                );
            }
        }
    }
}
