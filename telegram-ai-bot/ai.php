<?php
function getAIResponse(array $config, PDO $pdo, string $userMessage): string {
    $systemPrompt = getSetting($pdo, 'system_prompt', "Siz foydali yordamchisiz.");

    $payload = [
        'model' => $config['ai']['model'],
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user',   'content' => $userMessage],
        ],
        'max_tokens' => 800,
    ];

    $ch = curl_init($config['ai']['api_url']);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $config['ai']['api_key'],
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT    => 30,
    ]);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return "Kechirasiz, AI xizmatiga ulanishda xatolik yuz berdi. Birozdan so'ng qayta urinib ko'ring.";
    }

    $data = json_decode($response, true);

    if (isset($data['choices'][0]['message']['content'])) {
        return trim($data['choices'][0]['message']['content']);
    }
    if (isset($data['error']['message'])) {
        return "AI xizmatidan xato qaytdi: " . $data['error']['message'];
    }
    return "Kechirasiz, hozircha javob berib bo'lmadi.";
}
