<?php
require 'db.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

if(empty($username) || empty($email) || empty($password)){
    echo "All fields required";
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
$stmt->execute([$username,$email,$hash]);

header("Location: login.php");
exit();
?>