<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التوظيف الذكية | AI Job Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --dark: #0f172a;
            --light: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--light); color: var(--text-main); overflow-x: hidden; }
        
        
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px); position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .logo { font-size: 24px; font-weight: 800; color: var(--dark); display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo i { color: var(--primary); font-size: 30px; }
        
        .nav-buttons { display: flex; gap: 15px; }
        .btn { padding: 10px 24px; border-radius: 8px; font-size: 15px; font-weight: 700; text-decoration: none; transition: 0.3s; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;}
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: var(--primary); color: white; }
        .btn-primary { background: var(--primary); color: white; border: 2px solid var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }

        
        .hero {
            min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; padding: 120px 20px 60px; position: relative; overflow: hidden;
        }
        
        
        .blob-1 { position: absolute; top: -10%; right: -5%; width: 500px; height: 500px; background: rgba(16, 185, 129, 0.15); filter: blur(80px); border-radius: 50%; z-index: -1; }
        .blob-2 { position: absolute; bottom: 10%; left: -10%; width: 400px; height: 400px; background: rgba(139, 92, 246, 0.15); filter: blur(80px); border-radius: 50%; z-index: -1; }
        
        .hero-badge {
            background: #ecfdf5; color: #059669; padding: 8px 16px; border-radius: 20px;
            font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;
            margin-bottom: 24px; border: 1px solid #a7f3d0;
        }
        
        .hero h1 { font-size: 56px; font-weight: 800; color: var(--dark); line-height: 1.2; margin-bottom: 24px; max-width: 800px; }
        .hero h1 span { background: linear-gradient(to left, var(--primary), #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        .hero p { font-size: 20px; color: var(--text-muted); max-width: 600px; margin-bottom: 40px; line-height: 1.6; }
        
        .hero-buttons { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        .hero-buttons .btn { padding: 16px 32px; font-size: 18px; border-radius: 12px; }

        
        .features { padding: 80px 5%; background: white; position: relative; z-index: 10;}
        .section-title { text-align: center; font-size: 36px; font-weight: 800; margin-bottom: 60px; color: var(--dark); }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; max-width: 1200px; margin: 0 auto; }
        .feature-card { padding: 40px; background: var(--light); border-radius: 20px; text-align: center; transition: 0.3s; border: 1px solid #e2e8f0; }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); border-color: var(--primary); }
        .feature-icon { width: 80px; height: 80px; background: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 40px; color: var(--primary); margin: 0 auto 24px; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.1); }
        .feature-card h3 { font-size: 24px; font-weight: 700; margin-bottom: 16px; color: var(--dark); }
        .feature-card p { color: var(--text-muted); line-height: 1.6; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 40px; }
            .hero p { font-size: 16px; }
            .hero-buttons .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <nav class="navbar">
        <a href="/" class="logo">
            <i class='bx bx-brain'></i> AI Job Board
        </a>
        <div class="nav-buttons">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">لوحة الإدارة</a>
                @else
                    <a href="{{ route('candidate.dashboard') }}" class="btn btn-primary">حسابي</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">تسجيل الدخول</a>
                <a href="{{ route('register') }}" class="btn btn-primary">حساب جديد</a>
            @endauth
        </div>
    </nav>

    <header class="hero">
        <div class="hero-badge"><i class='bx bxs-zap'></i> مدعوم بالذكاء الاصطناعي (AI)</div>
        <h1>مستقبلك المهني يبدأ من هنا، <span>بذكاء ودقة!</span></h1>
        <p>أول منصة توظيف ذكية تستخدم خوارزميات الذكاء الاصطناعي لمطابقة مهاراتك مع أفضل الوظائف المتاحة وتوجيه مسارك المهني باحترافية.</p>
        
        <div class="hero-buttons">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary"><i class='bx bx-grid-alt'></i> الذهاب للوحة التحكم</a>
                @else
                    <a href="{{ route('candidate.jobs.index') }}" class="btn btn-primary"><i class='bx bx-search'></i> تصفح الوظائف الآن</a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn btn-primary"><i class='bx bx-rocket'></i> ابدأ الآن مجاناً</a>
                <a href="{{ route('login') }}" class="btn btn-outline"><i class='bx bx-log-in'></i> لدي حساب بالفعل</a>
            @endauth
        </div>
    </header>

    <section class="features">
        <h2 class="section-title">لماذا تختار منصتنا؟</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="color: #8b5cf6; box-shadow: 0 10px 20px rgba(139, 92, 246, 0.1);"><i class='bx bx-target-lock'></i></div>
                <h3>ترشيحات ذكية</h3>
                <p>نظام التوصية الخاص بنا يحلل مهاراتك ومسماك الوظيفي ليرشح لك الوظائف التي تتوافق معك بنسبة فائقة الدقة.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class='bx bx-bot'></i></div>
                <h3>مساعد AI تفاعلي</h3>
                <p>مساعد ذكي متوفر على مدار الساعة ليجيب على استفساراتك، ويوجهك للمهارات المطلوبة في سوق العمل لرفع فرص قبولك.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="color: #3b82f6; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.1);"><i class='bx bxs-bell-ring'></i></div>
                <h3>إشعارات فورية</h3>
                <p>ابقَ على اطلاع دائم. ستتلقى إشعارات فورية بمجرد أن يتم اتخاذ قرار بشأن طلب التوظيف الخاص بك.</p>
            </div>
        </div>
    </section>
</body>
</html>
