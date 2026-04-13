<?php
require 'dbconfig.php';

$sql = "SELECT orders.order_id, customers.name, payments.payment_status
        FROM orders
        JOIN customers ON orders.customer_id = customers.customer_id
        JOIN payments ON orders.order_id = payments.order_id
        WHERE payment_status = 'Paid'";

$stmt = $pdo->query($sql);
$data = $stmt->fetchAll();

echo "<pre>";
print_r($data);
echo "</pre>";
?>