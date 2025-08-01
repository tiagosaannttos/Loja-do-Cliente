function mostrarDetalhes(nome, preco) {
  document.getElementById('nomeProduto').textContent = nome;
  document.getElementById('precoProduto').textContent = preco;
  document.getElementById('detalhesProduto').style.display = 'block';
}
