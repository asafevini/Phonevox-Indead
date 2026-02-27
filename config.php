<?php
declare(strict_types=1);

return [
  'db' => [
    'host' => '127.0.0.1',
    'name' => 'phonevox_leads',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
  ],

  // Token secreto para o Inlead enviar junto (evita spam)
  // Troque por um valor grande e aleatório:
  'inlead_token' => 'TROQUE_POR_UM_TOKEN_GRANDE_E_SECRETO',

  // Ajuste para o seu domínio do Inlead (recomendado):
  // Ex: 'https://app.inlead.com.br' ou seu domínio publicado
  'allowed_origin' => '*',
];