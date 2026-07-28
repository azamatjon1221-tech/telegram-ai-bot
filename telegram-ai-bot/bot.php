<?php
require __DIR__ . '/db.php';
require __DIR__ . '/telegram.php';
require __DIR__ . '/ai.php';

$config = require __DIR__ . '/config.php';

// --- Xavfsizlik: so'rov Telegramdan kelayotganini tekshirish ---
$secretHeader = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '';
if ($secretHeader !== $config['webhook_secret']) {
    http_response_code(403);
    exit('Forbidden');
}

$pdo = getDB($config);

$update = json_decode(file_get_contents('php://input'), true);
if (!$update) {
    exit;
}

$message = $update['message'] ?? null;
if (!$message) {
    exit; // callback_query va boshqa turdagi update'lar shu yerda qo'shilishi mumkin
}

$chatId    = (int) $message['chat']['id'];
$text      = trim($message['text'] ?? '');
$username  = $message['from']['username'] ?? '';
$firstName = $message['from']['first_name'] ?? '';
$isAdmin   = in_array($chatId, $config['admin_ids'], true);

// --- Foydalanuvchini bazaga saqlash / yangilash ---
$stmt = $pdo->prepare(
    "INSERT INTO users (chat_id, username, first_name) VALUES (?, ?, ?)
     ON CONFLICT(chat_id) DO UPDATE SET username = excluded.username, first_name = excluded.first_name"
);
$stmt->execute([$chatId, $username, $firstName]);

// --- Bloklangan foydalanuvchini rad etish ---
$blockCheck = $pdo->prepare("SELECT is_blocked FROM users WHERE chat_id = ?");
$blockCheck->execute([$chatId]);
if ((int) $blockCheck->fetchColumn() === 1) {
    exit;
}

// --- Kiruvchi xabarni log qilish ---
$logIn = $pdo->prepare("INSERT INTO logs (chat_id, direction, message) VALUES (?, 'in', ?)");
$logIn->execute([$chatId, $text]);

// ================= BUYRUQLAR =================
if ($text === '/start') {
    tgSendMessage($config, $chatId, getSetting($pdo, 'welcome_message'));
    exit;
}

if ($text === '/help') {
    tgSendMessage($config, $chatId, "Menga istalgan savolingizni yozing, men sun'iy intellekt yordamida javob beraman \xF0\x9F\xA4\x96");
    exit;
}

// Admin uchun tezkor buyruq (asosiy boshqaruv /admin panelda)
if ($isAdmin && $text === '/stats') {
    $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    tgSendMessage($config, $chatId, "Jami foydalanuvchilar: {$count}");
    exit;
}

// ================= AI AVTO-JAVOB =================
$aiEnabled = getSetting($pdo, 'ai_enabled', '1') === '1';

if ($text === '') {
    exit; // matnsiz xabarlar (rasm, ovoz va h.k.) - hozircha e'tiborsiz qoldiriladi
}

if ($aiEnabled) {
    tgSendChatAction($config, $chatId, 'typing');
    $reply = getAIResponse($config, $pdo, $text);
    tgSendMessage($config, $chatId, $reply);

    $logOut = $pdo->prepare("INSERT INTO logs (chat_id, direction, message) VALUES (?, 'out', ?)");
    $logOut->execute([$chatId, $reply]);
} else {
    tgSendMessage($config, $chatId, "Hozircha avtomatik javob o'chirilgan. Iltimos, birozdan so'ng qayta urinib ko'ring.");
}
