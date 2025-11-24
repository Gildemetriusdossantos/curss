<?php
require __DIR__ . '/../config/db.php';
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'] ?? '';
  $stmt = $pdo->prepare('SELECT * FROM alunos WHERE email = :email');
  $stmt->execute([':email'=>$email]);
  $user = $stmt->fetch();
  if($user && password_verify($senha, $user['senha'])){
    session_regenerate_id(true);
    $_SESSION['aluno_id'] = $user['id'];
    header('Location: /aluno/dashboard.php');
    exit;
  }else{
    $error = 'Credenciais inválidas.';
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h2>Entrar</h2>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
    <div class="mb-3"><label>Senha</label><input class="form-control" name="senha" type="password" required></div>
    <button class="btn btn-primary">Entrar</button>
  </form>
  <p class="mt-3"><a href="/register.php">Criar conta</a></p>
</div>
</body></html>
