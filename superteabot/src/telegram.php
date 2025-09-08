
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config = require __DIR__ . '/config.php';

// Telegram bot token
$BOT_TOKEN = $config['telegram']['bot_token'];

// Database connection
$db = $config['db'];
$conn = new mysqli($db['host'], $db['user'], $db['pass'], $db['dbname']);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Read incoming update
$update = json_decode(file_get_contents("php://input"), true);
if (!$update) {
    exit("No JSON input");
}

$chat_id = $update['message']['chat']['id'] ?? null;
$text    = $update['message']['text'] ?? "";

// Check user in DB
$stmt = $conn->prepare("SELECT * FROM users WHERE chat_id=?");
$stmt->bind_param("s", $chat_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Insert new user if not exists
if (!$user) {
    $stmt = $conn->prepare("INSERT INTO users (chat_id, step) VALUES (?, 'skills')");
    $stmt->bind_param("s", $chat_id);
    $stmt->execute();
    $user = ['chat_id' => $chat_id, 'step' => 'skills'];
}

// Handle conversation steps
$step = $user['step'] ?? 'skills';

// Send message helper
function sendMessage($chat_id, $text, $keyboard = null) {
    global $BOT_TOKEN;
    $url = "https://api.telegram.org/bot$BOT_TOKEN/sendMessage";
    $data = [
        'chat_id' => $chat_id,
        'text' => $text,
        'reply_markup' => $keyboard ? json_encode($keyboard) : null
    ];
    file_get_contents($url . "?" . http_build_query($data));
}

if ($text === "/start") {
    sendMessage($chat_id, "👋 Welcome! Let’s set up your preferences.");
    // Ask first question
    $keyboard = [
        "keyboard" => [["Design"], ["Development"], ["Marketing"]],
        "one_time_keyboard" => true,
        "resize_keyboard" => true
    ];
    sendMessage($chat_id, "What skills are you interested in?", $keyboard);
    $conn->query("UPDATE users SET step='skills' WHERE chat_id='$chat_id'");
}
elseif ($step === "skills") {
    $skill = $conn->real_escape_string($text);
    $conn->query("UPDATE users SET skill='$skill', step='location' WHERE chat_id='$chat_id'");
    $keyboard = [
        "keyboard" => [["Africa"], ["Asia"], ["Europe"], ["Americas"]],
        "one_time_keyboard" => true,
        "resize_keyboard" => true
    ];
    sendMessage($chat_id, "🌍 Great! Now, what is your location?", $keyboard);
}
elseif ($step === "location") {
    $location = $conn->real_escape_string($text);
    $conn->query("UPDATE users SET location='$location', step='reward' WHERE chat_id='$chat_id'");
    $keyboard = [
        "keyboard" => [["\$100-\$500"], ["\$500-\$1000"], ["\$1000+"]],
        "one_time_keyboard" => true,
        "resize_keyboard" => true
    ];
    sendMessage($chat_id, "💰 Awesome! What reward range are you interested in?", $keyboard);
}
elseif ($step === "reward") {
    $reward = $conn->real_escape_string($text);
    $conn->query("UPDATE users SET reward='$reward', step='done' WHERE chat_id='$chat_id'");
    sendMessage($chat_id, "✅ All set! You will now receive updates matching your preferences.");
}
else {
    sendMessage($chat_id, "Type /start to reset your preferences.");
}
