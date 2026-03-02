<?php
require 'db.php';
require 'functions.php';
 
$id = $_GET['id'];
 
 
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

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

        $sql = "UPDATE transactions
                SET item=:item, price=:price, qty=:qty, total=:total
                WHERE id=:id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total,
            ':id' => $id
        ]);

        redirect_to('read.php');
    }
}
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Edit Transaction</h2>

        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <label>Item: <input type="text" name="item" value="<?= htmlspecialchars($item ?? $data['item']) ?>"></label><br>      
            <label>Price: <input type="number" name="price" min="0" step="any" value="<?= htmlspecialchars($price ?? $data['price']) ?>"></label><br> 
            <label>Qty: <input type="number" name="qty" min="0" step="any" value="<?= htmlspecialchars($qty ?? $data['qty']) ?>"></label><br>       
            <button type="submit">Update</button>
        </form>

        <p><a href="read.php">Back to list</a></p>
    </div>
</body>
</html>
