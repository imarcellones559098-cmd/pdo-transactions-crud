<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (validateNumber($price) && validateNumber($qty)) {
        $total = calculateTotal($price, $qty);

        $stmt = $pdo->prepare("INSERT INTO transactions (item, price, qty, total) VALUES (?, ?, ?, ?)");
        $stmt->execute([$item, $price, $qty, $total]);
        
        redirectTo("read.php");
    } else {
        die("Error: Price and Quantity must be positive numbers.");
    }
}
?>
