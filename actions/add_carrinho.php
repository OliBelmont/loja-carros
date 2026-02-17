<?php
session_start();
include '../config/conexao.php';

$id = $_GET['id'];

// Busca produto no banco
$sql = "SELECT * FROM produtos WHERE id = $id";
$result = $conn->query($sql);
$produto = $result->fetch_assoc();

// Cria carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Se já existe o produto no carrinho → aumenta quantidade
if (isset($_SESSION['carrinho'][$id])) {

    $_SESSION['carrinho'][$id]['quantidade']++;

} else {

    // Se não existe → cria com quantidade 1
    $_SESSION['carrinho'][$id] = [
        'nome' => $produto['nome'],
        'preco' => $produto['preco'],
        'quantidade' => 1
    ];
}

// Redireciona para o carrinho
header("Location: /loja-carros/pages/carrinho.php");
exit;

