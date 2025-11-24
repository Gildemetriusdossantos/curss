<?php
// Endpoint público para receber notificações do PagBank (webhook)
// Implemente validação de assinatura conforme docs PagBank
require __DIR__ . '/../config/db.php';
$payload = file_get_contents('php://input');
$data = json_decode($payload, true);
// Exemplo genérico — adapte aos campos reais enviados pelo PagBank
$orderId = $data['order']['id'] ?? null;
$status = $data['order']['status'] ?? ($data['status'] ?? null);
if($orderId && $status){
  // localizar matricula e atualizar
  $u = $pdo->prepare('UPDATE matriculas SET status_pagamento = :s WHERE pagbank_order_id = :oid');
  $u->execute([':s'=>($status === 'paid' ? 'aprovado' : 'cancelado'), ':oid'=>$orderId]);
  http_response_code(200);
  echo 'ok';
}else{
  http_response_code(400);
  echo 'invalid';
}
