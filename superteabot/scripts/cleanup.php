<?php
require __DIR__ . '/../src/db.php';
// Remove notifications for listings whose deadline passed more than 7 days ago
$pdo->exec("DELETE n FROM notifications n JOIN listings l ON n.listing_id = l.id WHERE l.deadline IS NOT NULL AND l.deadline < (NOW() - INTERVAL 7 DAY) AND n.status != 'sent'");
// Optionally remove old listings
$pdo->exec("DELETE FROM listings WHERE created_at < (NOW() - INTERVAL 90 DAY)");
echo "cleanup done\n";
