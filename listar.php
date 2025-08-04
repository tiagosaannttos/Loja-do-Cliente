<?php
include('../conexao.php');

$resultado = $conexao->query("SELECT * FROM produtos");

echo "<h2>Produtos Cadastrados</h2>";
echo "<table border='1'><tr><th>Nome</th><th>Marca</th><th>Preço</th><th>Imagem</th><th>Ação</th></tr>";

while($linha = $resultado->fetch_assoc()) {
  echo "<tr>";
  echo "<td>{$linha['nome']}</td>";
  echo "<td>{$linha['marca']}</td>";
  echo "<td>R$ {$linha['preco']}</td>";
  echo "<td><img src='{$linha['imagem']}' width='100'></td>";
  echo "<td><a href='excluir.php?id={$linha['id']}'>Excluir</a></td>";
  echo "</tr>";
}

echo "</table><br><a href='cadastrar.html'>Cadastrar novo</a>";
?>
