<?php
class DashboardController extends Controller {
    
    public function index() {
        // فحص تسجيل الدخول
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $data = [];
        $data['user'] = $_SESSION;
        
        // جلب الإشعارات
        $notificationModel = $this->model('Notification');
        if($notificationModel) {
            $data['notifications'] = $notificationModel->getUserNotifications($_SESSION['user_id']);
            $data['unread_count'] = $notificationModel->getUnreadCount($_SESSION['user_id']);
        }
        
        // التوجيه حسب الدور
        switch($_SESSION['role']) {
            case 'admin':
                $this->adminDashboard($data);
                break;
            case 'teacher':
                $this->teacherDashboard($data);
                break;
            case 'student':
                $this->studentDashboard($data);
                break;
            case 'parent':
                $this->parentDashboard($data);
                break;
            default:
                header('Location: ' . URL . '/auth/logout');
        }
    }
    
    // لوحة المدير
    private function adminDashboard(&$data) {
        $userModel = $this->model('User');
        
        $data['total_students'] = $userModel->countUsers('student');
        $data['total_teachers'] = $userModel->countUsers('teacher');
        $data['total_parents'] = $userModel->countUsers('parent');
        
        // حساب الاشتراك
        $studentCount = $data['total_students'];
        if($studentCount < 300) {
            $data['subscription'] = ['plan' => 'Basic', 'price' => 99, 'color' => 'primary'];
        } elseif($studentCount <= 800) {
            $data['subscription'] = ['plan' => 'Premium', 'price' => 199, 'color' => 'warning'];
        } else {
            $data['subscription'] = ['plan' => 'Enterprise', 'price' => 399, 'color' => 'dark'];
        }
        
        $data['yearly_revenue'] = $data['subscription']['price'] * 12;
        $data['recent_students'] = $userModel->getRecentUsers('student', 10);
        
        $this->view('admin/dashboard', $data);
    }
    
    // لوحة المعلم
    private function teacherDashboard(&$data) {
        $assignmentModel = $this->model('Assignment');
        $gradeModel = $this->model('Grade');
        $userModel = $this->model('User');
        
        $data['my_assignments'] = $assignmentModel ? $assignmentModel->getTeacherAssignments($_SESSION['user_id']) : [];
        $data['students_count'] = $userModel->countUsers('student');
        
        $this->view('teacher/dashboard', $data);
    }
    
    // لوحة الطالب
    private function studentDashboard(&$data) {
        $gradeModel = $this->model('Grade');
        $behaviorModel = $this->model('Behavior');
        $assignmentModel = $this->model('Assignment');
        
        $data['grades'] = $gradeModel ? $gradeModel->getStudentGrades($_SESSION['user_id']) : [];
        $data['behaviors'] = $behaviorModel ? $behaviorModel->getStudentBehaviors($_SESSION['user_id']) : [];
        $data['assignments'] = $assignmentModel ? $assignmentModel->getAllAssignments() : [];
        
        // حساب الأداء
        $totalScore = 0;
        $count = 0;
        if(!empty($data['grades'])) {
            foreach($data['grades'] as $g) {
                $totalScore += $g['score'];
                $count++;
            }
        }
        
        $data['average'] = $count > 0 ? round($totalScore / $count, 1) : 0;
        
        if($data['average'] >= 90) {
            $data['performance'] = ['label' => 'ممتاز', 'color' => 'success'];
        } elseif($data['average'] >= 70) {
            $data['performance'] = ['label' => 'جيد جداً', 'color' => 'info'];
        } elseif($data['average'] >= 50) {
            $data['performance'] = ['label' => 'جيد', 'color' => 'warning'];
        } else {
            $data['performance'] = ['label' => 'سيئ', 'color' => 'danger'];
        }
        
        $this->view('student/dashboard', $data);
    }
    
    // لوحة ولي الأمر
    private function parentDashboard(&$data) {
        $userModel = $this->model('User');
        $gradeModel = $this->model('Grade');
        $behaviorModel = $this->model('Behavior');
        
        $children = $userModel->getChildren($_SESSION['user_id']);
        $data['children'] = $children;
        
        $allGrades = [];
        $allBehaviors = [];
        
        if(!empty($children)) {
            foreach($children as $child) {
                if($gradeModel) {
                    $grades = $gradeModel->getStudentGrades($child['id']);
                    $allGrades = array_merge($allGrades, $grades);
                }
                if($behaviorModel) {
                    $behaviors = $behaviorModel->getStudentBehaviors($child['id']);
                    $allBehaviors = array_merge($allBehaviors, $behaviors);
                }
            }
        }
        
        $data['children_grades'] = $allGrades;
        $data['children_behaviors'] = $allBehaviors;
        
        $this->view('parent/dashboard', $data);
    }
}
?>