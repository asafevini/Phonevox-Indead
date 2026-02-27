<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config.php';
$pdo    = require __DIR__ . '/../db.php';

// CORS (se o Inlead enviar via fetch no navegador)
header('Content-Type: application/json; charset=utf-8');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowed = $config['allowed_origin'];

if ($allowed === '*' && $origin) {
  header('Access-Control-Allow-Origin: ' . $origin);
  header('Vary: Origin');
} elseif ($allowed !== '*') {
  header('Access-Control-Allow-Origin: ' . $allowed);
}

header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-INLEAD-TOKEN');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
  exit;
}

// Token de segurança (evita spam/bots)
$token = $_SERVER['HTTP_X_INLEAD_TOKEN'] ?? '';
if (!hash_equals($config['inlead_token'], $token)) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
  exit;
}

// Recebe JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '[]', true);
if (!is_array($data)) $data = [];

$nome = trim((string)($data['nome'] ?? ''));
$cargo = trim((string)($data['cargo'] ?? ''));
$whats = trim((string)($data['whatsapp'] ?? ''));
$source = trim((string)($data['source'] ?? 'inlead'));

if ($nome === '' || $whats === '') {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Campos obrigatórios: nome, whatsapp']);
  exit;
}

// Normalização simples do WhatsApp
$whats = preg_replace('/[^\d+]/', '', $whats) ?? $whats;

$stmt = $pdo->prepare('
  INSERT INTO leads (nome, cargo, whatsapp, source, ip, user_agent)
  VALUES (?, ?, ?, ?, ?, ?)
');
$stmt->execute([
  $nome,
  $cargo !== '' ? $cargo : null,
  $whats,
  $source !== '' ? $source : null,
  $_SERVER['REMOTE_ADDR'] ?? null,
  substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
]);

echo json_encode(['ok' => true]);