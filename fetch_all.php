<?php
require 'dbconfig.php';

$stmt = $pdo->query("SELECT * FROM customers");
$data = $stmt->fetchAll();

echo "<pre>";
print_r($data);
echo "</pre>";
?>