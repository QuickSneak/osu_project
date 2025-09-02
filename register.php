<?php
require 'db.php';

$username=$_POST['username']??'';
$password=$_POST['password']??'';
$email=$_POST['email']??'';

if($username && $password && $email){
    $stmt=$pdo->prepare('select * from utilizatori where username=?');
    $stmt->execute([$username]);
    $user=$stmt->fetch();

    if ($user){
        echo "exists";
    }else{
        $hashed_password=password_hash($password,PASSWORD_DEFAULT);
        $stmt=$pdo->prepare('insert into utilizatori (username, parola, email) values (?,?,?)');
        $stmt->execute([$username, $hashed_password, $email]);

        echo "registered";
    }
}else{
    echo"invalid_input";
}
?>