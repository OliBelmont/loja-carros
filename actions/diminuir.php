<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

$id = $_GET['id'];

if (isset($_SESSION['carrinho'][$id])) {

    if ($_SESSION['carrinho'][$id]['quantidade'] > 1) {

        $_SESSION['carrinho'][$id]['quantidade']--;

    } else {

        unset($_SESSION['carrinho'][$id]);

    }
header("Location: /loja-carros/pages/carrinho.php");
exit;

}

