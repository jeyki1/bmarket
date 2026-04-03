<?php
session_start();
$link = new mysqli('localhost', 'root', '', 'bmarket');
$link->set_charset("utf8mb4");

ini_set('display_errors', 1);
error_reporting(E_ALL);
?>