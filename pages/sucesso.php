<?php
session_start();
include '../config/conexao.php';
include '../includes/header.php';
$pedido_id = $_GET['pedido'];

$sql = "SELECT * FROM itens_pedido WHERE pedido_id = $pedido_id";
$result = $conn->query($sql);
?>

<h3>Pedido realizado com sucesso 🎉</h3>

<p>Resumo do seu pedido:</p>

<ul class="list-group">

<?php while ($item = $result->fetch_assoc()) { ?>

  <li class="list-group-item">
    <?php echo $item['nome']; ?> 
    (<?php echo $item['quantidade']; ?>x) - 
    R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?>
  </li>

<?php } ?>

</ul>


