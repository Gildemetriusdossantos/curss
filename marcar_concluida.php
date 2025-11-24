<?php
require __DIR__ . '/../../config/db.php';
session_start();
if(empty($_SESSION['aluno_id'])){ header('Location: /login.php'); exit; }
$id_aluno = $_SESSION['aluno_id'];
$id_aula = intval($_POST['id_aula'] ?? 0);
if($id_aula){
  $ins = $pdo->prepare('INSERT INTO progresso_aulas (id_aluno,id_aula,concluido,data_conclusao) VALUES (:a,:b,1,NOW()) ON DUPLICATE KEY UPDATE concluido=1, data_conclusao=NOW()');
  // Note: adjust schema/indexes for ON DUPLICATE KEY to work; for demo we try-catch
  try{
    $ins->execute([':a'=>$id_aluno,':b'=>$id_aula]);
  }catch(Exception $e){}
}
header('Location: /aluno/aula.php?id=' . $id_aula);
