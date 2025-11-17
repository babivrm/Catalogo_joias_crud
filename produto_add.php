<?php
require 'conexao.php';
include 'header.php';

// 1. Obtém a conexão MySQLi
$mysqli = Database::getInstance()->getConnection();

// 2. Query e execução para carregar categorias
$sql = "SELECT * FROM CATEGORIAS ORDER BY nome ASC";
$stmt = $mysqli->prepare($sql);
$stmt->execute();

// 3. Pega todas as categorias usando MySQLi
$cats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<section>
  <h2>Adicionar Produto</h2>
  <form id="formProduto" action="produtos_action.php?action=create" method="post" enctype="multipart/form-data" novalidate>
    
    <label>Nome
      <input type="text" name="nome" required maxlength="150">
    </label>

    <label>Descrição
      <textarea name="descricao" rows="4"></textarea>
    </label>

    <div class="form-grid">
      <label>Preço (ex: 1500.00)
        <input type="number" name="preco" step="0.01" min="0" required>
      </label>
      
      <label>Estoque
        <input type="number" name="estoque" min="0" value="0" required>
      </label>

      <label>Categoria
        <select name="categoria_id">
          <option value="">-- Selecionar --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>

    <label>Imagem (jpg/png) - opcional
      <input type="file" name="imagem" accept="image/jpeg,image/png">
    </label>

    <button type="submit">Salvar</button>
  </form>
</section>
<?php include 'footer.php'; ?>