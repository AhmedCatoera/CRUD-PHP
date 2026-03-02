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

        <form method="post" action="create.php">
            <label>Item: <input type="text" name="item" required></label><br>
            <label>Price: <input type="number" name="price" required min="0" step="any"></label><br>
            <label>Quantity: <input type="number" name="qty" required min="0" step="any"></label><br>
            <button type="submit">Save</button>
        </form>

        <p><a href="read.php">View Transactions</a></p>
    </div>
</body>
</html>