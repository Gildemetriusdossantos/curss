<?php
// Cria matricula pendente e demonstra como iniciar pedido PagBank (skeleton)
require __DIR__ . '/../config/db.php';
$config = require __DIR__ . '/../config/config.php';
session_start();

$id_curso = intval($_POST['id_curso'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM cursos WHERE id = :id');
$stmt->execute([':id'=>$id_curso]);
$curso = $stmt->fetch();
if(!$curso){
  die('Curso não encontrado');
}

// Para este exemplo assumimos um comprador anônimo -- normalmente usuário logado
$nome = 'Comprador Exemplo';
$email = 'cliente@exemplo.com';

// criar matricula pendente
$ins = $pdo->prepare('INSERT INTO matriculas (id_aluno,id_curso,forma_pagamento,status_pagamento) VALUES (0,:id_curso,"pagbank","pendente")');
$ins->execute([':id_curso'=>$id_curso]);
$matricula_id = $pdo->lastInsertId();

// Aqui você chamaria API PagBank para criar o order (exemplo com cURL)
// Como o ambiente varia, deixamos um esqueleto que você deve completar com chaves
$pagbank = $config['pagbank'];
// exemplo: criar request para /orders -> receber order_id e link
// após criar o pedido, salvar pagbank_order_id na matricula e redirecionar o usuário para o link de pagamento

// Para teste local, redirecionamos para página de sucesso simulada
header('Location: /public/order_simulado.php?matricula=' . $matricula_id);
exit;
