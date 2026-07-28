<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../telegram.php';

$config = require __DIR__ . '/../config.php';
$pdo = getDB($config);

$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'toggle_ai') {
        $current = getSetting($pdo, 'ai_enabled', '1');
        setSetting($pdo, 'ai_enabled', $current === '1' ? '0' : '1');
        $notice = "AI holati o'zgartirildi.";
    }

    if ($action === 'save_texts') {
        setSetting($pdo, 'welcome_message', $_POST['welcome_message'] ?? '');
        setSetting($pdo, 'system_prompt', $_POST['system_prompt'] ?? '');
        $notice = "Matnlar saqlandi.";
    }

    if ($action === 'broadcast') {
        $text = trim($_POST['broadcast_text'] ?? '');
        if ($text !== '') {
            $users = $pdo->query("SELECT chat_id FROM users WHERE is_blocked = 0")->fetchAll(PDO::FETCH_COLUMN);
            $sent = 0;
            foreach ($users as $uid) {
                tgSendMessage($config, (int) $uid, $text);
                $sent++;
                usleep(50000); // Telegram flood-limitidan saqlanish uchun kichik pauza
            }
            $notice = "Xabar {$sent} ta foydalanuvchiga yuborildi.";
        }
    }

    if ($action === 'toggle_block') {
        $uid = (int) ($_POST['chat_id'] ?? 0);
        $pdo->prepare("UPDATE users SET is_blocked = 1 - is_blocked WHERE chat_id = ?")->execute([$uid]);
        $notice = "Foydalanuvchi holati o'zgartirildi.";
    }

    if ($action === 'change_password') {
        $new = trim($_POST['new_password'] ?? '');
        if (strlen($new) >= 4) {
            setSetting($pdo, 'admin_password', $new);
            $notice = "Parol muvaffaqiyatli yangilandi.";
        } else {
            $notice = "Parol kamida 4 ta belgidan iborat bo'lishi kerak.";
        }
    }
}

$aiEnabled      = getSetting($pdo, 'ai_enabled', '1') === '1';
$welcomeMessage = getSetting($pdo, 'welcome_message');
$systemPrompt   = getSetting($pdo, 'system_prompt');
$userCount      = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$users          = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bot Admin Panel</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <h2>&#129302; Bot Admin Panel</h2>
        <a href="logout.php" class="logout">Chiqish</a>
    </div>

    <?php if ($notice): ?><div class="notice"><?= htmlspecialchars($notice) ?></div><?php endif; ?>

    <div class="cards">
        <div class="card">
            <h3>Foydalanuvchilar</h3>
            <p class="big"><?= (int) $userCount ?></p>
        </div>
        <div class="card">
            <h3>AI avto-javob</h3>
            <form method="post">
                <input type="hidden" name="action" value="toggle_ai">
                <button class="<?= $aiEnabled ? 'on' : 'off' ?>" type="submit">
                    <?= $aiEnabled ? "Yoqilgan &#9989;" : "O'chirilgan &#9940;" ?>
                </button>
            </form>
        </div>
    </div>

    <div class="section">
        <h3>Matnlar</h3>
        <form method="post">
            <input type="hidden" name="action" value="save_texts">
            <label>Xush kelibsiz xabari (/start bosilganda)</label>
            <textarea name="welcome_message" rows="3"><?= htmlspecialchars($welcomeMessage) ?></textarea>

            <label>AI uchun "system prompt" (botning xarakteri/vazifasi)</label>
            <textarea name="system_prompt" rows="4"><?= htmlspecialchars($systemPrompt) ?></textarea>

            <button type="submit">Saqlash</button>
        </form>
    </div>

    <div class="section">
        <h3>Barchaga xabar yuborish (Broadcast)</h3>
        <form method="post">
            <input type="hidden" name="action" value="broadcast">
            <textarea name="broadcast_text" rows="3" placeholder="Xabar matnini shu yerga yozing..."></textarea>
            <button type="submit">Yuborish</button>
        </form>
    </div>

    <div class="section">
        <h3>Foydalanuvchilar ro'yxati (oxirgi 200 ta)</h3>
        <div class="table-scroll">
        <table>
            <tr><th>Chat ID</th><th>Username</th><th>Ism</th><th>Sana</th><th>Holat</th><th></th></tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['chat_id'] ?></td>
                <td>@<?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['first_name']) ?></td>
                <td><?= htmlspecialchars($u['created_at']) ?></td>
                <td><?= $u['is_blocked'] ? "Bloklangan &#128683;" : "Faol &#9989;" ?></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="action" value="toggle_block">
                        <input type="hidden" name="chat_id" value="<?= (int) $u['chat_id'] ?>">
                        <button type="submit"><?= $u['is_blocked'] ? "Blokdan chiqarish" : "Bloklash" ?></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
    </div>

    <div class="section">
        <h3>Parolni o'zgartirish</h3>
        <form method="post">
            <input type="hidden" name="action" value="change_password">
            <input type="text" name="new_password" placeholder="Yangi parol">
            <button type="submit">O'zgartirish</button>
        </form>
    </div>
</div>
</body>
</html>
