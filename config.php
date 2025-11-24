<?php
return [
  'db'=>[
    'host'=>'127.0.0.1',
    'dbname'=>'plataforma',
    'user'=>'root',
    'pass'=>''
  ],
  'pagbank'=>[
    'client_id'=>'SEU_CLIENT_ID_AQUI',
    'client_secret'=>'SEU_CLIENT_SECRET_AQUI',
    'sandbox'=>true,
    // exemplo endpoints (ver docs pagbank):
    // 'api_base' => 'https://api-sandbox.pagbank.com.br' // ajuste se necessário
  ],
  'mail'=>[
    'smtp_host'=>'smtp.exemplo.com',
    'smtp_user'=>'no-reply@exemplo.com',
    'smtp_pass'=>'SENHA_SMTP'
  ],
  'app'=>[
    'base_url'=>'http://localhost' // ajuste para seu domínio
  ],
  'secret_key'=>'COLOQUE_UMA_CHAVE_SECRETA_AQUI_PARA_HMAC'
];
