<h2>Add New Transaction</h2>
<form method="post" action="create.php">
    Item: <input type="text" name="item" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Quantity: <input type="number" name="qty" required><br><br>
    <button type="submit">Save Transaction</button>
</form>
<br>
<a href="read.php">View All Records</a>
