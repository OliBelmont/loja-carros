<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include '../config/conexao.php';

$total = $_POST['total'];

$sql = "INSERT INTO pedidos (total) VALUES ($total)";
$conn->query($sql);   // EXECUTA PRIMEIRO

$pedido_id = $conn->insert_id;  // PEGA O ID DEPOIS

foreach ($_SESSION['carrinho'] as $item) {

    $nome = $item['nome'];
    $preco = $item['preco'];
    $quantidade = $item['quantidade'];

    $sql_item = "INSERT INTO itens_pedido 
    (pedido_id, nome, preco, quantidade) 
    VALUES ($pedido_id, '$nome', $preco, $quantidade)";

        $conn->query($sql_item);
    }

    unset($_SESSION['carrinho']);

header("Location: /loja-carros/pages/carrinho.php?sucesso=1&pedido=$pedido_id");
exit;



