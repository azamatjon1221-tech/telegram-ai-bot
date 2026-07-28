<?php
// ============================================
//   BOT SOZLAMALARI — shu yerni to'ldiring
// ============================================
return [
    // BotFather'dan olingan token (masalan: 123456789:AAH...)
    'bot_token'      => 8621234841:AAG5ddOIlWRAn_mcOpYQHNyPeiDIE2JAEYE',

    // Sizning Telegram foydalanuvchi ID raqamingiz (admin).
    // ID ni bilish uchun Telegram'da @userinfobot ga /start yozing.
    // Bir nechta admin bo'lishi mumkin: [111111, 222222]
    'admin_ids'      => [1161696212],

    // Admin panelga kirish uchun boshlang'ich parol
    // (keyinchalik admin panel ichidan o'zgartirasiz)
    'admin_password' => '1221',

    // Webhook xavfsizligi uchun maxfiy so'z.
    // O'zingiz istalgan uzun va murakkab so'z/raqam qo'ying.
    'webhook_secret' => 'aza1221aza',

    // Ma'lumotlar bazasi fayli (SQLite, alohida server kerak emas)
    'db_path' => __DIR__ . '/database.sqlite',

    // ============================================
    //   SUN'IY INTELLEKT (AI) SOZLAMALARI
    // ============================================
    // Bu yerga OpenAI yoki OpenAI bilan mos (compatible) API kiritiladi
    // (masalan: OpenAI, OpenRouter, DeepSeek, Groq va h.k.)
    'ai' => [
        'api_url' => 'https://api.openai.com/v1/chat/completions',
        'api_key' => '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',
        'model'   => 'gpt-4o-mini',
    ],
];
