PagBank Integration (sandbox)
1. Crie conta no PagBank e obtenha client_id e client_secret (ambiente sandbox).
2. Preencha config/config.php com as chaves.
3. Implemente get_pagbank_token() em lib/pagbank_helper.php para obter token OAuth.
4. Implemente create_pagbank_order() para criar o pedido e retornar order_id + payment link.
5. Configure o webhook em sua conta PagBank apontando para /public/webhook_pagbank.php
6. Ajuste validação de assinatura no webhook conforme docs.

Documentação oficial PagBank: consulte o portal PagBank Developers.
