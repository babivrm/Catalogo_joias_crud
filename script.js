// script.js
document.addEventListener('DOMContentLoaded', function() {
  // validação simples no front-end
  var form = document.getElementById('formProduto');
  if (form) {
    form.addEventListener('submit', function(e) {
      var nome = form.nome.value.trim();
      var preco = parseFloat(form.preco.value);
      if (!nome) {
        e.preventDefault();
        alert('O nome do produto é obrigatório.');
        return;
      }
      if (isNaN(preco) || preco < 0) {
        e.preventDefault();
        alert('Preço inválido.');
        return;
      }
      // deixa o envio seguir
    });
  }
});

// função para confirmar exclusão com requisição AJAX
function confirmDelete(id, nome) {
  if (!confirm("Deseja realmente excluir o produto: " + nome + " ?")) return;
  var formData = new FormData();
  formData.append('id', id);
  fetch('produtos_action.php?action=delete', {
    method: 'POST',
    body: formData
  }).then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Excluído com sucesso.');
        window.location.reload();
      } else {
        alert('Erro ao excluir.');
      }
    }).catch(err => {
      alert('Erro na requisição.');
    });
}
