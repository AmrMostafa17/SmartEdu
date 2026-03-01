<?php
class ParentController extends Controller {
    
    public function children() {
        if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $userModel = $this->model('User');
        $data['children'] = $userModel->getChildren($_SESSION['user_id']);
        $this->view('parent/children', $data);
    }
    
    public function viewChild($id) {
        if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        // التحقق أن هذا الطالب ابن لهذا ولي الأمر
        $userModel = $this->model('User');
        $children = $userModel->getChildren($_SESSION['user_id']);
        $is_child = false;
        foreach($children as $child) {
            if($child['id'] == $id) {
                $is_child = true;
                break;
            }
        }
        
        if(!$is_child) {
            header('Location: ' . URL . '/parent/children');
            exit;
        }
        
        $gradeModel = $this->model('Grade');
        $behaviorModel = $this->model('Behavior');
        
        $data['child'] = $userModel->getById($id);
        $data['grades'] = $gradeModel->getStudentGrades($id);
        $data['behaviors'] = $behaviorModel->getStudentBehaviors($id);
        
        $this->view('parent/viewChild', $data);
    }
    
    public function grades() {
        if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $userModel = $this->model('User');
        $gradeModel = $this->model('Grade');
        
        $children = $userModel->getChildren($_SESSION['user_id']);
        $allGrades = [];
        
        foreach($children as $child) {
            $grades = $gradeModel->getStudentGrades($child['id']);
            foreach($grades as $g) {
                $g['child_name'] = $child['name'];
                $allGrades[] = $g;
            }
        }
        
        $data['grades'] = $allGrades;
        $this->view('parent/grades', $data);
    }
}
?>