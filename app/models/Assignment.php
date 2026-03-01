<?php
class Assignment extends Model {
    protected $table = 'assignments';

    public function createAssignment($teacherId, $title, $description, $dueDate) {
        $query = "INSERT INTO assignments (teacher_id, title, description, due_date) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([$teacherId, $title, $description, $dueDate]);
        
        // إشعار جميع الطلاب
        if($result) {
            $notification = new Notification();
            $user = new User();
            $students = $user->getAllByRole('student');
            
            foreach($students as $student) {
                $notification->create([
                    'user_id' => $student['id'],
                    'message' => "📚 تم إضافة واجب جديد: $title"
                ]);
            }
        }
        
        return $result;
    }

    public function getTeacherAssignments($teacherId) {
        $query = "SELECT * FROM assignments WHERE teacher_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }
    
    public function getAllAssignments() {
        $query = "SELECT a.*, u.name as teacher_name 
                  FROM assignments a 
                  JOIN users u ON a.teacher_id = u.id 
                  ORDER BY a.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function deleteAssignment($id) {
        $query = "DELETE FROM assignments WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>