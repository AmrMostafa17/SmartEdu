<?php
class TeacherController extends Controller {
    
    public function assignments() {
        $assignmentModel = $this->model('Assignment');
        $data['assignments'] = $assignmentModel->getTeacherAssignments($_SESSION['user_id']);
        $this->view('teacher/assignments', $data);
    }
    
    public function createAssignment() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $assignmentModel = $this->model('Assignment');
            $assignmentModel->createAssignment(
                $_SESSION['user_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['due_date']
            );
            header('Location: ' . URL . '/dashboard');
        }
    }
    
    public function addGrade() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $gradeModel = $this->model('Grade');
            $gradeModel->addGrade($_POST['student_id'], $_POST['subject'], $_POST['score']);
            header('Location: ' . URL . '/teacher/grades');
        } else {
            $userModel = $this->model('User');
            $data['students'] = $userModel->getAllByRole('student');
            $this->view('teacher/addGrade', $data);
        }
    }
    
    public function grades() {
        $gradeModel = $this->model('Grade');
        $data['grades'] = $gradeModel->getAllGrades();
        $this->view('teacher/grades', $data);
    }
    
    public function addBehavior() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $behaviorModel = $this->model('Behavior');
            $behaviorModel->addBehavior($_POST['student_id'], $_POST['type'], $_POST['note']);
            header('Location: ' . URL . '/teacher/behaviors');
        } else {
            $userModel = $this->model('User');
            $data['students'] = $userModel->getAllByRole('student');
            $this->view('teacher/addBehavior', $data);
        }
    }
    
    public function behaviors() {
        $behaviorModel = $this->model('Behavior');
        $data['behaviors'] = $behaviorModel->getAllBehaviors();
        $this->view('teacher/behaviors', $data);
    }
}
?>