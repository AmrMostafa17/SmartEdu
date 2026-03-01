<?php
class HomeController extends Controller {
    
    public function index() {
        // عرض الصفحة الرئيسية
        $this->view('home');
    }
    
    public function contact() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // هنا يمكنك حفظ الرسالة في قاعدة البيانات
            // أو إرسالها عبر البريد الإلكتروني
            
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $subject = $_POST['subject'] ?? '';
            $message = $_POST['message'] ?? '';
            
            // حفظ في قاعدة البيانات (اختياري)
            // يمكنك إنشاء جدول للرسائل
            
            // إرسال إشعار للنظام
            // يمكنك استخدام mail() لإرسال البريد
            
            $_SESSION['contact_success'] = 'شكراً لتواصلك معنا! سنرد عليك قريباً';
            
            header('Location: ' . SITE_URL . '/home#contact');
            exit;
        }
        
        $this->view('home');
    }
}
?>