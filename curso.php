<?php
require __DIR__ . '/../config/db.php';
$id = intval($_GET['id'] ?? 0);
$curso = $pdo->prepare('SELECT * FROM cursos WHERE id = :id');
$curso->execute([':id'=>$id]);
$c = $curso->fetch();
if(!$c){
  http_response_code(404);
  echo 'Curso não encontrado';
  exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title><?=htmlspecialchars($c['titulo'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h2><?=htmlspecialchars($c['titulo'])?></h2>
  <p><?=nl2br(htmlspecialchars($c['descricao']))?></p>
  <p><strong>R$ <?=number_format($c['valor'],2,',','.')?></strong></p>

  <form action="/public_create_order.php" method="post">
    <input type="hidden" name="id_curso" value="<?=intval($c['id'])?>">
    <button class="btn btn-success">Comprar / Pagar</button>
  </form>
</div>
</body></html>
