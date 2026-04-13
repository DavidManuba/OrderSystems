<?php
require 'dbconfig.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
</tr>

<?php foreach($products as $row): ?>
<tr>
    <td><?= $row['product_id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['price']; ?></td>
    <td><?= $row['stock']; ?></td>
</tr>
<?php endforeach; ?>
</table>