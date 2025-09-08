<?php
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/telegram.php';
// Select pending notifications ready to be sent
$stmt = $pdo->prepare('SELECT n.*, l.title, l.sponsor, l.reward, l.deadline, l.url, u.chat_id FROM notifications n JOIN listings l ON l.id = n.listing_id JOIN users u ON u.id = n.user_id WHERE n.status = ? AND n.notify_after <= NOW() LIMIT 100');
$stmt->execute(['pending']);
$list = $stmt->fetchAll();
foreach($list as $n) {
  $title = htmlspecialchars($n['title']);
  $sponsor = htmlspecialchars($n['sponsor']);
  $reward = htmlspecialchars($n['reward']);
  $deadline = $n['deadline'] ? (new DateTime($n['deadline']))->format('M d, Y H:i') : 'N/A';
  $text = "<b>{$title}</b>\nSponsor: {$sponsor}\nReward: {$reward}\nDeadline: {$deadline}\nApply: {$n['url']}";
  $res = telegram_send_message($n['chat_id'], $text, 'HTML');
  if (!empty($res['ok'])) {
    $upd = $pdo->prepare('UPDATE notifications SET status = ?, sent_at = NOW() WHERE id = ?');
    $upd->execute(['sent', $n['id']]);
  } else {
    error_log('Failed to send to chat ' . $n['chat_id']);
  }
}
echo "done\n";
