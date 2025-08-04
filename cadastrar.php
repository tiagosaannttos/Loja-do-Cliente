<?php
include('../conexao.php');

$nome = $_POST['nome'];
$marca = $_POST['marca'];
$preco = $_POST['preco'];
$imagem = $_POST['imagem'];

$sql = "INSERT INTO produtos (nome, marca, preco, imagem) 
        VALUES ('$nome', '$marca', '$preco', '$imagem')";

if ($conexao->query($sql) === TRUE) {
  echo "Produto cadastrado com sucesso!";
} else {
  echo "Erro: " . $conexao->error;
}

echo "<br><a href='cadastrar.html'>Voltar</a>";
?>
