<?php
require 'dbconfig.php';

$stmt = $pdo->query("SELECT * FROM customers LIMIT 1");
$data = $stmt->fetch();

echo "<pre>";
print_r($data);
echo "</pre>";
?>