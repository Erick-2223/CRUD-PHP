<?php
$pageTitle = 'Usuários';
require 'config/db.php';
include 'partials/header.php';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
  $nome  = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if ($nome && $email) {
    $stmt = $pdo->prepare("INSERT INTO users (nome, email) VALUES (?,?)");
    $stmt->execute([$nome, $email]);
  }
  header('Location: users.php'); exit;
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
  $id    = (int)$_POST['id'];
  $nome  = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if ($id && $nome && $email) {
    $stmt = $pdo->prepare("UPDATE users SET nome=?, email=? WHERE id=?");
    $stmt->execute([$nome, $email, $id]);
  }
  header('Location: users.php'); exit;
}

// DELETE
if (($_GET['delete'] ?? '') !== '') {
  $id = (int)$_GET['delete'];
  $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
  header('Location: users.php'); exit;
}

// EDIT DATA
$edit = null;
if (($_GET['edit'] ?? '') !== '') {
  $id = (int)$_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
  $stmt->execute([$id]);
  $edit = $stmt->fetch();
}

// LIST
$users = $pdo->query("SELECT * FROM users ORDER BY criado_em DESC")->fetchAll();
?>

<h1>Usuários</h1>

<form method="post">
  <h3><?= $edit ? 'Editar usuário' : 'Cadastrar usuário' ?></h3>
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>

  <p><label>Nome<br>
    <input required name="nome" value="<?= htmlspecialchars($edit['nome'] ?? '') ?>"></label></p>
  <p><label>Email<br>
    <input required type="email" name="email" value="<?= htmlspecialchars($edit['email'] ?? '') ?>"></label></p>

  <p>
    <button class="btn" type="submit"><?= $edit ? 'Salvar' : 'Adicionar' ?></button>
    <?php if ($edit): ?><a class="btn sec" href="users.php">Cancelar</a><?php endif; ?>
  </p>
</form>

<table>
  <thead><tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= htmlspecialchars($u['nome']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td>
        <a class="btn" href="users.php?edit=<?= (int)$u['id'] ?>">Editar</a>
        <a class="btn sec" href="users.php?delete=<?= (int)$u['id'] ?>" onclick="return confirm('Excluir este usuário?')">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php include 'partials/footer.php'; ?>
