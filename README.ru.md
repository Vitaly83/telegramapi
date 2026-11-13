# Telegram Bot API для PHP

[English version](README.md)

PHP-клиент [Telegram Bot API](https://core.telegram.org/bots/api): все 193 методов и 425 типов
**Bot API 10.4** (November 9, 2026). Код сгенерирован по официальной документации.

## Требования

PHP 5.6 или новее с расширениями `curl` и `json`. В библиотеке есть вариант кода для каждой ветки PHP,
вариант для текущей версии PHP загружается автоматически (`src/version_loader.php`):

| PHP | Код | Возможности |
|-----|-----|-------------|
| 8.5 и новее | `src/php8` | типизированные свойства, `?type`, типы возврата, объединения типов, `mixed`, `static`, типизированные константы, `#[\Override]` |
| >= 7.4, < 8.5 | `src/php7` | типизированные свойства, `?type`, типы возврата |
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

## Что нового в Bot API 10.4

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

Все изменения: [Recent changes](https://core.telegram.org/bots/api#recent-changes).

## Лицензия

MIT, см. [LICENSE](LICENSE).
