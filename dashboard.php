<?php
require __DIR__ . '/../../config/db.php';
session_start();
if(empty($_SESSION['aluno_id'])){
  header('Location: /login.php');
  exit;
}
$id = $_SESSION['aluno_id'];
// listar matriculas aprovadas
$stmt = $pdo->prepare('SELECT m.*, c.titulo FROM matriculas m JOIN cursos c ON m.id_curso = c.id WHERE m.id_aluno = :id AND m.status_pagamento = "aprovado"');
$stmt->execute([':id'=>$id]);
$matriculas = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h2>Área do aluno</h2>
  <p>Seus cursos adquiridos:</p>
  <ul class="list-group">
    <?php foreach($matriculas as $m): ?>
      <li class="list-group-item">
        <?=htmlspecialchars($m['titulo'])?> — comprado em <?=htmlspecialchars($m['data_compra'])?>
        <a class="btn btn-sm btn-primary float-end" href="/aluno/curso.php?id=<?=intval($m['id_curso'])?>">Acessar curso</a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
</body></html>
