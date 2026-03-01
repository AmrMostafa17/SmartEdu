<!-- app/views/home.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartEdu - نظام إدارة المدارس الذكي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 60px;
            color: white;
        }
        .feature-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
        }
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="hero text-center mb-5">
            <h1 class="display-3 mb-4">🎓 SmartEdu</h1>
            <h3 class="mb-4">نظام إدارة المدارس الذكي</h3>
            <p class="lead mb-4">منصة متكاملة لإدارة الطلاب والمدرسين وأولياء الأمور</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= URL ?>/auth/login" class="btn btn-light btn-lg px-5">تسجيل الدخول</a>
                <a href="<?= URL ?>/auth/register" class="btn btn-outline-light btn-lg px-5">إنشاء حساب</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                    <h5>لوحة المدير</h5>
                    <p class="text-muted">إدارة شاملة للنظام والطلاب والمدرسين</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h5>لوحة المعلم</h5>
                    <p class="text-muted">إضافة واجبات ودرجات وتقييمات سلوكية</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-user-graduate"></i></div>
                    <h5>لوحة الطالب</h5>
                    <p class="text-muted">عرض الدرجات والواجبات والإشعارات</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h5>لوحة ولي الأمر</h5>
                    <p class="text-muted">متتابعة أداء الأبناء والتواصل</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>