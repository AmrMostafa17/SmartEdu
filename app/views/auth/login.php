<!-- app/views/auth/login.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - SmartEdu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 40px; max-width: 400px; width: 100%; }
        .form-control { border-radius: 10px; padding: 12px; border: 2px solid #e0e0e0; }
        .form-control:focus { border-color: #667eea; box-shadow: none; }
        .btn-login { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 12px; font-weight: bold; }
        .logo { font-size: 2rem; color: #667eea; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center logo">
            <i class="fas fa-graduation-cap"></i>
            <h4 class="mt-2">SmartEdu</h4>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" action="<?= URL ?>/auth/login">
            <div class="mb-3">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" placeholder="admin@smartedu.com" required>
            </div>
            <div class="mb-3">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-login">تسجيل الدخول</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="<?= URL ?>/auth/register" class="text-muted">إنشاء حساب جديد</a>
        </div>
    </div>
</body>
</html>