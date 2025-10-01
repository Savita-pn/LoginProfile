<?php
header('Content-Type: application/json');
require 'config.php';

$token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if(!$token) { echo json_encode(['success'=>false,'message'=>'No token']); exit; }

$userId = $redis->get("session_$token");
if(!$userId){ echo json_encode(['success'=>false,'message'=>'Session expired']); exit; }

if($_SERVER['REQUEST_METHOD']=='GET'){
    $profile = $mongo->profiles->findOne(['user_id'=>(int)$userId]);
    if(!$profile){
        $stmt = $pdo->prepare("SELECT name,email FROM users WHERE id=?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $profile = ['name'=>$user['name'],'email'=>$user['email'],'age'=>'','dob'=>'','contact'=>''];
    }
    echo json_encode(['success'=>true,'data'=>$profile]);
} elseif($_SERVER['REQUEST_METHOD']=='POST'){
    $data = ['name'=>$_POST['name']??'','age'=>$_POST['age']??'','dob'=>$_POST['dob']??'','contact'=>$_POST['contact']??''];
    $mongo->profiles->updateOne(['user_id'=>(int)$userId], ['$set'=>$data], ['upsert'=>true]);
    echo json_encode(['success'=>true,'message'=>'Profile updated']);
}
?>
