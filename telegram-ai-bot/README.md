# Telegram AI Bot (PHP)

Bu tayyor PHP loyihasi orqali o'z Telegram profilingizga (ya'ni o'zingiz BotFather orqali yaratgan botga) ulanadigan, sun'iy intellekt asosida avtomatik javob beradigan va admin panelga ega bot yarata olasiz.

## Nima ishlaydi?
- **Har qanday odam** botga yozganda, u avtomatik ravishda AI orqali javob oladi (siz belgilagan "shaxsiyat"/system prompt asosida).
- **Admin panel** orqali: AI'ni yoqib/o'chirish, xush kelibsiz xabarini o'zgartirish, botning "xarakterini" (system prompt) tahrirlash, barcha foydalanuvchilarga xabar yuborish (broadcast), foydalanuvchilarni bloklash/blokdan chiqarish, parolni o'zgartirish mumkin.
- Bitta bot allaqachon **cheksiz odam** foydalanishi uchun ochiq — Telegram botlari tabiatan shunday ishlaydi. Botingizning username'ini (masalan @SizningBotingiz) istalgan odamga bering, ular /start bosishi bilan foydalanishni boshlaydi.

## Nimalar kerak bo'ladi?
1. **Hosting** — PHP 7.4+ va HTTPS (SSL) qo'llab-quvvatlaydigan istalgan hosting (masalan: oddiy shared hosting, VPS, yoki Hostinger/000webhost kabi xizmatlar). Telegram webhook faqat **https://** manzillar bilan ishlaydi.
2. **Bot tokeni** — Telegram'da @BotFather ga yozib, `/newbot` orqali yangi bot yarating, u sizga token beradi.
3. **AI API kaliti** — masalan OpenAI (https://platform.openai.com) dan `api_key` oling. Xohlasangiz OpenAI bilan mos boshqa xizmatlardan ham foydalanishingiz mumkin (OpenRouter, DeepSeek, Groq va h.k.) — ularning `api_url` va `model` nomini `config.php` ichiga yozasiz.
4. Sizning Telegram **user ID** raqamingiz — buni bilish uchun Telegram'da @userinfobot ga `/start` yozing.

## O'rnatish qadamlari

### 1. Fayllarni hostingga yuklash
`telegram-ai-bot` papkasidagi barcha fayllarni hostingingizning ochiq papkasiga (masalan `public_html`) yuklang.

### 2. `config.php` faylini to'ldirish
Faylni oching va quyidagilarni o'zgartiring:
- `bot_token` — BotFather bergan token
- `admin_ids` — sizning Telegram ID raqamingiz (massiv ichida, bir nechta admin bo'lishi mumkin)
- `admin_password` — admin panelga kirish uchun boshlang'ich parol
- `webhook_secret` — o'zingiz o'ylab topgan uzun maxfiy so'z
- `ai.api_key`, `ai.api_url`, `ai.model` — AI xizmati ma'lumotlari

### 3. `database.sqlite` uchun ruxsat
Hosting papkangizga yozish huquqi (chmod 755 yoki 775) berilganiga ishonch hosil qiling, chunki SQLite fayli avtomatik shu yerda yaratiladi.

### 4. Webhookni sozlash
Brauzeringizda quyidagi manzilga kiring (domeningizni almashtiring):

```
https://sizning-domeningiz.com/install.php?url=https://sizning-domeningiz.com/bot.php
```

Yoki agar serveringizda terminal (SSH) mavjud bo'lsa:

```bash
php install.php https://sizning-domeningiz.com/bot.php
```

Muvaffaqiyatli bo'lsa, javobda `"ok":true` ko'rinadi.

### 5. Botni sinab ko'rish
Telegram'da botingizni oching va `/start` bosing — xush kelibsiz xabari kelishi kerak. Keyin istalgan savol yozing — AI javob berishi kerak.

### 6. Admin panelga kirish
Brauzerda oching:
```
https://sizning-domeningiz.com/admin/
```
`config.php`da bergan parolingiz bilan kiring. **Kirishingiz bilanoq parolni yangilang** (pastdagi "Parolni o'zgartirish" bo'limidan).

## Botni boshqa odamlarga berish
Bot allaqachon barcha uchun ochiq — shunchaki botingizning Telegram username'ini (masalan `@mening_ai_botim`) do'stlaringizga yoki mijozlaringizga yuboring. Har bir kishi bilan yozishmalar alohida saqlanadi, admin panelda esa barcha foydalanuvchilar ro'yxatini ko'rasiz.

Agar boshqa odamlarga **butunlay o'zining alohida boti** (o'z tokeni, o'z sozlamalari bilan) kerak bo'lsa, shu loyihani boshqa papkaga nusxalab, ularning tokeni va parolini `config.php`ga kiritib, alohida `install.php` orqali webhook sozlab berishingiz kifoya.

## Fayllar tuzilishi
```
telegram-ai-bot/
├── config.php        <- asosiy sozlamalar (token, parol, AI kaliti)
├── db.php             <- ma'lumotlar bazasi funksiyalari
├── telegram.php       <- Telegram API bilan ishlash
├── ai.php             <- AI xizmati bilan ishlash
├── bot.php            <- webhook (Telegram xabarlarni shu yerga yuboradi)
├── install.php        <- bazani yaratish + webhookni sozlash
├── database.sqlite    <- avtomatik yaratiladigan baza (dastlab yo'q)
└── admin/
    ├── login.php      <- kirish sahifasi
    ├── index.php      <- boshqaruv paneli
    ├── logout.php
    └── style.css
```

## Xavfsizlik bo'yicha maslahatlar
- `admin_password`ni albatta murakkab parolga o'zgartiring.
- `webhook_secret`ni hech kimga bermang.
- `config.php` faylini hech qachon ochiq (public) linkda ko'rsatmang — u allaqachon PHP fayli bo'lgani uchun brauzerda ochilganda ijro etiladi, lekin baribir tokenlaringizni ehtiyot bilan saqlang va reponi ochiq joyga (masalan ommaviy GitHub) qo'ymang.
- AI API kalitingiz uchun oylik limit/byudjet qo'yishni unutmang, chunki bot qancha ko'p ishlatilsa, xarajat shuncha oshadi.
