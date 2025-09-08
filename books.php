<?php
// books.php
$pageTitle = 'Livros';
require __DIR__ . '/config/db.php'; 
ini_set('display_errors',1);
error_reporting(E_ALL);


// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
  $titulo = trim($_POST['titulo'] ?? '');
  $autor  = trim($_POST['autor'] ?? '');
  $ano    = ($_POST['ano'] !== '') ? (int)$_POST['ano'] : null;
  $isbn   = trim($_POST['isbn'] ?? '');

  if ($titulo && $autor) {
    $stmt = $pdo->prepare("INSERT INTO books (titulo, autor, ano, isbn) VALUES (?,?,?,?)");
    $stmt->execute([$titulo, $autor, $ano, $isbn ?: null]);
  }
  header('Location: books.php');
  exit;
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
  $id     = (int)($_POST['id'] ?? 0);
  $titulo = trim($_POST['titulo'] ?? '');
  $autor  = trim($_POST['autor'] ?? '');
  $ano    = ($_POST['ano'] !== '') ? (int)$_POST['ano'] : null;
  $isbn   = trim($_POST['isbn'] ?? '');

  if ($id && $titulo && $autor) {
    $stmt = $pdo->prepare("UPDATE books SET titulo=?, autor=?, ano=?, isbn=? WHERE id=?");
    $stmt->execute([$titulo, $autor, $ano, $isbn ?: null, $id]);
  }
  header('Location: books.php');
  exit;
}

// DELETE (get)
if (!empty($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $pdo->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
  header('Location: books.php');
  exit;
}


include __DIR__ . '/partials/header.php';

// Se for edição, carregar dados
$edit = null;
if (!empty($_GET['edit'])) {
  $id = (int)$_GET['edit'];
  $stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
  $stmt->execute([$id]);
  $edit = $stmt->fetch();
}

// Listagem
$books = $pdo->query("SELECT * FROM books ORDER BY criado_em DESC")->fetchAll();
?>

<h1>Livros</h1>

<form method="post" style="max-width:600px">
  <h3><?= $edit ? 'Editar livro' : 'Cadastrar livro' ?></h3>
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>

  <p><label>Título<br>
    <input required name="titulo" value="<?= htmlspecialchars($edit['titulo'] ?? '') ?>"></label></p>

  <p><label>Autor<br>
    <input required name="autor" value="<?= htmlspecialchars($edit['autor'] ?? '') ?>"></label></p>

  <p class="row">
    <label>Ano<br><input type="number" name="ano" value="<?= htmlspecialchars($edit['ano'] ?? '') ?>"></label>
    <label>ISBN<br><input name="isbn" value="<?= htmlspecialchars($edit['isbn'] ?? '') ?>"></label>
  </p>

  <p>
    <button class="btn" type="submit"><?= $edit ? 'Salvar' : 'Adicionar' ?></button>
    <?php if ($edit): ?><a class="btn sec" href="books.php">Cancelar</a><?php endif; ?>
  </p>
</form>

<table>
  <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Ano</th><th>ISBN</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($books as $b): ?>
    <tr>
      <td><?= (int)$b['id'] ?></td>
      <td><?= htmlspecialchars($b['titulo']) ?></td>
      <td><?= htmlspecialchars($b['autor']) ?></td>
      <td><?= htmlspecialchars($b['ano']) ?></td>
      <td><?= htmlspecialchars($b['isbn']) ?></td>
      <td>
        <a class="btn" href="books.php?edit=<?= (int)$b['id'] ?>">Editar</a>
        <a class="btn sec" href="books.php?delete=<?= (int)$b['id'] ?>" onclick="return confirm('Excluir este livro?')">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/partials/footer.php'; ?>
