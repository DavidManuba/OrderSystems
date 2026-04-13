<?php
require 'dbconfig.php';

$sql = "INSERT INTO customers (name, email, phone)
        VALUES ('New User', 'new@email.com', '09111111111')";

$pdo->exec($sql);

echo "Inserted successfully";
?>