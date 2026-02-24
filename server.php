<?php

session_start();


$host = 'localhost';
$db   = 'transport_system';  
$user = 'root';              
$pass = '';                   
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
   
} catch (PDOException $e) {
    exit('❌ Database Connection failed: ' . $e->getMessage());
}


function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}


function is_expiring_within($date, $days = 15) {
    if (!$date) return false;
    $now = new DateTime();
    $target = new DateTime($date);
    $diff = $now->diff($target);
    $daysLeft = (int)$diff->format('%r%a'); 
    return ($daysLeft >= 0 && $daysLeft <= $days);
}
?>
