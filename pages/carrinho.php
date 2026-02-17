<?php
session_start();
include '../config/conexao.php';
if (isset($_GET['reset'])) {
    unset($_SESSION['carrinho']);
}

include '../includes/header.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$valor = 0;

foreach ($_SESSION['carrinho'] as $item) {

    if (!isset($item['quantidade'])) {
        $item['quantidade'] = 1; // segurança extra
    }

    $valor = $valor + ($item['preco'] * $item['quantidade']);
}
?>


<h3>Carrinho</h3>

<?php if (empty($_SESSION['carrinho'])) { ?>

  <p>Carrinho vazio</p>

<?php } else { ?>

<ul class="list-group">

<?php foreach ($_SESSION['carrinho'] as $id => $item) { ?>
  <li class="list-group-item d-flex justify-content-between align-items-center">

    <div>
      <strong><?php echo $item['nome']; ?></strong><br>
      <small class="text-muted">
        <?php echo $item['quantidade']; ?> × 
        R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?>
      </small>
    </div>

    <div class="d-flex gap-2 align-items-center">
      <a href="/loja-carros/actions/diminuir.php?id=<?php echo $id; ?>" class="btn btn-warning btn-sm">−</a>
      <a href="/loja-carros/actions/aumentar.php?id=<?php echo $id; ?>" class="btn btn-primary btn-sm">+</a>
      <a href="/loja-carros/actions/remover.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm">✕</a>
    </div>

  </li> <!-- ✅ FECHOU -->
<?php } ?>



</ul>
<div class="container mt-4">

  <div class="card shadow-sm">
    <div class="card-body">

      <h5 class="mb-3">🚚 Calcular frete</h5>

      <div class="row g-2 align-items-end">
        <div class="col-md-9">
          <label for="cepFrete" class="form-label">CEP de entrega</label>
          <input
            type="text"
            id="cepFrete"
            class="form-control"
            placeholder="Digite o CEP"
            maxlength="9">
        </div>

        <div class="col-md-3">
          <button
            type="button"
            id="btnCalcularFrete"
            class="btn btn-secondary w-100">
            Calcular frete
          </button>
        </div>
      </div>

      <div id="resultadoFrete" class="mt-3"></div>

      <hr class="my-4">

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

        <div class="fw-bold fs-5">
          Total: R$ <?php echo number_format($valor, 2, ',', '.'); ?>
        </div>

        <div class="d-flex gap-2">
          <a href="/loja-carros/pages/index.php" class="btn btn-outline-blue">
            ← Continuar comprando
          </a>

          <form action="/loja-carros/actions/finalizar.php" method="POST">
            <input type="hidden" name="total" value="<?php echo $valor; ?>">
            <button type="submit" class="btn btn-success">
              Finalizar pedido
            </button>
          </form>
        </div>

      </div>

    </div>
  </div>

</div>





<?php } ?>

<?php if (isset($_GET['sucesso'])) { ?>

<?php
$pedido_id = $_GET['pedido'];

/* ============================
   SE FORM FOI ENVIADO → MONTA WHATS
============================= */

if(!empty($_GET['entrega'])){

$entrega = $_GET['entrega'];

$rua = $_GET['rua'] ?? '';
$numero = $_GET['numero'] ?? '';
$bairro = $_GET['bairro'] ?? '';
$cidade = $_GET['cidade'] ?? '';
$cep = preg_replace('/\D/', '', $_GET['cep'] ?? '');
$complemento = $_GET['complemento'] ?? '';


$mensagem = "Olá! Gostaria de fazer um pedido 😊\n\n";
$mensagem .= "📦 Produtos:\n";

$total_pedido = 0;

$sql = "SELECT * FROM itens_pedido WHERE pedido_id = $pedido_id";
$result_msg = $conn->query($sql);

while ($item = $result_msg->fetch_assoc()) {

    $subtotal = $item['preco'] * $item['quantidade'];
    $total_pedido += $subtotal;

    $mensagem .= "- ".$item['nome']." (".$item['quantidade']."x) - R$ "
               . number_format($subtotal,2,",",".") . "\n";
}

$mensagem .= "\n💰 Total: R$ ".number_format($total_pedido,2,",",".");

if($entrega == "Retirada"){

    $mensagem .= "\n\n📍 Retirada no local";

}else{

    // VALIDAÇÕES SÓ SE FOR ENTREGA

    if(strlen($cep) != 8){
        die("CEP inválido");
    }

    if($numero <= 0){
        die("Número inválido");
    }

    $mensagem .= "\n\n📍 Endereço:";
    $mensagem .= "\nRua: $rua";
    $mensagem .= "\nNúmero: $numero";
    $mensagem .= "\nBairro: $bairro";
    $mensagem .= "\nCidade: $cidade";
    $mensagem .= "\nCEP: $cep";

    if($complemento){
        $mensagem .= "\nComplemento: $complemento";
    }
}

$link_whatsapp = "https://wa.me/5551996286850?text=" . urlencode($mensagem);

header("Location: $link_whatsapp");
exit;

}


/* ============================
   MOSTRAR MODAL
============================= */

$sql = "SELECT * FROM itens_pedido WHERE pedido_id = $pedido_id";
$result = $conn->query($sql);
?>

<div class="modal fade" id="pedidoSucesso" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h4 class="text-center mb-3">🎉 Pedido_realizado!</h4>

      <ul class="list-group mb-3">
        <?php while ($item = $result->fetch_assoc()) { ?>
          <li class="list-group-item">
            <?php echo $item['nome']; ?>
            (<?php echo $item['quantidade']; ?>x) -
            R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?>
          </li>
        <?php } ?>
      </ul>

<form method="GET" required> 
<input type="hidden" name="sucesso" value="1">
<input type="hidden" name="pedido" value="<?php echo $pedido_id; ?>">

<div class="mb-2">
  <label>Forma de entrega:</label><br>

  <input type="radio" name="entrega" value="Entrega" onclick="mostrarEndereco(true)" required>
  Entrega

  <input type="radio" name="entrega" value="Retirada" onclick="mostrarEndereco(false)">
  Retirada no local
</div>

<div id="enderecoCampos" style="display:none;">

<input class="form-control mb-2" name="rua" id="rua" placeholder="Rua">

<input class="form-control mb-2" type="number" name="numero" min="1" placeholder="Número">

<input class="form-control mb-2" name="bairro" id="bairro" placeholder="Bairro">

<input class="form-control mb-2" name="cidade" id="cidade" placeholder="Cidade">

<input class="form-control mb-2" name="cep" id="cep" maxlength="8"
 placeholder="CEP (somente números)">

<input class="form-control mb-2" name="complemento" maxlength="50"
 placeholder="Complemento (opcional)">

</div>

<button class="btn btn-success w-100 mb-2">
   Enviar pedido para WhatsApp
</button>

<button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
   Fechar
</button>

</form>

    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    new bootstrap.Modal(document.getElementById('pedidoSucesso')).show();
});
</script>

<?php } ?>

<script>
const cepInput = document.getElementById("cep");

if (cepInput) {
  cepInput.addEventListener("blur", function () {
    let cep = this.value.replace(/\D/g, '');

    fetch("https://viacep.com.br/ws/" + cep + "/json/")
      .then(response => response.json())
      .then(dados => {
        if (!dados.erro) {
          document.getElementById("rua").value = dados.logradouro;
          document.getElementById("bairro").value = dados.bairro;
          document.getElementById("cidade").value = dados.localidade;
        } else {
          alert("CEP não encontrado");
        }
      });
  });
}
</script>

<script>
function mostrarEndereco(mostrar){

    let div = document.getElementById("enderecoCampos");

    if(mostrar){
        div.style.display = "block";
    }else{
        div.style.display = "none";

        // limpa campos se for retirada
        div.querySelectorAll("input").forEach(i => i.value = "");
    }
}
</script>
<script src="/loja-carros/assets/js/frete.js"></script>

<?php include '../includes/footer.php'; ?>


