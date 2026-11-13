# Telegram Bot API for PHP

[Русская версия](README.ru.md)

PHP client of the [Telegram Bot API](https://core.telegram.org/bots/api): all 193 methods and 425 types
of **Bot API 10.4** (November 9, 2026). The code is generated from the official documentation.

## Requirements

PHP 5.6 or newer with the `curl` and `json` extensions. The library contains a variant of the code for every PHP
branch, the variant for the current PHP version is loaded automatically (`src/version_loader.php`):

| PHP | Code | Features |
|-----|------|----------|
| 8.5 and newer | `src/php8` | typed properties, nullable and return types, union types, `mixed`, `static`, typed class constants, `#[\Override]` |
| >= 7.4, < 8.5 | `src/php7` | typed properties, nullable and return types |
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

## What's new in Bot API 10.4

- Added the class Widget and the field widget to the classes Message and ExternalReplyInfo for messages with HTML widgets.
- Added the method sendWidget, allowing bots to send messages with HTML widgets. Currently, in the production environment, widgets can be sent only to private chats, and sent widgets automatically have protected content and therefore can't be forwarded.
- Added the method sendSharedWidget, allowing bots to send again shared widgets created by the bot.
- Added the class WidgetQuery and the field widget\_query to the class Update for queries sent to the bot by widgets in messages sent by the bot or via the bot.
- Added the class SharedWidgetQuery and the field shared\_widget\_query to the class Update for queries sent to the bot from forwarded messages with shared widgets.
- Added the classes WidgetQueryType, WidgetQueryTypeData, WidgetQueryTypeSignData, WidgetQueryTypeSentTransaction and WidgetQueryWallet, describing the type of a query from a widget. A query can contain data for the bot together with the TON wallet card of the user, data signed by a TON wallet of the user, or a notification about a transaction sent from a TON wallet of the user.
- Added the method answerWidgetQuery, allowing bots to answer queries from widgets.
- Added the method editMessageWidgetData, allowing bots to change data of a widget in a message.
- Added the method editSharedWidgetData, allowing bots to change public data of a shared widget.
- Added the classes InputWidgetMessageContent and InputSharedWidgetMessageContent, allowing bots to send widgets in response to inline queries. Currently, widgets can't be sent in response to inline queries in the production environment.
- Widget messages can't be copied using the methods copyMessage and copyMessages.
- The right can\_send\_other\_messages in the classes ChatPermissions and ChatMemberRestricted now also allows sending widgets.
- Allowed bots to send ephemeral replies to callback queries in any chat except channel direct messages chats by specifying callback\_query\_id without receiver\_user\_id in the parameter ephemeral\_message\_parameters of the methods sendMessage, sendRichMessage, sendAnimation, sendAudio, sendContact, sendDocument, sendLivePhoto, sendLocation, sendPhoto, sendSticker, sendVenue, sendVideo, sendVideoNote and sendVoice.
- The field receiver\_user\_id of the class EphemeralMessageParameters and the parameter chat\_id of the mentioned methods are optional now.
- Added the field rich\_texts to the class TextQuote for quotes chosen from a RichMessage.
- Added the field quote\_rich\_texts to the class ReplyParameters, allowing bots to quote rich messages.
- Added the classes TonWalletCard, TonWalletCardSticker, TonNft and TonNftAttribute, and the field ton\_wallet\_card to the class ChatFullInfo.
- Added the class TonWalletTransfer and the field ton\_wallet\_transfer to the class Message for service messages about transfers with a TON wallet.
- Renamed the class StoryAreaPosition to AreaPosition, because it is now also used to describe the position of stickers on TON wallet cards.
- Added the classes ChatShareTheme, ChatShareThemeEmoji and ChatShareThemeUniqueGift, and the field share\_theme to the class ChatFullInfo, describing the theme of the screen for sharing a link to a user or a chat.
- Added the classes EmojiType, EmojiTypeEmoji and EmojiTypeCustomEmoji.
- Added the classes ChatShareThemeBackdrop and ChatShareThemeBackdrops and the method getChatShareThemeBackdrops.
- Added the method getUniqueGift, allowing bots to get information about a unique gift by its name.
- Added the method deleteBusinessAccountGift, allowing bots to delete regular gifts owned by a managed business account without receiving Telegram Stars for them.
- Allowed users with a Telegram Premium subscription to assign secondary usernames ending with “agent”, “ai”, “app”, “game”, or “gay” to up to 2 owned bots. Such usernames can be suggested in the field suggested\_username of the class KeyboardButtonRequestManagedBot.
- Added the class RichTextTonAddress representing an address in the TON blockchain in a RichMessage.
- Added the type “ton\_address” to the class MessageEntity for addresses in the TON blockchain.
- Added the type “bank\_card\_number” to the class MessageEntity for bank card numbers.
- Added the parameters custom\_description\_parse\_mode and custom\_description\_entities to the methods verifyUser and verifyChat.
- Added the class PaidMessagesWaived and the field paid\_messages\_waived to the class Message for service messages about the sender using a link which allows sending messages without paying Telegram Stars.
- Added the ability to create links to topics in private chats with the bot in the format https://t.me/&lt;bot\_username&gt;/&lt;message\_thread\_id&gt;. Such a link opens the topic only for the user in the private chat with whom the topic exists.

All changes: [Recent changes](https://core.telegram.org/bots/api#recent-changes).

## License

MIT, see [LICENSE](LICENSE).
