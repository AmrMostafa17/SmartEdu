<!-- app/views/auth/register.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - SmartEdu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 40px; max-width: 450px; width: 100%; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 2px solid #e0e0e0; }
        .btn-register { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 12px; font-weight: bold; color: white; width: 100%; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center mb-4">
            <i class="fas fa-graduation-cap fa-3x text-primary"></i>
            <h3 class="mt-2">SmartEdu</h3>
            <p class="text-muted">إنشاء حساب جديد</p>
        </div>
        
        <form method="POST" action="<?= URL ?>/auth/register">
            <div class="mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            
            <div class="mb-3">
                <label class="form-label">نوع الحساب</label>
                <select name="role" class="form-select" required>
                    <option value="student">طالب</option>
                    <option value="teacher">معلم</option>
                    <option value="parent">ولي أمر</option>
                    <option value="admin">مدير</option>
                </select>
            </div>
            
            <button type="submit" class="btn-register">إنشاء حساب</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="<?= URL ?>/auth/login" class="text-muted">لديك حساب؟ تسجيل دخول</a>
        </div>
    </div>
</body>
</html>