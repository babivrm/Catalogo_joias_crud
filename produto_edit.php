<?php
require 'conexao.php';
include 'header.php';

// Obtém a conexão MySQLi do seu Singleton
$mysqli = Database::getInstance()->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
  echo "<p>Produto inválido.</p>";
  include 'footer.php';
  exit;
}

// 1. Busca do Produto
$stmt = $mysqli->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$produto = $res->fetch_assoc();

if (!$produto) {
  echo "<p>Produto não encontrado.</p>";
  include 'footer.php';
  exit;
}

// 2. Busca das Categorias
$cats = $mysqli->query("SELECT * FROM categorias ORDER BY nome");
?>
<section>
  <h2>Editar Produto</h2>
  <form id="formProduto" action="produtos_action.php?action=update" method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
    
    <label>Nome
      <input type="text" name="nome" required maxlength="150" value="<?= htmlspecialchars($produto['nome']) ?>">
    </label>

    <label>Descrição
      <textarea name="descricao" rows="4"><?= htmlspecialchars($produto['descricao']) ?></textarea>
    </label>

    <label>Preço (ex: 1500.00)
      <input type="number" name="preco" step="0.01" min="0" required value="<?= number_format($produto['preco'], 2, '.', '') ?>">
    </label>

    <label>Estoque
      <input type="number" name="estoque" min="0" value="<?= (int)$produto['estoque'] ?>" required>
    </label>

    <label>Categoria
      <select name="categoria_id">
        <option value="">-- Selecionar --</option>
        <?php while ($c = $cats->fetch_assoc()): ?>
          <option value="<?= $c['id'] ?>" <?= $produto['categoria_id']==$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nome']) ?></option>
        <?php endwhile; ?>
      </select>
    </label>

    <label>Imagem (substituir)
      <input type="file" name="imagem" accept="image/jpeg,image/png">
    </label>
    <?php if ($produto['imagem'] && file_exists('uploads/'.$produto['imagem'])): ?>
      <p>Imagem atual:</p>
      <img src="uploads/<?= htmlspecialchars($produto['imagem']) ?>" alt="" style="max-width:150px;">
    <?php endif; ?>

    <button type="submit">Atualizar</button>
  </form>
</section>
<?php include 'footer.php'; ?>