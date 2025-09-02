<?php
require 'db.php';
session_start();

$username=$_POST['username']??'';
$password=$_POST['password']??'';
$rememberMe = $_POST['remember_me'] ?? '0';

if($username && $password){
    $stmt=$pdo->prepare("SELECT id_utilizator, username, parola, rol FROM utilizatori WHERE username=?");
    $stmt->execute([$username]);
    $user=$stmt->fetch();

        if($user && password_verify($password, $user['parola'])){
        $_SESSION['id_utilizator']=$user['id_utilizator'];
        $_SESSION['username']=$user['username'];
        $_SESSION['rol']=$user['rol'];

            if ($rememberMe === '1') {
            // Generate tokens
            $token_key = hash('sha256', time()); 
            $token_value = hash('sha256', 'Logged_in'); 
            
            // Update user's tokens in database
            $query = "UPDATE utilizatori SET token_key = ?, token_value = ? WHERE id_utilizator = ? LIMIT 1";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$token_key, $token_value, $user['id_utilizator']]);
            
            // Set cookie for 3 days
            $cookie_value = $token_key . ':' . $token_value;
            setcookie('SES', $cookie_value, time() + (3 * 24 * 60 * 60), '/');
        }

        echo json_encode(['status'=>'success','username'=>$user['username']]);
        }else{
        echo json_encode(['status'=>'fail','message'=>'Invalid credentials']);
    }
}
