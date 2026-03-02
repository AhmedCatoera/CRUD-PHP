<?php
require 'db.php';
require 'functions.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction List</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Transaction List</h2>
        <p><a href="index.php">+ Add New Transaction</a></p>

        <table>
        <tr>
            <th>ID</th>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['item']) ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['qty'] ?></td>
            <td><?= $row['total'] ?></td>
            <td>
                <a href="update.php?id=<?= $row['id'] ?>" class="action-btn">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn delete">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </table>
    </div>
</body>
</html>