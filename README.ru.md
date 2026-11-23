# Telegram Bot API для PHP

[English version](README.md)

PHP-клиент [Telegram Bot API](https://core.telegram.org/bots/api): все 194 методов и 426 типов
**Bot API 10.5** (November 22, 2026). Код сгенерирован по официальной документации.

## Требования

PHP 5.6 или новее с расширениями `curl` и `json`. В библиотеке есть вариант кода для каждой ветки PHP,
вариант для текущей версии PHP загружается автоматически (`src/version_loader.php`):

| PHP | Код | Возможности |
|-----|-----|-------------|
| 8.6 и новее | `src/php8` | типизированные свойства, `?type`, типы возврата, объединения типов, `mixed`, `static`, типизированные константы, `#[\Override]` |
| >= 7.4, < 8.6 | `src/php7` | типизированные свойства, `?type`, типы возврата |
| >= 5.6, < 7.4 | `src/php5` | типы в PHPDoc |

## Установка

```bash
composer require vitalyorbitsoft/telegramapi
```

## Использование

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Telegram\API;

$api = new API('123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11');

$me = $api->getMe();
echo $me->getUsername(), PHP_EOL;
```

Методы и их параметры называются так же, как в [документации](https://core.telegram.org/bots/api), типы — классы пространства имён
`Telegram\Type` с геттерами и сеттерами (`getText()`, `setText()`, `isIsBot()` / `isBot()`).

### Получение обновлений

```php
$offset = 0;
while (true) {
    foreach ($api->getUpdates($offset, 100, 30) as $update) {
        $offset = $update->getUpdateId() + 1;
        $message = $update->getMessage();
        if ($message !== null && $message->getText() !== null) {
            $api->sendMessage($message->getChat()->getId(), 'Вы написали: ' . $message->getText());
        }
    }
}
```

### Необязательные параметры и клавиатуры

В PHP 8 необязательные параметры передаются по имени:

```php
use Telegram\Type\InlineKeyboardButton;
use Telegram\Type\InlineKeyboardMarkup;

$keyboard = (new InlineKeyboardMarkup())->setInlineKeyboard([[
    (new InlineKeyboardButton())->setText('Да')->setCallbackData('yes'),
    (new InlineKeyboardButton())->setText('Нет')->setCallbackData('no'),
]]);

$api->sendMessage(chat_id: $chatId, text: '<b>Продолжить?</b>', parse_mode: API::PARSE_MODE_HTML, reply_markup: $keyboard);
```

В PHP 5 и 7 параметры позиционные, в порядке PHPDoc метода. Позиции параметров не меняются между версиями
библиотеки: новые параметры Bot API добавляются в конец.

### Файлы

```php
use Telegram\Type\InputFile;
use Telegram\Type\InputMediaPhoto;

$api->sendPhoto($chatId, new InputFile('/path/to/photo.jpg'));
$api->sendPhoto($chatId, 'AgACAgIAAxkBAAIB'); // file_id или URL

// Файлы внутри объектов загружаются через attach://
$api->sendMediaGroup($chatId, [
    (new InputMediaPhoto())->setMedia(new InputFile('/path/to/1.jpg'))->setCaption('Альбом'),
    (new InputMediaPhoto())->setMedia(new InputFile('/path/to/2.jpg')),
]);
```

### Ошибки

```php
use Telegram\Exception;

try {
    $api->sendMessage($chatId, 'Привет');
} catch (Exception $e) {
    if ($e->getRetryAfter() !== null) {
        sleep($e->getRetryAfter()); // 429 Too Many Requests
    } elseif ($e->getMigrateToChatId() !== null) {
        $chatId = $e->getMigrateToChatId(); // группа стала супергруппой
    } else {
        error_log($e->getMessage()); // токен бота в сообщениях скрыт
    }
}
```

### Настройки

```php
$api->setApiUrl('http://localhost:8081/bot%s/%s'); // локальный сервер Bot API
$api->setTimeout(10);
$api->setProxy('127.0.0.1:1080')->setProxyType(CURLPROXY_SOCKS5);

// Полученные данные проверяются мягко: недостающее обязательное поле равно null, все данные есть в getRawData().
// Исключения при недостающих обязательных полях:
\Telegram\Type\Generic::setStrictData(true);
```

## Что нового в Bot API 10.5

- Added the method setMySettings, allowing bots to change their settings, including inline mode settings, privacy mode, the ability to be added to groups, forum topic mode in private chats, and the mode of receiving callback queries.
- Added the ability to receive callback queries from buttons in messages sent by the bot with the field inline\_message\_id instead of the field message in the class CallbackQuery, depending on the parameter callback\_query\_mode of the method setMySettings.
- Added the ability for bots to show the list of topics in a sidebar in private chats with the bot using the parameter has\_topic\_sidebar of the method setMySettings.
- Split out the class BotFullInfo from the class User and changed the return type of the method getMe to BotFullInfo. The fields that were returned only in getMe were removed from the class User.
- Added the field active\_usernames to the class BotFullInfo, allowing the bot to get the list of all its active usernames.
- Added the field inline\_query\_placeholder to the class BotFullInfo, allowing the bot to get its placeholder for inline queries.
- Added the field needs\_inline\_query\_location to the class BotFullInfo, allowing the bot to check whether it requests the location of the user with every inline query.
- Added the field has\_topic\_sidebar to the class BotFullInfo, allowing the bot to check whether topics in private chats with the bot are shown in a sidebar.
- Added the ability for bot owners to invite up to 10 users at once to private chats with the bot by pressing the link https://t.me/botinvite/&lt;bot\_username&gt;. The bot can send messages to the invited users.
- Added the field inviter to the class WriteAccessAllowed for service messages about users invited to the private chat with the bot by the owner of the bot.
- Replaced the field text with the field blocks in the classes RichBlockExpandableBlockQuotation and InputRichBlockExpandableBlockQuotation, allowing expandable block quotations to contain arbitrary blocks.

Все изменения: [Recent changes](https://core.telegram.org/bots/api#recent-changes).

## Лицензия

MIT, см. [LICENSE](LICENSE).
