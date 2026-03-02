<?php
require 'db.php';
require 'functions.php';
 
 
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = trim($_POST['item'] ?? '');
    $price = $_POST['price'] ?? '';
    $qty   = $_POST['qty'] ?? '';

   
    if ($item === '') {
        $errors[] = 'Item name is required.';
    }
    if (! validate_number($price)) {
        $errors[] = 'Price must be a non‑negative number.';
    }
    if (! validate_number($qty)) {
        $errors[] = 'Quantity must be a non‑negative number.';
    }

    if (empty($errors)) {
        
        $total = compute_total($price, $qty);

        $sql = "INSERT INTO transactions (item, price, qty, total)
                VALUES (:item, :price, :qty, :total)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item'  => $item,
            ':price' => $price,
            ':qty'   => $qty,
            ':total' => $total
        ]);

        redirect_to('read.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Add Transaction</h2>

        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="create.php">
            <label>Item: <input type="text" name="item" required value="<?= htmlspecialchars($item ?? '') ?>"></label><br>
            <label>Price: <input type="number" name="price" required min="0" step="any" value="<?= htmlspecialchars($price ?? '') ?>"></label><br>
            <label>Quantity: <input type="number" name="qty" required min="0" step="any" value="<?= htmlspecialchars($qty ?? '') ?>"></label><br>
            <button type="submit">Save</button>
        </form>

        <p><a href="read.php">View Transactions</a></p>
    </div>
</body>
</html>
