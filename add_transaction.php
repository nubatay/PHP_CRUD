<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){

$food = $_POST['food'];
$price = $_POST['price'];
$qty = $_POST['qty'];

if(empty($food) || $price < 0 || $qty < 0){
    echo "Invalid input";
    exit();
}

$total = $price * $qty;

$stmt = $pdo->prepare("INSERT INTO transactions(user_id,food_name,price,quantity,total) VALUES(?,?,?,?,?)");
$stmt->execute([$_SESSION['user_id'],$food,$price,$qty,$total]);

header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="brand-header">
        <h1>Add Transaction</h1>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-custom p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Food Name</label>
                            <input type="text" name="food" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="price" class="form-control" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="qty" class="form-control" required>
                        </div>
                        <button name="submit" class="btn btn-brand w-100">Add to List</button>
                        <a href="index.php" class="btn btn-light w-100 mt-2">Back to Dashboard</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
