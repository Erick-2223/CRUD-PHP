<?php
$pageTitle = 'Empréstimos';
require 'config/db.php';
include 'partials/header.php';

// EMPRESTAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'loan') {
  $user_id = (int)($_POST['user_id'] ?? 0);
  $book_id = (int)($_POST['book_id'] ?? 0);

  if ($user_id && $book_id) {
    // Checar se o livro já está emprestado 
    $q = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id=? AND devolvido_em IS NULL");
    $q->execute([$book_id]);
    $jaEmprestado = (int)$q->fetchColumn() > 0;

    if ($jaEmprestado) {
      $erro = 'Este livro já está emprestado.';
    } else {
      $stmt = $pdo->prepare("INSERT INTO loans (user_id, book_id) VALUES (?,?)");
      $stmt->execute([$user_id, $book_id]);
      $ok = 'Empréstimo registrado.';
    }
  }
}

// DEVOLVER
if (($_GET['return'] ?? '') !== '') {
  $loan_id = (int)$_GET['return'];

  // Marca devolução
  $pdo->prepare("UPDATE loans SET devolvido_em = NOW() WHERE id=? AND devolvido_em IS NULL")->execute([$loan_id]);
  header('Location: loans.php'); exit;
}

// Dados para selects
$users = $pdo->query("SELECT id, nome FROM users ORDER BY nome")->fetchAll();
$books = $pdo->query("SELECT id, titulo FROM books ORDER BY titulo")->fetchAll();

// Empréstimos ativos
$ativos = $pdo->query("
  SELECT l.id, b.titulo, u.nome, l.emprestado_em
  FROM loans l
  JOIN books b ON b.id = l.book_id
  JOIN users u ON u.id = l.user_id
  WHERE l.devolvido_em IS NULL
  ORDER BY l.emprestado_em DESC
")->fetchAll();
?>

<h1>Empréstimos</h1>

<?php if (!empty($erro)): ?>
  <p class="badge" style="background:#ffd7d7;color:#900"><?= htmlspecialchars($erro) ?></p>
<?php elseif (!empty($ok)): ?>
  <p class="badge" style="background:#d8ffd8;color:#060"><?= htmlspecialchars($ok) ?></p>
<?php endif; ?>

<form method="post">
  <h3>Registrar empréstimo</h3>
  <input type="hidden" name="action" value="loan">

  <p><label>Usuário<br>
    <select required name="user_id">
      <option value="">Selecione</option>
      <?php foreach ($users as $u): ?>
        <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
      <?php endforeach; ?>
    </select></label></p>

  <p><label>Livro<br>
    <select required name="book_id">
      <option value="">Selecione</option>
      <?php foreach ($books as $b): ?>
        <option value="<?= (int)$b['id'] ?>"><?= htmlspecialchars($b['titulo']) ?></option>
      <?php endforeach; ?>
    </select></label></p>

  <p><button class="btn" type="submit">Emprestar</button></p>
</form>

<h3>Empréstimos ativos</h3>
<table>
  <thead><tr><th>#</th><th>Livro</th><th>Usuário</th><th>Emprestado em</th><th>Ação</th></tr></thead>
  <tbody>
  <?php foreach ($ativos as $a): ?>
    <tr>
      <td><?= (int)$a['id'] ?></td>
      <td><?= htmlspecialchars($a['titulo']) ?></td>
      <td><?= htmlspecialchars($a['nome']) ?></td>
      <td><?= htmlspecialchars($a['emprestado_em']) ?></td>
      <td><a class="btn sec" href="loans.php?return=<?= (int)$a['id'] ?>" onclick="return confirm('Confirmar devolução?')">Devolver</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php include 'partials/footer.php'; ?>
