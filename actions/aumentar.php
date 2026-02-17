<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$id = $_GET['id'];

if (isset($_SESSION['carrinho'][$id])) {

        $_SESSION['carrinho'][$id]['quantidade']++;
    } 
header("Location: /loja-carros/pages/carrinho.php");
exit;
