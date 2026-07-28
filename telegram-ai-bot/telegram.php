<?php
function tgApiUrl(array $config, string $method): string {
    return "https://api.telegram.org/bot{$config['bot_token']}/{$method}";
}

function tgSendMessage(array $config, int $chatId, string $text, array $extra = []) {
    $params = array_merge([
        'chat_id'    => $chatId,
        'text'       => $text,
        'parse_mode' => 'HTML',
    ], $extra);

    $ch = curl_init(tgApiUrl($config, 'sendMessage'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($params),
        CURLOPT_TIMEOUT        => 15,
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}

function tgSendChatAction(array $config, int $chatId, string $action = 'typing') {
    $ch = curl_init(tgApiUrl($config, 'sendChatAction'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query(['chat_id' => $chatId, 'action' => $action]),
        CURLOPT_TIMEOUT        => 10,
    ]);
    curl_exec($ch);
    curl_close($ch);
}

function tgSetWebhook(array $config, string $url) {
    $ch = curl_init(tgApiUrl($config, 'setWebhook'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'url'          => $url,
            'secret_token' => $config['webhook_secret'],
        ]),
        CURLOPT_TIMEOUT => 15,
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}
