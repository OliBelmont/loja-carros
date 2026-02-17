<?php
$conn = new mysqli("localhost", "root", "", "loja_carros");

if ($conn->connect_error) {
  die("Erro de conexão com o banco");
}
