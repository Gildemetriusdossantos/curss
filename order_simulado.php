<?php
// Página de simulação de pagamento (apenas para desenvolvimento)
// Marca a matricula como aprovada (simulação de webhook)
require __DIR__ . '/../config/db.php';
$matricula = intval($_GET['matricula'] ?? 0);
if($matricula){
  $u = $pdo->prepare('UPDATE matriculas SET status_pagamento = "aprovado" WHERE id = :id');
  $u->execute([':id'=>$matricula]);
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Pagamento Simulado</title></head>
<body>
<div class="container p-4">
  <h3>Pagamento simulado</h3>
  <p>Matricula <?=intval($matricula)?> marcada como <strong>aprovado</strong>. Em produção, o PagBank chamará o webhook do seu servidor.</p>
  <p><a href="/login.php">Entrar</a> e acessar área do aluno.</p>
</div>
</body></html>
