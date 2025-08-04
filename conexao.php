<?php
$host = "localhost";
$porta = "3306";
$usuario = "root";
$senha = "admin"; // ou vazio "" se estiver usando o XAMPP padrão
$banco = "loja";

$conexao = new mysqli($host . ":" . $porta, $usuario, $senha, $banco);

if ($conexao->connect_error) {
  die("Erro na conexão: " . $conexao->connect_error);
} else {
  echo "Conexão realizada com sucesso!";
}
?>
