<?php
require_once __DIR__ . '/../models/Assignment.php';

class AssignmentController extends Controller {

    public function index() {
        session_start();
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $model = new Assignment();
        $data['assignments'] = $model->getTeacherAssignments($_SESSION['user_id']);
        $this->view('assignments/index', $data);
    }

    public function store() {
        session_start();
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new Assignment();
            $model->createAssignment(
                $_SESSION['user_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['due_date'] ?? null
            );
            
            // إشعار تلقائي
            $notificationModel = new Notification();
            $userModel = new User();
            $students = $userModel->getAllByRole('student');
            foreach($students as $student) {
                $notificationModel->create([
                    'user_id' => $student['id'],
                    'message' => "📚 تم إضافة واجب جديد: " . $_POST['title']
                ]);
            }
            
            header("Location: " . URL . "/assignment/index");
            exit;
        }
    }
    
    public function delete($id) {
        session_start();
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $model = new Assignment();
        $model->deleteAssignment($id);
        header("Location: " . URL . "/assignment/index");
    }
}
?>