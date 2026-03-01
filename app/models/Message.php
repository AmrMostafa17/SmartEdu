
---

## 31. Model - Message

```php
<?php
class Message extends Model {
    protected $table = 'messages';

    public function sendMessage($from, $to, $subject, $message) {
        $query = "INSERT INTO messages (from_user_id, to_user_id, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$from, $to, $subject, $message]);
    }

    public function getUserMessages($userId) {
        $query = "SELECT m.*, u.name as from_name 
                  FROM messages m 
                  JOIN users u ON m.from_user_id = u.id 
                  WHERE m.to_user_id = ? 
                  ORDER BY m.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) as count FROM messages WHERE to_user_id = ? AND is_read = 0";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }

    public function markAsRead($id) {
        $query = "UPDATE messages SET is_read = 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>