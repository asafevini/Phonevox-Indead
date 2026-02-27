<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';
require_login();

$pdo = require __DIR__ . '/db.php';

$q = trim((string)($_GET['q'] ?? ''));
$params = [];
$sql = 'SELECT * FROM leads';

if ($q !== '') {
  $sql .= ' WHERE nome LIKE ? OR whatsapp LIKE ? OR cargo LIKE ?';
  $like = '%' . $q . '%';
  $params = [$like, $like, $like];
}

$sql .= ' ORDER BY created_at DESC LIMIT 200';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Dashboard - Leads</title>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <span class="navbar-brand">Dashboard</span>
    <div class="ms-auto d-flex gap-2">
      <a class="btn btn-outline-secondary btn-sm" href="/dashboard/logout.php">Sair</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
    <h1 class="h4 m-0">Leads recebidos</h1>
    <form class="d-flex gap-2" method="get">
      <input class="form-control form-control-sm" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Buscar nome/whats/cargo">
      <button class="btn btn-sm btn-primary">Buscar</button>
    </form>
  </div>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Cargo</th>
            <th>WhatsApp</th>
            <th>Fonte</th>
            <th>Data</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$leads): ?>
            <tr><td colspan="6" class="text-center py-4 text-muted">Nenhum lead ainda.</td></tr>
          <?php endif; ?>
          <?php foreach ($leads as $row): ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td><?= htmlspecialchars((string)$row['nome']) ?></td>
              <td><?= htmlspecialchars((string)($row['cargo'] ?? '')) ?></td>
              <td><?= htmlspecialchars((string)$row['whatsapp']) ?></td>
              <td><?= htmlspecialchars((string)($row['source'] ?? '')) ?></td>
              <td><?= htmlspecialchars((string)$row['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>