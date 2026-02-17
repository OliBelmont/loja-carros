<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['erro' => 'Método inválido']);
    exit;
}

//remove pontos e traços do CEP, pra mandar somente numeros no cep
$cep = $_POST['cep'] ?? '';
$cep = preg_replace('/\D/', '', $cep);

if(strlen($cep)!== 8){
    echo json_encode(['erro' => 'CEP inválido']);
    exit;
}


//JSON ENCODE TRANSFORMA UM ARRAY DO PHP EM JSON


$opcoes_frete = [
    [
        'id' => 'pac',
        'nome' => 'PAC',
        'valor' => 23.00,
        'prazo' => 6
    ],
    [
        'id' => 'sedex',
        'nome' => 'Sedex',
        'valor' => 42.00,
        'prazo' => 2
    ]
];


$frete_escolhido = $opcoes_frete[0];

$_SESSION['opcoes_frete'] = $opcoes_frete;
$_SESSION['frete_escolhido'] = $frete_escolhido;
$_SESSION['cep_destino'] = $cep;

$total_produtos = 0;

foreach ($_SESSION['carrinho'] as $item) {
    $total_produtos += $item['preco'] * $item['quantidade'];
}

$total_geral = $total_produtos + $frete_escolhido['valor'];

echo json_encode([
    'sucesso' => true,
    'opcoes' => $opcoes_frete,
    'selecionado' => $frete_escolhido['id'],
    'total' => number_format($total_geral, 2, ',', '.')
]);
exit;
