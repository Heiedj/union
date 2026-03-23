<?php

$id = $_GET['id'];

include('db.php');

$mysql->query("DELETE FROM product WHERE id_product = '$id'"); 
$mysql->query("DELETE FROM product_color WHERE id_product = '$id'"); 
$mysql->query("DELETE FROM product_memory WHERE id_product = '$id'"); 
$mysql->query("DELETE FROM product_images WHERE product_id = '$id'"); 

$mysql->close();

header('Location: /pages/all-product.php');


?>