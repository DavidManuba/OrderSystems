<?php
require 'dbconfig.php';

$sql = "UPDATE customers SET name = 'Updated Name' WHERE customer_id = 2";

$pdo->exec($sql);

echo "Updated successfully";
?>