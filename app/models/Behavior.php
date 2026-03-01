<?php
class Behavior extends Model {
    protected $table = 'behaviors';

    public function addBehavior($studentId, $type, $note) {
        $query = "INSERT INTO behaviors (student_id, type, note) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([$studentId, $type, $note]);
        
        // إشعار تلقائي إذا كان السلوك ضعيف
        if($type == 'poor' && $result) {
            $notification = new Notification();
            $user = new User();
            $student = $user->getById($studentId);
            
            // إشعار للطالب
            $notification->create([
                'user_id' => $studentId,
                'message' => "⚠️ تنبيه سلوكي: سلوكك يحتاج تحسين"
            ]);
            
            // إشعار لولي الأمر
            if($student && $student['parent_id']) {
                $notification->create([
                    'user_id' => $student['parent_id'],
                    'message' => "⚠️ تنبيه لولي الأمر: تم تسجيل سلوك ضعيف لطالب"
                ]);
            }
        }
        
        return $result;
    }

    public function getStudentBehaviors($studentId) {
        $query = "SELECT * FROM behaviors WHERE student_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getAllBehaviors() {
        $query = "SELECT b.*, u.name as student_name, u.email as student_email 
                  FROM behaviors b 
                  JOIN users u ON b.student_id = u.id 
                  ORDER BY b.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function deleteBehavior($id) {
        $query = "DELETE FROM behaviors WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>