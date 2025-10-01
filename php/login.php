<?php
header('Content-Type: application/json');
require 'config.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if(!$email || !$password){
    echo json_encode(['success'=>false,'message'=>'All fields required']);
    exit;
}

$stmt = $pdo->prepare("SELECT id,password FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password,$user['password'])){
    $token = bin2hex(random_bytes(32));
    $redis->setex("session_$token", 7200, $user['id']); // 2hr TTL
    echo json_encode(['success'=>true,'message'=>'Login successful','token'=>$token]);
} else {
    echo json_encode(['success'=>false,'message'=>'Invalid credentials']);
}
?>
