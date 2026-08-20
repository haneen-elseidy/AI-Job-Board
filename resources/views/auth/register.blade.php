<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب | AI Job Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #3b82f6; 
            --primary-hover: #2563eb;
            --dark: #0f172a;
            --light: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { 
            background-color: var(--light); color: var(--text-main); 
            display: flex; justify-content: center; align-items: center; min-height: 100vh;
            position: relative; overflow-x: hidden; padding: 20px;
        }
        
        
        .blob-1 { position: absolute; top: -10%; left: -5%; width: 500px; height: 500px; background: rgba(59, 130, 246, 0.15); filter: blur(80px); border-radius: 50%; z-index: -1; }
        .blob-2 { position: absolute; bottom: 10%; right: -10%; width: 400px; height: 400px; background: rgba(139, 92, 246, 0.15); filter: blur(80px); border-radius: 50%; z-index: -1; }

        .auth-container {
            background: white; width: 100%; max-width: 440px; padding: 40px;
            border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid var(--border); position: relative; z-index: 10;
        }
        
        .brand { text-align: center; margin-bottom: 25px; display: flex; flex-direction: column; align-items: center;}
        .brand i { font-size: 40px; color: var(--primary); margin-bottom: 10px; }
        .brand h2 { font-size: 24px; font-weight: 800; color: var(--dark); }
        .brand p { color: var(--text-muted); font-size: 14px; margin-top: 5px;}

        .form-group { margin-bottom: 15px; text-align: right;}
        .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; color: var(--text-main); }
        .form-control { 
            width: 100%; padding: 12px 14px; border: 1px solid var(--border); border-radius: 10px;
            font-size: 14px; transition: 0.3s; background: #f8fafc; font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        .btn-primary { 
            width: 100%; padding: 14px; background: var(--primary); color: white;
            border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer;
            transition: 0.3s; font-family: inherit; margin-top: 10px; display: flex; justify-content: center; align-items: center; gap: 8px;
        }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 15px; font-weight: 600; display: flex; align-items: center; gap: 8px;}
        
        .auth-footer { text-align: center; margin-top: 20px; font-size: 14px; color: var(--text-muted); }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 700; margin-right: 5px;}
        .auth-footer a:hover { text-decoration: underline; }
        
        .back-home { position: absolute; top: 30px; right: 30px; text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 5px; transition: 0.2s;}
        .back-home:hover { color: var(--primary); }
    </style>
</head>
<body>
    <div class="blob-1"></div>
    <div class="blob-2"></div>
    
    <a href="/" class="back-home"><i class='bx bx-right-arrow-alt'></i> العودة للرئيسية</a>

    <div class="auth-container">
        <div class="brand">
            <i class='bx bx-rocket'></i>
            <h2>إنشاء حساب جديد</h2>
            <p>انضم إلينا وابدأ رحلتك المهنية بذكاء.</p>
        </div>
        
        @if ($errors->any())
            <div class="alert-error"><i class='bx bx-error-circle'></i> {{ $errors->first() }}</div>
        @endif
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="حنين الصعيدي" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@email.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">كلمة المرور</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <i class='bx bx-show' onclick="togglePassword('password', this)" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 18px;"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">تأكيد كلمة المرور</label>
                <div style="position: relative;">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" required>
                    <i class='bx bx-show' onclick="togglePassword('password_confirmation', this)" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted); font-size: 18px;"></i>
                </div>
            </div>

            <button type="submit" class="btn-primary">إنشاء الحساب <i class='bx bx-user-plus'></i></button>
        </form>
        
        <div class="auth-footer">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
                icon.style.color = 'var(--primary)';
            } else {
                input.type = "password";
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
                icon.style.color = 'var(--text-muted)';
            }
        }
    </script>
</body>
</html>
