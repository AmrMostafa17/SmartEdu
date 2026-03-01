<?php
require_once __DIR__.'/../../config/database.php';

class Notification {

    private $db;

    public function __construct(){
        $this->db=Database::connect();
    }

    public function create($user_id,$message){
        $stmt=$this->db->prepare("INSERT INTO notifications(user_id,message) VALUES(?,?)");
        return $stmt->execute([$user_id,$message]);
    }

    public function getUserNotifications($id){
        $stmt=$this->db->prepare("SELECT * FROM notifications WHERE user_id=?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}