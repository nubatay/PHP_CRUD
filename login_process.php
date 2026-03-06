<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
$stmt->execute([$username]);

$user = $stmt->fetch();

if($user && password_verify($password,$user['password'])){

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    if(isset($_POST['remember'])){
        setcookie("username",$user['username'],time()+3600);
    }

    header("Location: add_transaction.php");

}else{
    echo "Invalid login";
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
?>