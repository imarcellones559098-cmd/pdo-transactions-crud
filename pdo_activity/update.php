<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'];

// 1. Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

// 2. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (validateNumber($price) && validateNumber($qty)) {
        $total = calculateTotal($price, $qty);
        $sql = "UPDATE transactions SET item=?, price=?, qty=?, total=? WHERE id=?";
        $pdo->prepare($sql)->execute([$item, $price, $qty, $total, $id]);
        redirectTo("read.php");
    }
}
?>

<h2>Edit Transaction</h2>
<form method="post">
    Item: <input type="text" name="item" value="<?= htmlspecialchars($data['item']) ?>"><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>"><br>
    Qty: <input type="number" name="qty" value="<?= $data['qty'] ?>"><br>
    <button type="submit">Update Record</button>
</form>
