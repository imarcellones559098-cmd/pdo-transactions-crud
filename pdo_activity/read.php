<?php 
require 'db.php'; 
// Fetching all data from the transactions table
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Transaction List</h2>
<a href="index.php">Add New Transaction</a>

<table border="1" cellpadding="8">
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
        <td><?= number_format($row['price'], 2) ?></td>
        <td><?= $row['qty'] ?></td>
        <td><?= number_format($row['total'], 2) ?></td>
        <td>
            <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
