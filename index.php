<?php
if (isset($_SESSION['user_id'])) {
    header('Location: /SmartEdu/public/dashboard');
    exit;
}
define('SITE_URL', 'http://localhost/SmartEdu/public');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartEdu - نظام إدارة المدارس الذكي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f0f4ff;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></svg>');
            background-size: 50px;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23f0f4ff' fill-opacity='1' d='M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            color: white;
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #ffd700;
        }

        .hero p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .btn-hero {
            padding: 15px 35px;
            border-radius: 30px;
            font-weight: 700;
        }

        .btn-white {
            background: white;
            color: #667eea;
            border: none;
        }

        .btn-outline {
            border: 2px solid white;
            color: white;
            background: transparent;
        }

        /* Stats */
        .hero-stats {
            margin-top: 50px;
        }

        .hero-stats h3 {
            color: white;
            font-size: 2rem;
            font-weight: 800;
        }

        .hero-stats small {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Floating Cards */
        .floating-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            color: white;
            text-align: center;
            margin-bottom: 15px;
        }

        .floating-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        /* Features */
        .features {
            padding: 80px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .feature-card {
            background: #f8fafc;
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: white;
        }

        /* Schools */
        .schools {
            padding: 80px 0;
            background: #f0f4ff;
        }

        .school-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .school-card:hover {
            transform: scale(1.03);
        }

        .school-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: white;
        }

        /* Testimonials */
        .testimonials {
            padding: 80px 0;
            background: #1e293b;
            color: white;
        }

        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        /* Contact */
        .contact {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .contact-card {
            background: white;
            border-radius: 25px;
            padding: 40px;
        }

        .contact-info-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 15px;
        }

        .contact-info-box i {
            width: 45px;
            height: 45px;
            background: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: white;
            padding: 60px 0 20px;
        }

        .footer-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer h5 {
            color: white;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #818cf8;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 10px;
            text-decoration: none;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Nav */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
        }

        .nav-brand {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a href="#" class="nav-brand"><i class="fas fa-graduation-cap me-2"></i>SmartEdu</a>
            <div class="d-flex gap-2">
                <a href="<?= SITE_URL ?>/auth/login" class="btn btn-outline-primary btn-sm">دخول</a>
                <a href="<?= SITE_URL ?>/auth/register" class="btn btn-primary btn-sm">حساب جديد</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <h1>نظام إدارة المدارس<br><span>الذكي</span></h1>
                    <p>منصة SmartEdu تربط جميع أطراف العملية التعليمية: المديرين، المعلمين، الطلاب، وأولياء الأمور في مكان واحد.</p>
                    <div class="d-flex gap-3">
                        <a href="<?= SITE_URL ?>/auth/register" class="btn btn-hero btn-white"><i class="fas fa-rocket me-2"></i>ابدأ الآن</a>
                        <a href="#features" class="btn btn-hero btn-outline">اعرف المزيد</a>
                    </div>
                    <div class="hero-stats d-flex gap-5">
                        <div>
                            <h3 class="text-primary fw-bold ">+500</h3><small>مدرسة</small>
                        </div>
                        <div>
                            <h3 class="text-primary fw-bold ">+50K</h3><small>طالب</small>
                        </div>
                        <div>
                            <h3 class="text-primary fw-bold ">+3K</h3><small>معلم</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="floating-card"><i class="fas fa-user-shield"></i>
                                <h6>لوحة المدير</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="floating-card"><i class="fas fa-chalkboard-teacher"></i>
                                <h6>لوحة المعلم</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="floating-card"><i class="fas fa-user-graduate"></i>
                                <h6>لوحة الطالب</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="floating-card"><i class="fas fa-users"></i>
                                <h6>ولي الأمر</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>مميزات النظام</h2>
                <p>كل ما تحتاجه مدرستك في منصة واحدة</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                        <h5>لوحة المدير</h5>
                        <p class="text-muted">إدارة شاملة مع إحصائيات وتقارير مفصلة</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h5>لوحة المعلم</h5>
                        <p class="text-muted">إضافة واجبات ودرجات وتقييم سلوك</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-user-graduate"></i></div>
                        <h5>لوحة الطالب</h5>
                        <p class="text-muted">عرض الدرجات والواجبات والإشعارات</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-users"></i></div>
                        <h5>ولي الأمر</h5>
                        <p class="text-muted">متابعة أداء الأبناء بشكل مباشر</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-bell"></i></div>
                        <h5>إشعارات تلقائية</h5>
                        <p class="text-muted">تنبيهات عند درجات منخفضة وسلوك</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                        <h5>تقارير</h5>
                        <p class="text-muted">رسوم بيانية وتقارير شاملة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Schools -->
    <section class="schools" id="schools">
        <div class="container">
            <div class="section-title">
                <h2>المدارس التي تعتمد علينا</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-3">
                    <div class="school-card">
                        <div class="school-logo"><i class="fas fa-school"></i></div>
                        <h6>مدرسة الأوائل</h6><small>القاهرة</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="school-card">
                        <div class="school-logo"><i class="fas fa-university"></i></div>
                        <h6>معهد المستقبل</h6><small>الإسكندرية</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="school-card">
                        <div class="school-logo"><i class="fas fa-graduation-cap"></i></div>
                        <h6>مدارس الرؤية</h6><small>الرياض</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>آراء عملائنا</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar mx-auto"><i class="fas fa-user"></i></div>
                        <h6>أحمد محمد</h6><small>مدير مدرسة الأوائل</small>
                        <p class="mt-3" style="opacity:0.8">نظام SmartEdu غيّر طريقة إدارتنا للمدرسة تماماً.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar mx-auto"><i class="fas fa-user"></i></div>
                        <h6>سارة أحمد</h6><small>معلمة لغة عربية</small>
                        <p class="mt-3" style="opacity:0.8">أحب سهولة إضافة الواجبات والدرجات.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="contact-card">
                        <h3 class="text-center mb-4">اتصل بنا</h3>
                        <div class="contact-info-box">
                            <i class="fas fa-phone"></i>
                            <div><strong>01123228587</strong><br><small>تواصل واتساب</small></div>
                        </div>
                        <div class="contact-info-box">
                            <i class="fas fa-envelope"></i>
                            <div><strong>FeedBack</strong>
                                 <div class="col-md-12"><input type="text" class="form-control" placeholder="الاسم"> </div>
                                <div class="col-md-12"> <input type="email" class="form-control" placeholder="البريد الإلكتروني"> </div>
                                <div class="col-12"> <input type="tel" class="form-control" placeholder="رقم الهاتف"> </div>
                                <div class="col-12"> <textarea class="form-control" rows="4" placeholder="الرسالة"></textarea> </div>
                                <div class="col-12 text-center"> <button onclick="return confirm('You Need any Ubdate Message')" type="submit" class="btn btn-primary btn-lg"> <i class="fas fa-paper-plane me-2"></i> إرسال </button> </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <a href="#" class="footer-brand"><i class="fas fa-graduation-cap me-2"></i>SmartEdu</a>
                <p style="opacity:0.7;margin:15px 0">نظام SmartEdu هو الحل الأمثل لإدارة المدارس باحترافية.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2">
                <h5>روابط</h5>
                <ul class="footer-links">
                    <li><a href="#">الرئيسية</a></li>
                    <li><a href="#features">المميزات</a></li>
                    <li><a href="#schools">المدارس</a></li>
                    <li><a href="#contact">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h5>الحلول</h5>
                <ul class="footer-links">
                    <li><a href="#">للمدارس</a></li>
                    <li><a href="#">للمعلمين</a></li>
                    <li><a href="#">لأولياء الأمور</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>تواصل معنا</h5>
                <ul class="footer-links">
                    <li><i class="fas fa-phone me-2"></i> 01123228587</li>
                    <li><i class="fas fa-envelope me-2"></i> hdjjdhsjsl@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 SmartEdu. جميع الحقوق محفوظة | صنع بـ ❤️ بواسطة <a href="https://www.linkedin.com/in/amr-mustafa-a891673b4?utm_source=share_via&utm_content=profile&utm_medium=member_android">Amr Mustafa</a></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>