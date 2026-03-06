<?php
session_start();
require 'db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch transactions
$stmt = $pdo->query("SELECT * FROM transactions WHERE user_id = {$_SESSION['user_id']} ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Food System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="brand-header">
        <h1 class="display-5">Hello, <?= htmlspecialchars($_SESSION['username']) ?>! 👋</h1>
        <p>Welcome back to your Food Management Dashboard.</p>
    </div>

    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h4 class="text-muted">Transaction History</h4>
            </div>
            <div class="col-md-6 text-end">
                <a href="add_transaction.php" class="btn btn-brand shadow-sm">+ Add Transaction</a>
                <a href="logout.php" class="btn btn-outline-danger shadow-sm ms-2">Logout</a>
            </div>
        </div>

        <div class="card card-custom border-0 shadow-sm overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Food Item</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total Amount</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $stmt->fetch()): ?>
                    <tr>
                        <td class="ps-4"><?= $row['id'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['food_name']) ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td class="text-success fw-bold">₱<?= number_format($row['total'], 2) ?></td>
                        <td class="text-center">
                            <a href="edit_transaction.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning rounded-pill px-3">Edit</a>
                            <a href="delete_transaction.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Delete this record?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>