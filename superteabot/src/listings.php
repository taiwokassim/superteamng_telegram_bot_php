<?php
// Helpers to upsert listings and produce matched notifications.
function upsert_listing($pdo, $listing) {
  $id = (int)$listing['id'];
  $stmt = $pdo->prepare('SELECT id FROM listings WHERE id = ?');
  $stmt->execute([$id]);
  if ($stmt->fetch()) return false;
  $ins = $pdo->prepare('INSERT INTO listings (id,title,sponsor,reward,deadline,url,raw,source_received_at) VALUES (?,?,?,?,?,?,?,NOW())');
  $ins->execute([
    $id,
    $listing['title'] ?? '',
    $listing['sponsor'] ?? '',
    $listing['reward'] ?? '',
    !empty($listing['deadline']) ? $listing['deadline'] : null,
    $listing['url'] ?? '',
    json_encode($listing)
  ]);
  create_notifications_for_listing($pdo, $id);
  return true;
}

function create_notifications_for_listing($pdo, $listing_id) {
  $st = $pdo->prepare('SELECT * FROM listings WHERE id = ?'); $st->execute([$listing_id]); $listing = $st->fetch();
  if (!$listing) return;
  $users = $pdo->query('SELECT u.id as user_id, u.chat_id, f.* FROM users u JOIN user_filters f ON f.user_id = u.id')->fetchAll();
  foreach($users as $u){
    if (filter_matches($u, $listing)) {
      // notify after 12 hours from source_received_at of listing
      $notify_after = (new DateTime($listing['source_received_at']))->modify('+12 hours')->format('Y-m-d H:i:s');
      $stmt = $pdo->prepare('INSERT INTO notifications (listing_id,user_id,notify_after) VALUES (?,?,?)');
      $stmt->execute([$listing_id,$u['user_id'],$notify_after]);
    }
  }
}

function filter_matches($userFilter, $listing) {
  // Basic matching logic: skills in title/description, type, reward range, location.
  $skills = json_decode($userFilter['skills'] ?? 'null', true);
  if ($skills && is_array($skills)) {
    $text = strtolower($listing['title'] . ' ' . ($listing['raw'] ?? ''));
    $found = false;
    foreach($skills as $s) {
      $s = trim(strtolower($s));
      if ($s === '') continue;
      if (strpos($text, $s) !== false) { $found = true; break; }
    }
    if (!$found) return false;
  }
  // Type check (bounty/project) — try to detect from raw JSON
  if (!empty($userFilter['type']) && $userFilter['type'] !== 'both') {
    $type = strtolower($userFilter['type']);
    $raw = strtolower(json_encode($listing['raw'] ?? ''));
    if (strpos($raw, $type) === false && strpos(strtolower($listing['title']), $type) === false) return false;
  }
  // Reward range: try to match if reward_min/max present
  if ($userFilter['min_reward'] > 0 || !empty($userFilter['max_reward'])) {
    $min = floatval($userFilter['min_reward'] ?? 0);
    $max = isset($userFilter['max_reward']) ? floatval($userFilter['max_reward']) : null;
    $rmin = $listing['reward_min'] ?? null;
    $rmax = $listing['reward_max'] ?? null;
    // If listing doesn't have numeric reward, skip reward filter requirement
    if ($rmin !== null || $rmax !== null) {
      $rmin = $rmin !== null ? floatval($rmin) : 0;
      $rmax = $rmax !== null ? floatval($rmax) : $rmin;
      if ($rmax < $min) return false;
      if ($max !== null && $rmin > $max) return false;
    }
  }
  // Location — simple substring match if user provided
  if (!empty($userFilter['location'])) {
    $loc = strtolower($userFilter['location']);
    if (strpos(strtolower($listing['raw'] ?? ''), $loc) === false && strpos(strtolower($listing['title']), $loc) === false) return false;
  }
  return true;
}
