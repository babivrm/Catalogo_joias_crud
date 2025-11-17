<?php
require 'conexao.php';
include 'header.php';

$sql = "SELECT p.*, c.nome AS categoria FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC";
$mysqli = Database::getInstance()->getConnection();
$stmt = $mysqli->prepare($sql);
$stmt->execute();

$resultado = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<section>
  <h2>Painel Administrativo</h2>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($resultado as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['nome']) ?></td>
        <td><?= htmlspecialchars($r['categoria'] ?? '-') ?></td>
        <td>R$ <?= number_format($r['preco'],2,',','.') ?></td>
        <td><?= (int)$r['estoque'] ?></td>
        <td>
          <a class="btn" href="produto_edit.php?id=<?= $r['id'] ?>">Editar</a>
          <button class="btn btn-danger" onclick="confirmDelete(<?= $r['id'] ?>, '<?= addslashes(htmlspecialchars($r['nome'])) ?>')">Excluir</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include 'footer.php'; ?>
