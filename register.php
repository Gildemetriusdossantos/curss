<?php
require __DIR__ . '/../config/db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'] ?? '';
  if($nome && filter_var($email, FILTER_VALIDATE_EMAIL) && $senha){
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO alunos (nome,email,senha) VALUES (:nome,:email,:senha)');
    try{
      $stmt->execute([':nome'=>$nome,':email'=>$email,':senha'=>$hash]);
      header('Location: /login.php');
      exit;
    }catch(PDOException $e){
      $error = 'Erro: ' . $e->getMessage();
    }
  }else{
    $error = 'Preencha todos os campos corretamente.';
  }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Registrar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h2>Criar conta</h2>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Nome</label><input class="form-control" name="nome" required></div>
    <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
    <div class="mb-3"><label>Senha</label><input class="form-control" name="senha" type="password" required></div>
    <button class="btn btn-primary">Criar conta</button>
  </form>
  <p class="mt-3"><a href="/login.php">Já tenho conta</a></p>
</div>
</body></html>
