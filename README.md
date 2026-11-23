# Telegram Bot API for PHP

[Русская версия](README.ru.md)

PHP client of the [Telegram Bot API](https://core.telegram.org/bots/api): all 194 methods and 426 types
of **Bot API 10.5** (November 22, 2026). The code is generated from the official documentation.

## Requirements

PHP 5.6 or newer with the `curl` and `json` extensions. The library contains a variant of the code for every PHP
branch, the variant for the current PHP version is loaded automatically (`src/version_loader.php`):

| PHP | Code | Features |
|-----|------|----------|
| 8.6 and newer | `src/php8` | typed properties, nullable and return types, union types, `mixed`, `static`, typed class constants, `#[\Override]` |
| >= 7.4, < 8.6 | `src/php7` | typed properties, nullable and return types |
| >= 5.6, < 7.4 | `src/php5` | types in PHPDoc |

## Installation

```bash
composer require vitalyorbitsoft/telegramapi
```

## Usage

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use Telegram\API;

$api = new API('123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11');

$me = $api->getMe();
echo $me->getUsername(), PHP_EOL;
```

Methods and their params have the same names as in the [documentation](https://core.telegram.org/bots/api), types are classes
of the `Telegram\Type` namespace with getters and setters (`getText()`, `setText()`, `isIsBot()` / `isBot()`).

### Receiving updates

```php
$offset = 0;
while (true) {
    foreach ($api->getUpdates($offset, 100, 30) as $update) {
        $offset = $update->getUpdateId() + 1;
        $message = $update->getMessage();
        if ($message !== null && $message->getText() !== null) {
            $api->sendMessage($message->getChat()->getId(), 'You wrote: ' . $message->getText());
        }
    }
}
```

### Optional params and keyboards

On PHP 8 optional params are passed by name:

```php
use Telegram\Type\InlineKeyboardButton;
use Telegram\Type\InlineKeyboardMarkup;

$keyboard = (new InlineKeyboardMarkup())->setInlineKeyboard([[
    (new InlineKeyboardButton())->setText('Yes')->setCallbackData('yes'),
    (new InlineKeyboardButton())->setText('No')->setCallbackData('no'),
]]);

$api->sendMessage(chat_id: $chatId, text: '<b>Continue?</b>', parse_mode: API::PARSE_MODE_HTML, reply_markup: $keyboard);
```

On PHP 5 and 7 params are positional, in the order of the method's PHPDoc. Positions of params don't change
between versions of the library: new params of the Bot API are added to the end.

### Files

```php
use Telegram\Type\InputFile;
use Telegram\Type\InputMediaPhoto;

$api->sendPhoto($chatId, new InputFile('/path/to/photo.jpg'));
$api->sendPhoto($chatId, 'AgACAgIAAxkBAAIB'); // file_id or URL

// Files inside objects are uploaded as attach://
$api->sendMediaGroup($chatId, [
    (new InputMediaPhoto())->setMedia(new InputFile('/path/to/1.jpg'))->setCaption('Album'),
    (new InputMediaPhoto())->setMedia(new InputFile('/path/to/2.jpg')),
]);
```

### Errors

```php
use Telegram\Exception;

try {
    $api->sendMessage($chatId, 'Hello');
} catch (Exception $e) {
    if ($e->getRetryAfter() !== null) {
        sleep($e->getRetryAfter()); // 429 Too Many Requests
    } elseif ($e->getMigrateToChatId() !== null) {
        $chatId = $e->getMigrateToChatId(); // the group became a supergroup
    } else {
        error_log($e->getMessage()); // the bot token is masked in messages
    }
}
```

### Settings

```php
$api->setApiUrl('http://localhost:8081/bot%s/%s'); // a local Bot API server
$api->setTimeout(10);
$api->setProxy('127.0.0.1:1080')->setProxyType(CURLPROXY_SOCKS5);

// Received data is checked softly: a missing required field is null, all data is in getRawData().
// Exceptions for missing required fields:
\Telegram\Type\Generic::setStrictData(true);
```

## What's new in Bot API 10.5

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

All changes: [Recent changes](https://core.telegram.org/bots/api#recent-changes).

## License

MIT, see [LICENSE](LICENSE).
