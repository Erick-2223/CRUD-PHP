<?php
$pageTitle = 'Histórico';
require 'config/db.php';
include 'partials/header.php';

// Lista  empréstimos 
$where = [];
$params = [];

if (!empty($_GET['q'])) {
  $q = '%' . $_GET['q'] . '%';
  $where[] = "(b.titulo LIKE ? OR u.nome LIKE ?)";
  $params[] = $q; $params[] = $q;
}

$sql = "
  SELECT l.id, b.titulo, u.nome, l.emprestado_em, l.devolvido_em
  FROM loans l
  JOIN books b ON b.id = l.book_id
  JOIN users u ON u.id = l.user_id
  ". ( $where ? "WHERE ".implode(" AND ", $where) : "" ) ."
  ORDER BY (l.devolvido_em IS NULL) ASC, COALESCE(l.devolvido_em, l.emprestado_em) DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$linhas = $stmt->fetchAll();
?>

<h1>Histórico de Empréstimos</h1>

<form method="get" class="row" style="align-items:center">
  <input name="q" placeholder="Pesquisar por livro/usuário..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  <button class="btn" type="submit">Buscar</button>
  <a class="btn sec" href="history.php">Limpar</a>
</form>

<table>
  <thead><tr><th>#</th><th>Livro</th><th>Usuário</th><th>Emprestado em</th><th>Devolvido em</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($linhas as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['titulo']) ?></td>
      <td><?= htmlspecialchars($r['nome']) ?></td>
      <td><?= htmlspecialchars($r['emprestado_em']) ?></td>
      <td><?= htmlspecialchars($r['devolvido_em'] ?? '-') ?></td>
      <td>
        <?php if ($r['devolvido_em']): ?>
          <span class="badge">Devolvido</span>
        <?php else: ?>
          <span class="badge" style="background:#ffe6a7">Em aberto</span>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php include 'partials/footer.php'; ?>
