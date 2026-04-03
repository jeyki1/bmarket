<?php
include "core.php";
if(isset($_POST['product_id']) && isset($_SESSION['user'])){
    $p_id = (int)$_POST['product_id'];
    $u_id = (int)$_SESSION['user']['id'];
    $link->query("INSERT INTO basket (user_id, product_id) VALUES ($u_id, $p_id)");
}
header("Location: ../basket.php");
?>