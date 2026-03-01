<?php
require_once dirname(__DIR__) . '/config/database.php';

class Controller {
    public $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function model($modelName) {
        $modelFile = dirname(__DIR__) . '/app/models/' . $modelName . '.php';
        if(file_exists($modelFile)) {
            require_once $modelFile;
            return new $modelName();
        }
        return null;
    }
    
    public function view($view, $data = []) {
        extract($data);
        
        $viewFile = dirname(__DIR__) . '/app/views/' . $view . '.php';
        
        // تعريف مسار الـ layout للاستخدام في الـ views
        $layoutPath = dirname(__DIR__) . '/app/views/layout/';
        
        if(file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: " . $viewFile);
        }
    }
    
    public function redirect($url) {
        header('Location: ' . URL . '/' . $url);
        exit;
    }
}
?>