<?php
require __DIR__ . '/../../config/db.php';
session_start();
if(empty($_SESSION['aluno_id'])){ header('Location: /login.php'); exit; }
$id_aluno = $_SESSION['aluno_id'];
$id_aula = intval($_GET['id'] ?? 0);
$a = $pdo->prepare('SELECT a.*, m.id_curso FROM aulas a JOIN modulos m ON a.id_modulo = m.id WHERE a.id = :id');
$a->execute([':id'=>$id_aula]);
$aula = $a->fetch();
if(!$aula) die('Aula não encontrada');
// verificar acesso ao curso via matricula
$ver = $pdo->prepare('SELECT * FROM matriculas WHERE id_aluno = :id_aluno AND id_curso = :id_curso AND status_pagamento = "aprovado"');
$ver->execute([':id_aluno'=>$id_aluno, ':id_curso'=>$aula['id_curso']]);
if(!$ver->fetch()) die('Sem acesso.');
?>
<!doctype html><html><head><meta charset="utf-8"><title><?=htmlspecialchars($aula['titulo'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3><?=htmlspecialchars($aula['titulo'])?></h3>
  <p><?=nl2br(htmlspecialchars($aula['descricao']))?></p>
  <?php if($aula['link_video']): ?>
    <div class="ratio ratio-16x9 mb-3">
      <!-- se for YouTube embed, use o link direto -->
      <iframe src="<?=htmlspecialchars($aula['link_video'])?>" allowfullscreen></iframe>
    </div>
  <?php endif; ?>
  <?php if($aula['link_material']): ?>
    <p><a href="<?=htmlspecialchars($aula['link_material'])?>" download>Baixar material</a></p>
  <?php endif; ?>
  <form method="post" action="/aluno/marcar_concluida.php">
    <input type="hidden" name="id_aula" value="<?=intval($aula['id'])?>">
    <button class="btn btn-success">Marcar como concluída</button>
  </form>
</div>
</body></html>
