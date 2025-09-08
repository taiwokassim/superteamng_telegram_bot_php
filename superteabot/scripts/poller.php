<?php
// Simple poller: fetch listings from configured API and upsert.
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/listings.php';
$config = include __DIR__ . '/../src/config.php';
$api = rtrim($config['superteam']['api_base'], '/') . '/listings';
$ch = curl_init($api);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
$res = curl_exec($ch);
if ($res === false) { error_log('poller curl fail: '.curl_error($ch)); exit; }
$data = json_decode($res, true);
if (!isset($data['listings'])) { error_log('poller: unexpected response'); exit; }
foreach($data['listings'] as $l) {
  upsert_listing($pdo, $l);
}
echo "OK\n";
