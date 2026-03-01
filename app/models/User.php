<?php
class User extends Model {
    protected $table = 'users';

    public function createUser($data) {
        // التأكد من وجود parent_id
        if(!isset($data['parent_id'])) {
            $data['parent_id'] = null;
        }
        
        $query = "INSERT INTO users (name, email, password, role, parent_id) VALUES (:name, :email, :password, :role, :parent_id)";
        $stmt = $this->db->prepare($query);
        
        $data['name'] = htmlspecialchars(strip_tags($data['name']));
        $data['email'] = htmlspecialchars(strip_tags($data['email']));
        
        return $stmt->execute($data);
    }

    public function login($email, $password) {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function countUsers($role) {
        $query = "SELECT COUNT(*) as count FROM users WHERE role = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$role]);
        return $stmt->fetch()['count'];
    }

    public function getAllByRole($role) {
        $query = "SELECT * FROM users WHERE role = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    
    public function getRecentUsers($role, $limit = 5) {
        $query = "SELECT * FROM users WHERE role = ? ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$role, $limit]);
        return $stmt->fetchAll();
    }
    
    public function getChildren($parentId) {
        $query = "SELECT * FROM users WHERE parent_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$parentId]);
        return $stmt->fetchAll();
    }
    
    public function getAll() {
        $query = "SELECT * FROM users ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateUser($id, $data) {
        $fields = [];
        foreach(array_keys($data) as $key) {
            $fields[] = "$key = :$key";
        }
        $query = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        
        foreach($data as $key => $val) {
            if(is_string($val)) {
                $data[$key] = htmlspecialchars(strip_tags($val));
            }
        }
        
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        // حذف البيانات المرتبطة
        $this->db->prepare("DELETE FROM grades WHERE student_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM behaviors WHERE student_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM notifications WHERE user_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM messages WHERE from_user_id = ? OR to_user_id = ?")->execute([$id, $id]);
        
        // حذف المستخدم
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    // الحصول على الطلاب مع نسبة الأداء
    public function getAllStudentsWithPerformance() {
        $query = "SELECT u.*, 
                  (SELECT AVG(score) FROM grades WHERE student_id = u.id) as avg_score,
                  (SELECT COUNT(*) FROM grades WHERE student_id = u.id) as grades_count
                  FROM users u 
                  WHERE u.role = 'student' 
                  ORDER BY u.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $students = $stmt->fetchAll();
        
        // حساب النسبة والتقييم
        foreach($students as &$student) {
            $score = $student['avg_score'];
            
            if($score === null || $score == 0) {
                $student['performance_percent'] = 0;
                $student['performance_label'] = 'لا توجد درجات';
                $student['performance_color'] = 'secondary';
            } elseif($score >= 90) {
                $student['performance_percent'] = round($score, 1);
                $student['performance_label'] = 'ممتاز';
                $student['performance_color'] = 'success';
            } elseif($score >= 70) {
                $student['performance_percent'] = round($score, 1);
                $student['performance_label'] = 'جيد جداً';
                $student['performance_color'] = 'info';
            } elseif($score >= 50) {
                $student['performance_percent'] = round($score, 1);
                $student['performance_label'] = 'جيد';
                $student['performance_color'] = 'warning';
            } else {
                $student['performance_percent'] = round($score, 1);
                $student['performance_label'] = 'سيئ';
                $student['performance_color'] = 'danger';
            }
        }
        
        return $students;
    }
}
?>