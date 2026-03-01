<?php
session_start();

// Constants
define('ROOT_PATH', dirname(__DIR__));
define('URL', 'http://localhost/SmartEdu/public');
define('SITE_URL', 'http://localhost/SmartEdu/public');

// Autoload
function autoload($className) {
    $corePath = ROOT_PATH . '/core/' . $className . '.php';
    if(file_exists($corePath)) { require_once $corePath; return; }
    
    $configPath = ROOT_PATH . '/config/' . $className . '.php';
    if(file_exists($configPath)) { require_once $configPath; return; }
    
    $controllerPath = ROOT_PATH . '/app/controllers/' . $className . '.php';
    if(file_exists($controllerPath)) { require_once $controllerPath; return; }
    
    $modelPath = ROOT_PATH . '/app/models/' . $className . '.php';
    if(file_exists($modelPath)) { require_once $modelPath; return; }
}

spl_autoload_register('autoload');

// Run App
$app = new App();
?>