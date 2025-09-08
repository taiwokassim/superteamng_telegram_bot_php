<?php
// Telegram webhook receiver for bot messages (and optional Superteam webhook receiver).
// Set this URL as your Telegram bot webhook to receive messages like /start
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/telegram.php';
$body = file_get_contents('php://input');
$data = json_decode($body, true);
if (!$data) { http_response_code(400); echo 'no json'; exit; }
// Telegram update handling
if (!empty($data['message'])) {
  $msg = $data['message'];
  $chat = $msg['chat'];
  $chat_id = $chat['id'];
  $name = trim(($chat['first_name'] ?? '') . ' ' . ($chat['last_name'] ?? ''));
  // register user if not exists
  $st = $pdo->prepare('SELECT id FROM users WHERE chat_id = ?'); $st->execute([$chat_id]);
  if (!$st->fetch()) {
    $ins = $pdo->prepare('INSERT INTO users (telegram_id,name,chat_id) VALUES (?,?,?)');
    $ins->execute([$msg['from']['id'] ?? $chat_id, $name, $chat_id]);
    telegram_send_message($chat_id, "Thanks $name — you're registered for Superteam Earn alerts. Use the web UI to set filters.");
  }
  // handle commands
  if (!empty($msg['text'])) {
    $text = trim($msg['text']);
    if (strpos($text, '/start') === 0) {
      telegram_send_message($chat_id, "Welcome! You're registered. Open the web UI to set filters.");
    }
  }
  echo json_encode(['ok'=>true]);
  exit;
}
// If the webhook is used by Superteam to post listings, detect and upsert:
if (!empty($data['listing'])) {
  require __DIR__ . '/../src/listings.php';
  upsert_listing($pdo, $data['listing']);
  echo json_encode(['received'=>true]);
  exit;
}
echo json_encode(['ok'=>false,'reason'=>'unhandled']);
