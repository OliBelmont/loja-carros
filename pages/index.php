<?php
include '../includes/header.php';
include '../config/conexao.php';

$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);
?>

<!-- BANNER -->
<div class="hero mb-5">
  <div class="hero-content text-center">
    <h1>Wizard Store</h1>
    <p>Odorizantes automotivos</p>
  </div>
</div>

<h3 class="mb-4 fw-bold">Cheirinhos automotivos</h3>

<div class="row">
    <div class="row g-4">

<?php while ($p = $result->fetch_assoc()) { ?>
  <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card h-100 shadow-sm">

      <div class="p-3 text-center">
    <img 
src="/loja-carros/assets/img/<?php echo $p['imagem']; ?>"
  class="img-fluid"
  style="max-height:180px; object-fit:contain;"
  alt="<?php echo $p['nome']; ?>">

      </div>

      <div class="card-body text-center d-flex flex-column">
        <h6 class="card-title fw-bold mb-2">
          <?php echo $p['nome']; ?>
        </h6>

        <p class="preco">
  R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?>
</p>

 <a href="/loja-carros/actions/add_carrinho.php?id=<?php echo $p['id']; ?>"
   class="btn btn-dark w-100 rounded-pill">
   Adicionar ao carrinho
</a>
      </div>

    </div>
  </div>
<?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
