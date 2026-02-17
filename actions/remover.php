<?php
session_start();

$id = $_GET['id'] ?? null;

if ($id !== null && isset($_SESSION['carrinho'][$id])) {
    unset($_SESSION['carrinho'][$id]);
}

header("Location: /loja-carros/pages/carrinho.php");
exit;
