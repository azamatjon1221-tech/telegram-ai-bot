<?php
function getDB(array $config): PDO {
    $pdo = new PDO('sqlite:' . $config['db_path']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        chat_id INTEGER PRIMARY KEY,
        username TEXT,
        first_name TEXT,
        is_blocked INTEGER DEFAULT 0,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        key TEXT PRIMARY KEY,
        value TEXT
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        chat_id INTEGER,
        direction TEXT,
        message TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    // standart sozlamalar (agar mavjud bo'lmasa qo'shiladi)
    $defaults = [
        'ai_enabled'      => '1',
        'welcome_message' => "Assalomu alaykum! \xF0\x9F\x91\x8B\nMen sun'iy intellekt bilan ishlaydigan botman. Menga istalgan savolingizni yozishingiz mumkin!",
        'system_prompt'   => "Siz foydali, samimiy va qisqa javob beruvchi Telegram bot yordamchisiz. Har doim o'zbek tilida, tushunarli va do'stona javob bering.",
        'admin_password'  => $config['admin_password'],
    ];
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $stmt->execute([$k, $v]);
    }

    return $pdo;
}

function getSetting(PDO $pdo, string $key, $default = null) {
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['value'] : $default;
}

function setSetting(PDO $pdo, string $key, string $value) {
    $stmt = $pdo->prepare(
        "INSERT INTO settings (key, value) VALUES (?, ?)
         ON CONFLICT(key) DO UPDATE SET value = excluded.value"
    );
    $stmt->execute([$key, $value]);
}
