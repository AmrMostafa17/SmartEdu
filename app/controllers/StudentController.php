<?php
class StudentController extends Controller {
    
    public function assignments() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $assignmentModel = $this->model('Assignment');
        $data['assignments'] = $assignmentModel->getAllAssignments();
        $this->view('student/assignments', $data);
    }
    
    public function grades() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $gradeModel = $this->model('Grade');
        $data['grades'] = $gradeModel->getStudentGrades($_SESSION['user_id']);
        $this->view('student/grades', $data);
    }
    
    public function behaviors() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $behaviorModel = $this->model('Behavior');
        $data['behaviors'] = $behaviorModel->getStudentBehaviors($_SESSION['user_id']);
        $this->view('student/behaviors', $data);
    }
}
?>