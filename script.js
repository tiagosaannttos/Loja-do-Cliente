function mostrarDetalhes(nome, preco) {
  document.getElementById('nomeProduto').textContent = nome;
  document.getElementById('precoProduto').textContent = preco;
  document.getElementById('detalhesProduto').style.display = 'block';
}

function buscar() {
  const termo = document.getElementById('campoBusca').value.toLowerCase();
  const produtos = document.querySelectorAll('.produto');

  produtos.forEach(produto => {
    const nome = produto.querySelector('h2').textContent.toLowerCase();

    if (nome.includes(termo)) {
      produto.style.display = 'flex';
    } else {
      produto.style.display = 'none';
    }
  });

  // Oculta os detalhes se houver busca
  document.getElementById('detalhesProduto').style.display = 'none';
}

