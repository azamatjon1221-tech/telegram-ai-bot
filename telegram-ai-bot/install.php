<?php
require __DIR__ . '/db.php';
require __DIR__ . '/telegram.php';

$config = require __DIR__ . '/config.php';
$pdo = getDB($config);

echo "Ma'lumotlar bazasi tayyor.\n";

// Webhook URL manzilini CLI orqali (php install.php https://...)
// yoki brauzer orqali (install.php?url=https://...) olish
$webhookUrl = $argv[1] ?? ($_GET['url'] ?? null);

if (!$webhookUrl) {
    echo "Webhook URL berilmadi.\n";
    echo "Ishlatish (terminal orqali):\n";
    echo "  php install.php https://sizning-domeningiz.com/bot.php\n";
    echo "yoki brauzerda:\n";
    echo "  https://sizning-domeningiz.com/install.php?url=https://sizning-domeningiz.com/bot.php\n";
    exit;
}

$res = tgSetWebhook($config, $webhookUrl);

echo "Webhook o'rnatish natijasi:\n";
echo $res . "\n";
