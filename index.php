<?php
// Página inicial simples com listagem de cursos populares (exemplo)
require __DIR__ . '/../config/db.php';
$cursos = $pdo->query('SELECT id,titulo,descricao,valor FROM cursos WHERE status = "ativo" LIMIT 6')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Plataforma de Cursos</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="/">Plataforma</a>
    <div>
      <a href="/register.php" class="btn btn-outline-primary btn-sm">Criar Conta</a>
      <a href="/login.php" class="btn btn-primary btn-sm">Entrar</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h1>Bem-vindo à Plataforma de Cursos</h1>
  <p>Escolha seu nível e comece a aprender.</p>

  <h3>Cursos Populares</h3>
  <div class="row">
    <?php foreach($cursos as $c): ?>
      <div class="col-md-4">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($c['titulo'])?></h5>
            <p class="card-text"><?=nl2br(htmlspecialchars(substr($c['descricao'],0,150)))?></p>
            <p class="mb-1"><strong>R$ <?=number_format($c['valor'],2,',','.')?></strong></p>
            <a href="/curso.php?id=<?=intval($c['id'])?>" class="btn btn-sm btn-primary">Ver curso</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
