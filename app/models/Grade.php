<?php
class Grade extends Model {
    protected $table = 'grades';

    public function addGrade($studentId, $subject, $score) {
        $query = "INSERT INTO grades (student_id, subject, score) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([$studentId, $subject, $score]);
        
        // إشعار تلقائي إذا كانت الدرجة أقل من 50%
        if($score < 50 && $result) {
            $notification = new Notification();
            $user = new User();
            $student = $user->getById($studentId);
            
            // إشعار للطالب
            $notification->create([
                'user_id' => $studentId,
                'message' => "⚠️ تنبيه: درجتك في $subject أقل من 50%"
            ]);
            
            // إشعار لولي الأمر
            if($student && $student['parent_id']) {
                $notification->create([
                    'user_id' => $student['parent_id'],
                    'message' => "⚠️ تنبيه لولي الأمر: الطالب حصل على درجة منخفضة في $subject"
                ]);
            }
        }
        
        return $result;
    }

    public function getStudentGrades($studentId) {
        $query = "SELECT * FROM grades WHERE student_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getAllGrades() {
        $query = "SELECT g.*, u.name as student_name, u.email as student_email 
                  FROM grades g 
                  JOIN users u ON g.student_id = u.id 
                  ORDER BY g.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function updateGrade($id, $score) {
        $query = "UPDATE grades SET score = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$score, $id]);
    }
    
    public function deleteGrade($id) {
        $query = "DELETE FROM grades WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>