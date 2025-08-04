<?php
include('../conexao.php');

$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE id = $id";

if ($conexao->query($sql) === TRUE) {
  echo "Produto excluído!";
} else {
  echo "Erro ao excluir: " . $conexao->error;
}

echo "<br><a href='listar.php'>Voltar</a>";
?>
