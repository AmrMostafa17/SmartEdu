<?php
class MessageController extends Controller {
    
    public function inbox() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $messageModel = $this->model('Message');
        $data['messages'] = $messageModel->getUserMessages($_SESSION['user_id']);
        $data['unread_count'] = $messageModel->getUnreadCount($_SESSION['user_id']);
        
        $this->view('messages/inbox', $data);
    }
    
    public function send() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $messageModel = $this->model('Message');
            $messageModel->sendMessage(
                $_SESSION['user_id'],
                $_POST['to_user_id'],
                $_POST['subject'],
                $_POST['message']
            );
            
            // إشعار للمستلم
            $notificationModel = $this->model('Notification');
            $notificationModel->create([
                'user_id' => $_POST['to_user_id'],
                'message' => "📬 لديك رسالة جديدة من " . $_SESSION['name']
            ]);
            
            header('Location: ' . URL . '/message/inbox');
            exit;
        } else {
            $userModel = $this->model('User');
            $data['users'] = $userModel->getAll();
            $this->view('messages/send', $data);
        }
    }
    
    public function read($id) {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URL . '/auth/login');
            exit;
        }
        
        $messageModel = $this->model('Message');
        $messageModel->markAsRead($id);
        
        $db = new Database();
        $conn = $db->getConnection();
        
        $query = "SELECT m.*, u.name as from_name FROM messages m 
                  JOIN users u ON m.from_user_id = u.id WHERE m.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$id]);
        $data['message'] = $stmt->fetch();
        
        $this->view('messages/read', $data);
    }
}
?>