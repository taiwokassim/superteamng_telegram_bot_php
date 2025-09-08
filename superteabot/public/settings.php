<?php
// Expects JSON POST with fields and a query param ?chat_id=...
header('Content-Type: application/json');
require __DIR__ . '/../src/db.php';
$input = json_decode(file_get_contents('php://input'), true);
$chat_id = $_GET['chat_id'] ?? null;
if (!$chat_id) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'chat_id required']); exit; }
// find user
$st = $pdo->prepare('SELECT id FROM users WHERE chat_id = ?'); $st->execute([$chat_id]); $u = $st->fetch();
if (!$u) {
  http_response_code(404); echo json_encode(['ok'=>false,'error'=>'user not found']); exit;
}
$user_id = $u['id'];
// Upsert filter
$skills = isset($input['skills']) ? array_map('trim', explode(',', $input['skills'])) : null;
$skills_json = $skills ? json_encode(array_values(array_filter($skills))) : null;
$stmt = $pdo->prepare('SELECT id FROM user_filters WHERE user_id = ?'); $stmt->execute([$user_id]);
$exists = $stmt->fetch();
if ($exists) {
  $upd = $pdo->prepare('UPDATE user_filters SET skills = ?, location = ?, min_reward = ?, max_reward = ?, type = ? WHERE user_id = ?');
  $upd->execute([$skills_json, $input['location'] ?? null, $input['min_reward'] ?? 0, $input['max_reward'] ?? null, $input['type'] ?? 'both', $user_id]);
} else {
  $ins = $pdo->prepare('INSERT INTO user_filters (user_id, skills, location, min_reward, max_reward, type) VALUES (?,?,?,?,?,?)');
  $ins->execute([$user_id, $skills_json, $input['location'] ?? null, $input['min_reward'] ?? 0, $input['max_reward'] ?? null, $input['type'] ?? 'both']);
}
echo json_encode(['ok'=>true]);
