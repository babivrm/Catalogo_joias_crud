<?php
require_once 'conexao.php';
include 'header.php';

// Obtém a conexão MySQLi
$mysqli = Database::getInstance()->getConnection();

// Query para buscar produtos com nome e categoria (JOIN)
$sql = "SELECT p.*, c.nome AS categoria 
        FROM produtos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        ORDER BY p.criado_em DESC";

// Prepara e executa a query
$stmt = $mysqli->prepare($sql);
$stmt->execute();

// Pega todos os resultados usando MySQLi
$resultado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<section>
  <h2>Produtos</h2>
  <div class="grid">
    <?php foreach ($resultado as $row): ?>
      <article class="card">
        <div class="card-img">
          <?php if ($row['imagem']): ?>
            <img src="uploads/<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>">
          <?php else: ?>
            <div class="no-img">Sem imagem</div>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <h3><?= htmlspecialchars($row['nome']) ?></h3>
          <p class="categoria"><?= htmlspecialchars($row['categoria'] ?? 'Sem categoria') ?></p>
          <p class="descricao"><?= nl2br(htmlspecialchars($row['descricao'])) ?></p>
          <p class="preco">R$ <?= number_format($row['preco'], 2, ',', '.') ?></p>
          <p class="estoque">Disponível: <?= (int)$row['estoque'] ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'footer.php'; ?>