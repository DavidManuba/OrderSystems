<?php
require 'dbconfig.php';

$sql = "DELETE FROM customers WHERE customer_id = 1";

$pdo->exec($sql);

echo "Deleted successfully";
?>