<?php
include "core.php";
if ($_POST) {
    $contact = $_POST['contact'] ?? 'No subscription';
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $link->query("INSERT INTO `contact`
    (`name`, `phone`,`email`, `message`)
    VALUES ('$name', '$phone', '$email', '$message');");
    header("Location: ../index.php");
}
?>
