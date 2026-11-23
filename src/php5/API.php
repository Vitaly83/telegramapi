<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2026 Vitaly Khatlamadzhiyan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */

namespace Telegram;

use CURLFile;
use stdClass;
use Telegram\Type\AcceptedGiftTypes;
use Telegram\Type\BotAccessSettings;
use Telegram\Type\BotCommand;
use Telegram\Type\BotCommandScope;
use Telegram\Type\BotDescription;
use Telegram\Type\BotFullInfo;
use Telegram\Type\BotName;
use Telegram\Type\BotShortDescription;
use Telegram\Type\BusinessConnection;
use Telegram\Type\ChatAdministratorRights;
use Telegram\Type\ChatFullInfo;
use Telegram\Type\ChatInviteLink;
use Telegram\Type\ChatMember;
use Telegram\Type\ChatPermissions;
use Telegram\Type\ChatShareThemeBackdrops;
use Telegram\Type\EphemeralMessageParameters;
use Telegram\Type\File;
use Telegram\Type\ForceReply;
use Telegram\Type\ForumTopic;
use Telegram\Type\GameHighScore;
use Telegram\Type\Generic;
use Telegram\Type\Gifts;
use Telegram\Type\InlineKeyboardMarkup;
use Telegram\Type\InlineQueryResult;
use Telegram\Type\InlineQueryResultsButton;
use Telegram\Type\InputChecklist;
use Telegram\Type\InputFile;
use Telegram\Type\InputMedia;
use Telegram\Type\InputMediaAudio;
use Telegram\Type\InputMediaDocument;
use Telegram\Type\InputMediaLivePhoto;
use Telegram\Type\InputMediaPhoto;
use Telegram\Type\InputMediaVideo;
use Telegram\Type\InputPaidMedia;
use Telegram\Type\InputPollMedia;
use Telegram\Type\InputPollOption;
use Telegram\Type\InputProfilePhoto;
use Telegram\Type\InputRichMessage;
use Telegram\Type\InputSticker;
use Telegram\Type\InputStoryContent;
use Telegram\Type\KeyboardButton;
use Telegram\Type\LabeledPrice;
use Telegram\Type\LinkPreviewOptions;
use Telegram\Type\MaskPosition;
use Telegram\Type\MenuButton;
use Telegram\Type\Message;
use Telegram\Type\MessageEntity;
use Telegram\Type\MessageId;
use Telegram\Type\OwnedGifts;
use Telegram\Type\PassportElementError;
use Telegram\Type\Poll;
use Telegram\Type\PreparedInlineMessage;
use Telegram\Type\PreparedKeyboardButton;
use Telegram\Type\ReactionType;
use Telegram\Type\ReplyKeyboardMarkup;
use Telegram\Type\ReplyKeyboardRemove;
use Telegram\Type\ReplyParameters;
use Telegram\Type\SentGuestMessage;
use Telegram\Type\SentWebAppMessage;
use Telegram\Type\ShippingOption;
use Telegram\Type\StarAmount;
use Telegram\Type\StarTransactions;
use Telegram\Type\Sticker;
use Telegram\Type\StickerSet;
use Telegram\Type\Story;
use Telegram\Type\StoryArea;
use Telegram\Type\SuggestedPostParameters;
use Telegram\Type\UniqueGift;
use Telegram\Type\Update;
use Telegram\Type\UserChatBoosts;
use Telegram\Type\UserProfileAudios;
use Telegram\Type\UserProfilePhotos;
use Telegram\Type\WebhookInfo;

/**
 * The Bot API is an HTTP-based interface created for developers keen on building bots for Telegram. To learn how to
 * create and set up a bot, please consult our Introduction to Bots and Bot FAQ.
 *
 * Bot API 10.5 (November 22, 2026)
 *
 * @see     https://core.telegram.org/bots/api
 * @see     https://core.telegram.org/bots
 * @see     https://core.telegram.org/bots/faq
 * @package Telegram
 */
class API
{
    /**
     * Bot API version
     */
    const API_VERSION = '10.5';

    /**
     * Bot API version date
     */
    const API_DATE = 'November 22, 2026';

    /**
     * API calls URL: sprintf() format with bot token and method name
     */
    const TELEGRAM_URL = 'https://api.telegram.org/bot%s/%s';

    /**
     * API methods params default value
     */
    const DEFAULT_OPTIONAL_VALUE = null;

    /**
     * Parse modes
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     */
    /*
        *bold \*text*
        _italic \*text_
        __underline__
        ~strikethrough~
        ||spoiler||
        *bold _italic bold ~italic bold strikethrough ||italic bold strikethrough spoiler||~ __underline italic bold___ bold*
        [inline URL](http://www.example.com/)
        [inline mention of a user](tg://user?id=123456789)
        ![](tg://emoji?id=5368324170671202286)
        ![22:45 tomorrow](tg://time?unix=1647531900&format=wDT)
        ![22:45 tomorrow](tg://time?unix=1647531900&format=t)
        ![22:45 tomorrow](tg://time?unix=1647531900&format=r)
        ![22:45 tomorrow](tg://time?unix=1647531900)
        `inline fixed-width code`
        ```
        pre-formatted fixed-width code block
        ```
        ```python
        pre-formatted fixed-width code block written in the Python programming language
        ```
        >Block quotation started
        >Block quotation continued
        >Block quotation continued
        >Block quotation continued
        >The last line of the block quotation
        **>The expandable block quotation started right after the previous block quotation
        >It is separated from the previous block quotation by an empty bold entity
        >Expandable block quotation continued
        >Hidden by default part of the expandable block quotation started
        >Expandable block quotation continued
        >The last line of the expandable block quotation with the expandability mark||


        Please note:

        Any character with code between 1 and 126 inclusively can be escaped anywhere with a preceding '\' character, in
            which case it is treated as an ordinary character and not a part of the markup. This implies that '\' character
            usually must be escaped with a preceding '\' character.
        Inside pre and code entities, all '`' and '\' characters must be escaped with a preceding '\' character.
        Inside the (...) part of the inline link and custom emoji definition, all ')' and '\' must be escaped with a
            preceding '\' character.
        In all other places characters '_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}',
            '.', '!' must be escaped with the preceding character '\'.
        In case of ambiguity between italic and underline entities __ is always greedily treated from left to right as
            beginning or end of an underline entity, so instead of ___italic underline___ use ___italic underline_**__,
            adding an empty bold entity as a separator.
        A valid emoji must be provided as an alternative value for the custom emoji. The emoji will be shown instead of
            the custom emoji in places where a custom emoji cannot be displayed (e.g., system notifications) or if the
            message is forwarded by a non-premium user. It is recommended to use the emoji from the emoji field of the
            custom emoji sticker.
        Custom emoji entities can only be used by bots that purchased additional usernames on Fragment or in the
            messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram
            Premium subscription.
        See date-time entity formatting for more details about supported date-time formats.
     */
    const PARSE_MODE_MARKDOWN_V2 = 'MarkdownV2';
    /*
        <b>bold</b>, <strong>bold</strong>
        <i>italic</i>, <em>italic</em>
        <u>underline</u>, <ins>underline</ins>
        <s>strikethrough</s>, <strike>strikethrough</strike>, <del>strikethrough</del>
        <span class="tg-spoiler">spoiler</span>, <tg-spoiler>spoiler</tg-spoiler>
        <b>bold <i>italic bold <s>italic bold strikethrough <span class="tg-spoiler">italic bold strikethrough spoiler</span></s> <u>underline italic bold</u></i> bold</b>
        <a href="http://www.example.com/">inline URL</a>
        <a href="tg://user?id=123456789">inline mention of a user</a>
        <tg-emoji emoji-id="5368324170671202286"></tg-emoji>
        <tg-time unix="1647531900" format="wDT">22:45 tomorrow</tg-time>
        <tg-time unix="1647531900" format="t">22:45 tomorrow</tg-time>
        <tg-time unix="1647531900" format="r">22:45 tomorrow</tg-time>
        <tg-time unix="1647531900">22:45 tomorrow</tg-time>
        <code>inline fixed-width code</code>
        <pre>pre-formatted fixed-width code block</pre>
        <pre><code class="language-python">pre-formatted fixed-width code block written in the Python programming language</code></pre>
        <blockquote>Block quotation started
        Block quotation continued
        The last line of the block quotation</blockquote>
        <blockquote expandable>Expandable block quotation started
        Expandable block quotation continued
        Expandable block quotation continued
        Hidden by default part of the block quotation started
        Expandable block quotation continued
        The last line of the block quotation</blockquote>


        Please note:

        Only the tags mentioned above are currently supported.
        All <, > and & symbols that are not a part of a tag or an HTML entity must be replaced with the corresponding
            HTML entities (< with &lt;, > with &gt; and & with &amp;).
        All numerical HTML entities are supported.
        The API currently supports only the following named HTML entities: &lt;, &gt;, &amp; and &quot;.
        Use nested pre and code tags, to define programming language for pre entity.
        Programming language can't be specified for standalone code tags.
        A valid emoji must be used as the content of the tg-emoji tag. The emoji will be shown instead of the custom
            emoji in places where a custom emoji cannot be displayed (e.g., system notifications) or if the message is
            forwarded by a non-premium user. It is recommended to use the emoji from the emoji field of the custom emoji
            sticker.
        Custom emoji entities can only be used by bots that purchased additional usernames on Fragment or in the
            messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram
            Premium subscription.
        See date-time entity formatting for more details about supported date-time formats.
     */
    const PARSE_MODE_HTML        = 'HTML';
    /*
        *bold text*
        _italic text_
        [inline URL](http://www.example.com/)
        [inline mention of a user](tg://user?id=123456789)
        `inline fixed-width code`
        ```
        pre-formatted fixed-width code block
        ```
        ```python
        pre-formatted fixed-width code block written in the Python programming language
        ```


        Please note:

        Entities must not be nested, use parse mode MarkdownV2 instead.
        There is no way to specify “underline”, “strikethrough”, “spoiler”, “blockquote”, “expandable_blockquote”,
            “custom_emoji”, and “date_time” entities, use parse mode MarkdownV2 instead.
        To escape characters '_', '*', '`', '[' outside of an entity, prepend the character '\' before them.
        Escaping inside entities is not allowed, so entity must be closed first and reopened again: use _snake_\__case_
            for italic snake_case and *2*\**2=4* for bold 2*2=4.
     */
    const PARSE_MODE_MARKDOWN    = 'Markdown';

    /**
     * @var API|null
     */
    private static $instance = null;

    /**
     * Telegram Bot token key
     *
     * @var string|null
     */
    protected $bot_token = null;

    /**
     * Response as string
     *
     * @var string|false|null
     */
    protected $raw_response = null;

    /**
     * Debug telegram id
     *
     * @var integer|string|null
     */
    protected $debug_id = null;

    /**
     * Proxy type
     *
     * @var integer
     */
    protected $proxy_type = CURLPROXY_HTTP;

    /**
     * Proxy settings
     *
     * @var string|null
     */
    protected $proxy = null;

    /**
     * Request timeout in seconds (the long polling timeout of getUpdates is added)
     *
     * @var integer
     */
    protected $timeout = 5;

    /**
     * API calls URL (sprintf() format with bot token and method name), e.g. of a local Bot API server
     *
     * @see https://core.telegram.org/bots/api#using-a-local-bot-api-server
     *
     * @var string
     */
    protected $api_url = self::TELEGRAM_URL;

    /**
     * cURL handle: it is reused by requests to keep the connection (no new TLS handshake for every request)
     *
     * @var resource|\CurlHandle|null
     */
    private $curl = null;

    /**
     * API constructor.
     *
     * @param string|null $bot_token
     */
    public function __construct($bot_token = null)
    {
        $this->bot_token = $bot_token;
    }

    /**
     * A copy uses its own connection
     */
    public function __clone()
    {
        $this->curl = null;
    }

    /**
     * Close the connection
     */
    public function __destruct()
    {
        if ($this->curl !== null && PHP_VERSION_ID < 80000) {
            // No effect since PHP 8.0, deprecated since PHP 8.5
            curl_close($this->curl);
        }
    }

    /**
     * @return string|null
     */
    public function getBotToken()
    {
        return $this->bot_token;
    }

    /**
     * @param string|null $bot_token
     *
     * @return $this
     */
    public function setBotToken($bot_token)
    {
        $this->bot_token = $bot_token;

        return $this;
    }

    /**
     * @return string|false|null
     */
    public function getRawResponse()
    {
        return $this->raw_response;
    }

    /**
     * @param string|false|null $raw_response
     *
     * @return $this
     */
    public function setRawResponse($raw_response)
    {
        $this->raw_response = $raw_response;

        return $this;
    }

    /**
     * @return integer|string|null
     */
    public function getDebugId()
    {
        return $this->debug_id;
    }

    /**
     * @param integer|string|null $debug_id
     *
     * @return $this
     */
    public function setDebugId($debug_id)
    {
        $this->debug_id = $debug_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getProxyType()
    {
        return $this->proxy_type;
    }

    /**
     * @param integer $proxy_type
     *
     * @return $this
     */
    public function setProxyType($proxy_type)
    {
        $this->proxy_type = $proxy_type;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getProxy()
    {
        return $this->proxy;
    }

    /**
     * @param string|null $proxy
     *
     * @return $this
     */
    public function setProxy($proxy)
    {
        $this->proxy = $proxy;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTimeout()
    {
        return $this->timeout;
    }

    /**
     * @param integer $timeout
     *
     * @return $this
     */
    public function setTimeout($timeout)
    {
        $this->timeout = (int)$timeout;

        return $this;
    }

    /**
     * @return string
     */
    public function getApiUrl()
    {
        return $this->api_url;
    }

    /**
     * @param string $api_url sprintf() format with bot token and method name: "http://localhost:8081/bot%s/%s"
     *
     * @return $this
     */
    public function setApiUrl($api_url)
    {
        $this->api_url = $api_url;

        return $this;
    }

    /**
     * @return API
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new API();
        }
        return self::$instance;
    }

    /**
     * Request to the API
     *
     * @param string $method
     * @param array  $params
     *
     * @return mixed
     * @throws Exception
     */
    private function request($method, array $params = [])
    {
        if ($this->bot_token === null) {
            throw new Exception('Bot token is not set');
        }
        $timeout = $this->timeout + (isset($params['timeout']) ? max(0, (int)$params['timeout']) : 0);
        if ($this->curl === null) {
            $this->curl = curl_init();
        } else {
            // Options are reset, the connection is kept
            curl_reset($this->curl);
        }
        $ch = $this->curl;
        curl_setopt_array($ch, array(
            CURLOPT_URL            => sprintf($this->api_url, $this->bot_token, $method),
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_ENCODING       => '',
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HEADER         => false,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $params,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
        ));
        if ($this->proxy !== null) {
            curl_setopt($ch, CURLOPT_PROXYTYPE, $this->proxy_type);
            curl_setopt($ch, CURLOPT_PROXY, $this->proxy);
        }
        $this->raw_response = curl_exec($ch);
        if ($this->raw_response === false) {
            $info = [
                'http_code' => curl_errno($ch),
                'error'     => curl_error($ch),
            ];
        } else {
            // Without URLs: they contain the bot token
            $info = array_diff_key(curl_getinfo($ch), ['url' => 0, 'redirect_url' => 0, 'primary_ip' => 0, 'local_ip' => 0]);
        }
        $json = is_string($this->raw_response) ? @json_decode($this->raw_response) : null;
        if (!$json instanceof stdClass || !isset($json->ok) || $json->ok !== true || !property_exists($json, 'result')) {
            if (isset($json->description)) {
                throw new Exception($this->maskToken(sprintf(
                    "[Code %d]: %s\nRequest: %s\nResponse: %s",
                    isset($json->error_code) ? $json->error_code : 0,
                    $json->description,
                    json_encode($params),
                    $this->raw_response
                )), isset($json->error_code) ? $json->error_code : 0, $params, $json);
            }
            $code = isset($json->error_code) ? $json->error_code : $info['http_code'];
            throw new Exception($this->maskToken(sprintf(
                "Unexpected response (%d): %s\ncURL info: %s, body: %s",
                $code,
                $this->raw_response,
                json_encode($info),
                json_encode($params)
            )), $code, $params, $json instanceof stdClass ? $json : $info);
        }
        return $json->result;
    }

    /**
     * The bot token is replaced in texts of errors: they get into logs
     *
     * @param string $text
     *
     * @return string
     */
    private function maskToken($text)
    {
        if ($this->bot_token === null || $this->bot_token === '') {
            return $text;
        }

        return str_replace([$this->bot_token, rawurlencode($this->bot_token)], '***', $text);
    }

    /**
     * Call of the API method
     *
     * @param string $endpoint
     * @param Method $method
     * @param array  $params
     *
     * @return mixed
     * @throws Exception
     */
    public function call($endpoint, Method $method, array $params)
    {
        $params = $method->prepareRequestData($params);
        ($this->debug_id !== null)
            && array_key_exists('chat_id', $params)
            && ($params['chat_id'] = $this->debug_id);

        return $method->castResult(
            $this->request($endpoint, $params)
        );
    }

    /**
     * Use this method to receive incoming updates using long polling (wiki). Returns an Array of Update objects.
     *
     * Notes
     *  1. This method will not work if an outgoing webhook is set up.
     *  2. In order to avoid getting duplicate updates, recalculate offset after each server response.
     *
     * @see https://core.telegram.org/bots/api#getupdates
     * @see https://en.wikipedia.org/wiki/Push_technology#Long_polling
     *
     * @param integer  $offset          Optional. Identifier of the first update to be returned. Must be greater by one
     *                                  than the highest among the identifiers of previously received updates. By
     *                                  default, updates starting with the earliest unconfirmed update are returned. An
     *                                  update is considered confirmed as soon as getUpdates is called with an offset
     *                                  higher than its update_id. The negative offset can be specified to retrieve
     *                                  updates starting from -offset update from the end of the updates queue. All
     *                                  previous updates will be forgotten.
     * @param integer  $limit           Optional. Limits the number of updates to be retrieved. Values between 1-100 are
     *                                  accepted. Defaults to 100.
     * @param integer  $timeout         Optional. Timeout in seconds for long polling. Defaults to 0, i.e. usual short
     *                                  polling. Should be positive, short polling should be used for testing purposes
     *                                  only.
     * @param string[] $allowed_updates Optional. A JSON-serialized list of the update types you want your bot to
     *                                  receive. For example, specify ["message", "edited_channel_post",
     *                                  "callback_query"] to only receive updates of these types. See Update for a
     *                                  complete list of available update types. Specify an empty list to receive all
     *                                  update types except chat_member, message_reaction, and message_reaction_count
     *                                  (default). If not specified, the previous setting will be used. Please note that
     *                                  this parameter doesn't affect updates created before the call to getUpdates, so
     *                                  unwanted updates may be received for a short period of time.
     *
     * @return Update[]
     * @throws Exception
     */
    public function getUpdates(
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE,
        $timeout = self::DEFAULT_OPTIONAL_VALUE,
        $allowed_updates = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['offset', 'limit', 'timeout', 'allowed_updates'], [Update::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to specify a URL and receive incoming updates via an outgoing webhook. Whenever there is an
     * update for the bot, we will send an HTTPS POST request to the specified URL, containing a JSON-serialized Update.
     * In case of an unsuccessful request (a request with response HTTP status code different from 2XY), we will repeat
     * the request and give up after a reasonable amount of attempts. Returns True on success.
     *
     * If you'd like to make sure that the webhook was set by you, you can specify secret data in the parameter
     * secret_token. If specified, the request will contain a header “X-Telegram-Bot-Api-Secret-Token” with the secret
     * token as content.
     *
     * Notes
     *  1. You will not be able to receive updates using getUpdates for as long as an outgoing webhook is set up.
     *  2. To use a self-signed certificate, you need to upload your public key certificate using certificate parameter.
     *     Please upload as InputFile, sending a String will not work.
     *  3. Ports currently supported for webhooks: 443, 80, 88, 8443.
     *
     * If you're having any trouble setting up webhooks, please check out this amazing guide to webhooks.
     *
     * @see https://core.telegram.org/bots/api#setwebhook
     * @see https://en.wikipedia.org/wiki/List_of_HTTP_status_codes
     * @see https://core.telegram.org/bots/self-signed
     * @see https://core.telegram.org/bots/webhooks
     *
     * @param string    $url                  HTTPS URL to send updates to. Use an empty string to remove webhook
     *                                        integration.
     * @param InputFile $certificate          Optional. Upload your public key certificate so that the root certificate
     *                                        in use can be checked. See our self-signed guide for details.
     * @param string    $ip_address           Optional. The fixed IP address which will be used to send webhook requests
     *                                        instead of the IP address resolved through DNS
     * @param integer   $max_connections      Optional. The maximum allowed number of simultaneous HTTPS connections to
     *                                        the webhook for update delivery, 1-100. Defaults to 40. Use lower values
     *                                        to limit the load on your bot's server, and higher values to increase your
     *                                        bot's throughput.
     * @param string[]  $allowed_updates      Optional. A JSON-serialized list of the update types you want your bot to
     *                                        receive. For example, specify ["message", "edited_channel_post",
     *                                        "callback_query"] to only receive updates of these types. See Update for a
     *                                        complete list of available update types. Specify an empty list to receive
     *                                        all update types except chat_member, message_reaction, and
     *                                        message_reaction_count (default). If not specified, the previous setting
     *                                        will be used. Please note that this parameter doesn't affect updates
     *                                        created before the call to the setWebhook, so unwanted updates may be
     *                                        received for a short period of time.
     * @param boolean   $drop_pending_updates Optional. Pass True to drop all pending updates
     * @param string    $secret_token         Optional. A secret token to be sent in a header
     *                                        “X-Telegram-Bot-Api-Secret-Token” in every webhook request, 1-256
     *                                        characters. Only characters A-Z, a-z, 0-9, _ and - are allowed. The header
     *                                        is useful to ensure that the request comes from a webhook set by you.
     *
     * @return boolean
     * @throws Exception
     */
    public function setWebhook(
        $url,
        $certificate = self::DEFAULT_OPTIONAL_VALUE,
        $ip_address = self::DEFAULT_OPTIONAL_VALUE,
        $max_connections = self::DEFAULT_OPTIONAL_VALUE,
        $allowed_updates = self::DEFAULT_OPTIONAL_VALUE,
        $drop_pending_updates = self::DEFAULT_OPTIONAL_VALUE,
        $secret_token = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['url'],
                [
                    'certificate',
                    'ip_address',
                    'max_connections',
                    'allowed_updates',
                    'drop_pending_updates',
                    'secret_token',
                ],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to remove webhook integration if you decide to switch back to getUpdates. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#deletewebhook
     *
     * @param boolean $drop_pending_updates Optional. Pass True to drop all pending updates
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteWebhook($drop_pending_updates = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['drop_pending_updates'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get current webhook status. Requires no parameters. On success, returns a WebhookInfo object.
     * If the bot is using getUpdates, will return an object with the url field empty.
     *
     * @see https://core.telegram.org/bots/api#getwebhookinfo
     *
     * @return WebhookInfo
     * @throws Exception
     */
    public function getWebhookInfo()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [WebhookInfo::class]),
            func_get_args()
        );
    }

    /**
     * A simple method for testing your bot's authentication token. Requires no parameters. Returns information about
     * the bot in form of a BotFullInfo object.
     *
     * @see https://core.telegram.org/bots/api#getme
     *
     * @return BotFullInfo
     * @throws Exception
     */
    public function getMe()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [BotFullInfo::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to log out from the cloud Bot API server before launching the bot locally. You must log out the
     * bot before running it locally, otherwise there is no guarantee that the bot will receive updates. After a
     * successful call, you can immediately log in on a local server, but will not be able to log in back to the cloud
     * Bot API server for 10 minutes. Returns True on success. Requires no parameters.
     *
     * @see https://core.telegram.org/bots/api#logout
     *
     * @return boolean
     * @throws Exception
     */
    public function logOut()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to close the bot instance before moving it from one local server to another. You need to delete
     * the webhook before calling this method to ensure that the bot isn't launched again after server restart. The
     * method will return error 429 in the first 10 minutes after the bot is launched. Returns True on success. Requires
     * no parameters.
     *
     * @see https://core.telegram.org/bots/api#close
     *
     * @return boolean
     * @throws Exception
     */
    public function close()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send text messages. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendmessage
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param string                                                                  $text
     *        Text of the message to be sent, 1-4096 characters after entities parsing
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the message text. See formatting options for more details.
     * @param MessageEntity[]                                                         $entities
     *        Optional. A JSON-serialized list of special entities that appear in message text, which can be specified
     *        instead of parse_mode
     * @param LinkPreviewOptions                                                      $link_preview_options
     *        Optional. Link preview generation options for the message
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendMessage(
        $chat_id,
        $text,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $entities = self::DEFAULT_OPTIONAL_VALUE,
        $link_preview_options = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['text'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'parse_mode',
                    'entities',
                    'link_preview_options',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'text',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'parse_mode',
                    'entities',
                    'link_preview_options',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to forward messages of any kind. Service messages and messages with protected content can't be
     * forwarded. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#forwardmessage
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     *
     * @param integer|string          $chat_id                   Unique identifier for the target chat or username of
     *                                                           the target bot, supergroup, or channel in the format
     *                                                           @username
     * @param integer|string          $from_chat_id              Unique identifier for the chat where the original
     *                                                           message was sent (or username of the target bot,
     *                                                           supergroup, or channel in the format @username)
     * @param integer                 $message_id                Message identifier in the chat specified in
     *                                                           from_chat_id
     * @param integer                 $message_thread_id         Optional. Unique identifier for the target message
     *                                                           thread (topic) of a forum; for forum supergroups and
     *                                                           private chats of bots with forum topic mode enabled
     *                                                           only
     * @param integer                 $direct_messages_topic_id  Optional. Identifier of the direct messages topic to
     *                                                           which the message will be forwarded; required if the
     *                                                           message is forwarded to a direct messages chat
     * @param integer                 $video_start_timestamp     Optional. New start timestamp for the forwarded video
     *                                                           in the message
     * @param boolean                 $disable_notification      Optional. Sends the message silently. Users will
     *                                                           receive a notification with no sound.
     * @param boolean                 $protect_content           Optional. Protects the contents of the forwarded
     *                                                           message from forwarding and saving
     * @param string                  $message_effect_id         Optional. Unique identifier of the message effect to be
     *                                                           added to the message; only available when forwarding to
     *                                                           private chats
     * @param SuggestedPostParameters $suggested_post_parameters Optional. A JSON-serialized object containing the
     *                                                           parameters of the suggested post to send; for direct
     *                                                           messages chats only
     *
     * @return Message
     * @throws Exception
     */
    public function forwardMessage(
        $chat_id,
        $from_chat_id,
        $message_id,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $video_start_timestamp = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'from_chat_id', 'message_id'],
                [
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'video_start_timestamp',
                    'disable_notification',
                    'protect_content',
                    'message_effect_id',
                    'suggested_post_parameters',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to forward multiple messages of any kind. If some of the specified messages can't be found or
     * forwarded, they are skipped. Service messages and messages with protected content can't be forwarded. Album
     * grouping is kept for forwarded messages. On success, an Array of MessageId of the sent messages is returned.
     *
     * @see https://core.telegram.org/bots/api#forwardmessages
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     *
     * @param integer|string $chat_id                  Unique identifier for the target chat or username of the target
     *                                                 bot, supergroup, or channel in the format @username
     * @param integer|string $from_chat_id             Unique identifier for the chat where the original messages were
     *                                                 sent (or username of the target bot, supergroup, or channel in
     *                                                 the format @username)
     * @param integer[]      $message_ids              A JSON-serialized list of 1-100 identifiers of messages in the
     *                                                 chat from_chat_id to forward. The identifiers must be specified
     *                                                 in a strictly increasing order.
     * @param integer        $message_thread_id        Optional. Unique identifier for the target message thread (topic)
     *                                                 of a forum; for forum supergroups and private chats of bots with
     *                                                 forum topic mode enabled only
     * @param integer        $direct_messages_topic_id Optional. Identifier of the direct messages topic to which the
     *                                                 messages will be forwarded; required if the messages are
     *                                                 forwarded to a direct messages chat
     * @param boolean        $disable_notification     Optional. Sends the messages silently. Users will receive a
     *                                                 notification with no sound.
     * @param boolean        $protect_content          Optional. Protects the contents of the forwarded messages from
     *                                                 forwarding and saving
     *
     * @return MessageId[]
     * @throws Exception
     */
    public function forwardMessages(
        $chat_id,
        $from_chat_id,
        $message_ids,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'from_chat_id', 'message_ids'],
                ['message_thread_id', 'direct_messages_topic_id', 'disable_notification', 'protect_content'],
                [MessageId::class],
                true
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to copy messages of any kind. Service messages, paid media messages, giveaway messages, giveaway
     * winners messages, invoice messages, and widget messages can't be copied. A quiz poll can be copied only if the
     * value of the field correct_option_ids is known to the bot. The method is analogous to the method forwardMessage,
     * but the copied message doesn't have a link to the original message. Returns the MessageId of the sent message on
     * success.
     *
     * @see https://core.telegram.org/bots/api#copymessage
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format
     *        @username
     * @param integer|string                                                          $from_chat_id
     *        Unique identifier for the chat where the original message was sent (or username of the target bot,
     *        supergroup, or channel in the format @username)
     * @param integer                                                                 $message_id
     *        Message identifier in the chat specified in from_chat_id
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param integer                                                                 $video_start_timestamp
     *        Optional. New start timestamp for the copied video in the message
     * @param string                                                                  $caption
     *        Optional. New caption for media, 0-1024 characters after entities parsing. If not specified, the original
     *        caption is kept.
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the new caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the new caption, which can be
     *        specified instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media. Ignored if a new caption isn't
     *        specified.
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; only available when copying
     *        to private chats
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return MessageId
     * @throws Exception
     */
    public function copyMessage(
        $chat_id,
        $from_chat_id,
        $message_id,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $video_start_timestamp = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'from_chat_id', 'message_id'],
                [
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'video_start_timestamp',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [MessageId::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to copy messages of any kind. If some of the specified messages can't be found or copied, they
     * are skipped. Service messages, paid media messages, giveaway messages, giveaway winners messages, invoice
     * messages, and widget messages can't be copied. A quiz poll can be copied only if the value of the field
     * correct_option_ids is known to the bot. The method is analogous to the method forwardMessages, but the copied
     * messages don't have a link to the original message. Album grouping is kept for copied messages. On success, an
     * Array of MessageId of the sent messages is returned.
     *
     * @see https://core.telegram.org/bots/api#copymessages
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     *
     * @param integer|string $chat_id                  Unique identifier for the target chat or username of the target
     *                                                 bot, supergroup, or channel in the format @username
     * @param integer|string $from_chat_id             Unique identifier for the chat where the original messages were
     *                                                 sent (or username of the target bot, supergroup, or channel in
     *                                                 the format @username)
     * @param integer[]      $message_ids              A JSON-serialized list of 1-100 identifiers of messages in the
     *                                                 chat from_chat_id to copy. The identifiers must be specified in a
     *                                                 strictly increasing order.
     * @param integer        $message_thread_id        Optional. Unique identifier for the target message thread (topic)
     *                                                 of a forum; for forum supergroups and private chats of bots with
     *                                                 forum topic mode enabled only
     * @param integer        $direct_messages_topic_id Optional. Identifier of the direct messages topic to which the
     *                                                 messages will be sent; required if the messages are sent to a
     *                                                 direct messages chat
     * @param boolean        $disable_notification     Optional. Sends the messages silently. Users will receive a
     *                                                 notification with no sound.
     * @param boolean        $protect_content          Optional. Protects the contents of the sent messages from
     *                                                 forwarding and saving
     * @param boolean        $remove_caption           Optional. Pass True to copy the messages without their captions
     *
     * @return MessageId[]
     * @throws Exception
     */
    public function copyMessages(
        $chat_id,
        $from_chat_id,
        $message_ids,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $remove_caption = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'from_chat_id', 'message_ids'],
                [
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'disable_notification',
                    'protect_content',
                    'remove_caption',
                ],
                [MessageId::class],
                true
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send photos. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendphoto
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $photo
     *        Photo to send. Pass a file_id as String to send a photo that exists on the Telegram servers (recommended),
     *        pass an HTTP URL as a String for Telegram to get a photo from the Internet, or upload a new photo using
     *        multipart/form-data. The photo must be at most 10 MB in size. The photo's width and height must not exceed
     *        10000 in total. Width and height ratio must be at most 20. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $caption
     *        Optional. Photo caption (may also be used when resending photos by file_id), 0-1024 characters after
     *        entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the photo caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media
     * @param boolean                                                                 $has_spoiler
     *        Optional. Pass True if the photo needs to be covered with a spoiler animation
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendPhoto(
        $chat_id,
        $photo,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $has_spoiler = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['photo'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'photo',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send live photos. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendlivephoto
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param InputFile|string                                                        $live_photo
     *        Live photo video to send. The video must be no longer than 10 seconds and must not exceed 10 MB in size.
     *        Pass a file_id as String to send a video that exists on the Telegram servers (recommended) or upload a new
     *        video using multipart/form-data. More information on Sending Files ». Sending live photos by a URL is
     *        currently unsupported.
     * @param InputFile|string                                                        $photo
     *        The static photo to send. Pass a file_id as String to send a photo that exists on the Telegram servers
     *        (recommended) or upload a new video using multipart/form-data. More information on Sending Files ».
     *        Sending live photos by a URL is currently unsupported.
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     * @param string                                                                  $caption
     *        Optional. Video caption (may also be used when resending videos by file_id), 0-1024 characters after
     *        entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the video caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media
     * @param boolean                                                                 $has_spoiler
     *        Optional. Pass True if the video needs to be covered with a spoiler animation
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendLivePhoto(
        $live_photo,
        $photo,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $has_spoiler = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['live_photo', 'photo'],
                [
                    'business_connection_id',
                    'chat_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'ephemeral_message_parameters',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send audio files, if you want Telegram clients to display them in the music player. Your audio
     * must be in the .MP3 or .M4A format. On success, the sent Message is returned. Bots can currently send audio files
     * of up to 50 MB in size, this limit may be changed in the future.
     *
     * For sending voice messages, use the sendVoice method instead.
     *
     * @see https://core.telegram.org/bots/api#sendaudio
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $audio
     *        Audio file to send. Pass a file_id as String to send an audio file that exists on the Telegram servers
     *        (recommended), pass an HTTP URL as a String for Telegram to get an audio file from the Internet, or upload
     *        a new one using multipart/form-data. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $caption
     *        Optional. Audio caption, 0-1024 characters after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the audio caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param integer                                                                 $duration
     *        Optional. Duration of the audio in seconds
     * @param string                                                                  $performer
     *        Optional. Performer
     * @param string                                                                  $title
     *        Optional. Track name
     * @param InputFile|string                                                        $thumbnail
     *        Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     *        server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and
     *        height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails
     *        can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if
     *        the thumbnail was uploaded using multipart/form-data under <file_attach_name>. More information on Sending
     *        Files »
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendAudio(
        $chat_id,
        $audio,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $duration = self::DEFAULT_OPTIONAL_VALUE,
        $performer = self::DEFAULT_OPTIONAL_VALUE,
        $title = self::DEFAULT_OPTIONAL_VALUE,
        $thumbnail = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['audio'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'duration',
                    'performer',
                    'title',
                    'thumbnail',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'audio',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'duration',
                    'performer',
                    'title',
                    'thumbnail',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send general files. On success, the sent Message is returned. Bots can currently send files of
     * any type of up to 50 MB in size, this limit may be changed in the future.
     *
     * @see https://core.telegram.org/bots/api#senddocument
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $document
     *        File to send. Pass a file_id as String to send a file that exists on the Telegram servers (recommended),
     *        pass an HTTP URL as a String for Telegram to get a file from the Internet, or upload a new one using
     *        multipart/form-data. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param InputFile|string                                                        $thumbnail
     *        Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     *        server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and
     *        height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails
     *        can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if
     *        the thumbnail was uploaded using multipart/form-data under <file_attach_name>. More information on Sending
     *        Files »
     * @param string                                                                  $caption
     *        Optional. Document caption (may also be used when resending documents by file_id), 0-1024 characters after
     *        entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the document caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $disable_content_type_detection
     *        Optional. Disables automatic server-side content type detection for files uploaded using
     *        multipart/form-data
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendDocument(
        $chat_id,
        $document,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $thumbnail = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $disable_content_type_detection = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['document'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'thumbnail',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'disable_content_type_detection',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'document',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'thumbnail',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'disable_content_type_detection',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send video files, Telegram clients support MPEG4 videos (other formats may be sent as
     * Document). On success, the sent Message is returned. Bots can currently send video files of up to 50 MB in size,
     * this limit may be changed in the future.
     *
     * @see https://core.telegram.org/bots/api#sendvideo
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $video
     *        Video to send. Pass a file_id as String to send a video that exists on the Telegram servers (recommended),
     *        pass an HTTP URL as a String for Telegram to get a video from the Internet, or upload a new video using
     *        multipart/form-data. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param integer                                                                 $duration
     *        Optional. Duration of sent video in seconds
     * @param integer                                                                 $width
     *        Optional. Video width
     * @param integer                                                                 $height
     *        Optional. Video height
     * @param InputFile|string                                                        $thumbnail
     *        Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     *        server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and
     *        height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails
     *        can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if
     *        the thumbnail was uploaded using multipart/form-data under <file_attach_name>. More information on Sending
     *        Files »
     * @param InputFile|string                                                        $cover
     *        Optional. Cover for the video in the message. Pass a file_id to send a file that exists on the Telegram
     *        servers (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass
     *        “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name.
     *        More information on Sending Files »
     * @param integer                                                                 $start_timestamp
     *        Optional. Start timestamp for the video in the message
     * @param string                                                                  $caption
     *        Optional. Video caption (may also be used when resending videos by file_id), 0-1024 characters after
     *        entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the video caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media
     * @param boolean                                                                 $has_spoiler
     *        Optional. Pass True if the video needs to be covered with a spoiler animation
     * @param boolean                                                                 $supports_streaming
     *        Optional. Pass True if the uploaded video is suitable for streaming
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendVideo(
        $chat_id,
        $video,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $duration = self::DEFAULT_OPTIONAL_VALUE,
        $width = self::DEFAULT_OPTIONAL_VALUE,
        $height = self::DEFAULT_OPTIONAL_VALUE,
        $thumbnail = self::DEFAULT_OPTIONAL_VALUE,
        $cover = self::DEFAULT_OPTIONAL_VALUE,
        $start_timestamp = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $has_spoiler = self::DEFAULT_OPTIONAL_VALUE,
        $supports_streaming = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['video'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'width',
                    'height',
                    'thumbnail',
                    'cover',
                    'start_timestamp',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'supports_streaming',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'video',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'width',
                    'height',
                    'thumbnail',
                    'cover',
                    'start_timestamp',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'supports_streaming',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send animation files (GIF or H.264/MPEG-4 AVC video without sound). On success, the sent
     * Message is returned. Bots can currently send animation files of up to 50 MB in size, this limit may be changed in
     * the future.
     *
     * @see https://core.telegram.org/bots/api#sendanimation
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $animation
     *        Animation to send. Pass a file_id as String to send an animation that exists on the Telegram servers
     *        (recommended), pass an HTTP URL as a String for Telegram to get an animation from the Internet, or upload
     *        a new animation using multipart/form-data. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param integer                                                                 $duration
     *        Optional. Duration of sent animation in seconds
     * @param integer                                                                 $width
     *        Optional. Animation width
     * @param integer                                                                 $height
     *        Optional. Animation height
     * @param InputFile|string                                                        $thumbnail
     *        Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     *        server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and
     *        height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails
     *        can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if
     *        the thumbnail was uploaded using multipart/form-data under <file_attach_name>. More information on Sending
     *        Files »
     * @param string                                                                  $caption
     *        Optional. Animation caption (may also be used when resending animation by file_id), 0-1024 characters
     *        after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the animation caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media
     * @param boolean                                                                 $has_spoiler
     *        Optional. Pass True if the animation needs to be covered with a spoiler animation
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendAnimation(
        $chat_id,
        $animation,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $duration = self::DEFAULT_OPTIONAL_VALUE,
        $width = self::DEFAULT_OPTIONAL_VALUE,
        $height = self::DEFAULT_OPTIONAL_VALUE,
        $thumbnail = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $has_spoiler = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['animation'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'width',
                    'height',
                    'thumbnail',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'animation',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'width',
                    'height',
                    'thumbnail',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'has_spoiler',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send audio files, if you want Telegram clients to display the file as a playable voice
     * message. For this to work, your audio must be in an .OGG file encoded with OPUS, or in .MP3 format, or in .M4A
     * format (other formats may be sent as Audio or Document). On success, the sent Message is returned. Bots can
     * currently send voice messages of up to 50 MB in size, this limit may be changed in the future.
     *
     * @see https://core.telegram.org/bots/api#sendvoice
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $voice
     *        Audio file to send. Pass a file_id as String to send a file that exists on the Telegram servers
     *        (recommended), pass an HTTP URL as a String for Telegram to get a file from the Internet, or upload a new
     *        one using multipart/form-data. More information on Sending Files »
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $caption
     *        Optional. Voice message caption, 0-1024 characters after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the voice message caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param integer                                                                 $duration
     *        Optional. Duration of the voice message in seconds
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendVoice(
        $chat_id,
        $voice,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $duration = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['voice'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'duration',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'voice',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'duration',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send a rounded square MPEG4 video of up to 1 minute long. On success, the sent Message is
     * returned.
     *
     * @see https://core.telegram.org/bots/api#sendvideonote
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $video_note
     *        Video note to send. Pass a file_id as String to send a video note that exists on the Telegram servers
     *        (recommended) or upload a new video using multipart/form-data. More information on Sending Files ».
     *        Sending video notes by a URL is currently unsupported.
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param integer                                                                 $duration
     *        Optional. Duration of sent video in seconds
     * @param integer                                                                 $length
     *        Optional. Video width and height, i.e. diameter of the video message
     * @param InputFile|string                                                        $thumbnail
     *        Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     *        server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and
     *        height should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails
     *        can't be reused and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if
     *        the thumbnail was uploaded using multipart/form-data under <file_attach_name>. More information on Sending
     *        Files »
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendVideoNote(
        $chat_id,
        $video_note,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $duration = self::DEFAULT_OPTIONAL_VALUE,
        $length = self::DEFAULT_OPTIONAL_VALUE,
        $thumbnail = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['video_note'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'length',
                    'thumbnail',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'video_note',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'duration',
                    'length',
                    'thumbnail',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send a message with an HTML widget. Currently, in the production environment, widgets can be
     * sent only to private chats, and sent widgets automatically have protected content and therefore can't be
     * forwarded. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendwidget
     * @see https://core.telegram.org/bots/widgets
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param string                                                                  $html
     *        HTML code of the widget, 1-32768 bytes. The code must not exceed 4096 bytes when compressed by zlib with
     *        the maximum compression level.
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $width
     *        Optional. Width of the widget in logical pixels; omit if the widget must occupy the whole width of the
     *        message bubble. The width is clamped by the app to the range from 200 to the maximum width of the message
     *        bubble.
     * @param integer                                                                 $height
     *        Optional. Height of the widget in logical pixels; omit if the height of the widget isn't fixed. The height
     *        is clamped by the app to the range 50-600.
     * @param string                                                                  $public_data
     *        Optional. Public data of the widget, 0-1024 bytes, which will be available wherever the widget is shown.
     *        If the widget is shared, then all messages with it will have the same public data.
     * @param string                                                                  $chat_data
     *        Optional. Data of the widget, which is specific to the message, 0-1024 bytes
     * @param string                                                                  $caption
     *        Optional. Widget caption, 0-1024 characters after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the widget caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the widget
     * @param boolean                                                                 $allow_queries
     *        Optional. Pass True to allow the widget to send queries to the bot
     * @param boolean                                                                 $is_shared
     *        Optional. Pass True to create a shared widget, which can be sent again using the method sendSharedWidget
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendWidget(
        $chat_id,
        $html,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $width = self::DEFAULT_OPTIONAL_VALUE,
        $height = self::DEFAULT_OPTIONAL_VALUE,
        $public_data = self::DEFAULT_OPTIONAL_VALUE,
        $chat_data = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $allow_queries = self::DEFAULT_OPTIONAL_VALUE,
        $is_shared = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'html'],
                [
                    'message_thread_id',
                    'width',
                    'height',
                    'public_data',
                    'chat_data',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'allow_queries',
                    'is_shared',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send again a shared widget created by the bot. Currently, in the production environment,
     * widgets can be sent only to private chats, and sent widgets automatically have protected content and therefore
     * can't be forwarded. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendsharedwidget
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param string                                                                  $widget_id
     *        Unique identifier of the shared widget
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param string                                                                  $chat_data
     *        Optional. Data of the widget, which is specific to the message, 0-1024 bytes
     * @param string                                                                  $caption
     *        Optional. Widget caption, 0-1024 characters after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the widget caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the widget
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendSharedWidget(
        $chat_id,
        $widget_id,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_data = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'widget_id'],
                [
                    'message_thread_id',
                    'chat_data',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send paid media. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendpaidmedia
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format
     *        @username. If the chat is a channel, all Telegram Star proceeds from this media will be credited to the
     *        chat's balance. Otherwise, they will be credited to the bot's balance.
     * @param integer                                                                 $star_count
     *        The number of Telegram Stars that must be paid to buy access to the media; 1-25000
     * @param InputPaidMedia[]                                                        $media
     *        A JSON-serialized Array describing the media to be sent; up to 10 items
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $payload
     *        Optional. Bot-defined paid media payload, 0-128 bytes. This will not be displayed to the user, use it for
     *        your internal processes.
     * @param string                                                                  $caption
     *        Optional. Media caption, 0-1024 characters after entities parsing
     * @param string                                                                  $parse_mode
     *        Optional. Mode for parsing entities in the media caption. See formatting options for more details.
     * @param MessageEntity[]                                                         $caption_entities
     *        Optional. A JSON-serialized list of special entities that appear in the caption, which can be specified
     *        instead of parse_mode
     * @param boolean                                                                 $show_caption_above_media
     *        Optional. Pass True if the caption must be shown above the message media
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendPaidMedia(
        $chat_id,
        $star_count,
        $media,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $payload = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'star_count', 'media'],
                [
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'payload',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send a group of photos, live photos, videos, documents or audios as an album. Documents and
     * audio files can be only grouped in an album with messages of the same type. On success, an Array of Message
     * objects that were sent is returned.
     *
     * @see https://core.telegram.org/bots/api#sendmediagroup
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     *
     * @param integer|string                                                                                   $chat_id
     *        Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format
     *        @username
     * @param InputMediaAudio[]|InputMediaDocument[]|InputMediaLivePhoto[]|InputMediaPhoto[]|InputMediaVideo[] $media
     *        A JSON-serialized Array describing messages to be sent, must include 2-10 items
     * @param string                                                                                           $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                                          $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                                          $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the messages will be sent; required if the
     *        messages are sent to a direct messages chat
     * @param boolean                                                                                          $disable_notification
     *        Optional. Sends messages silently. Users will receive a notification with no sound.
     * @param boolean                                                                                          $protect_content
     *        Optional. Protects the contents of the sent messages from forwarding and saving
     * @param boolean                                                                                          $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                                           $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param ReplyParameters                                                                                  $reply_parameters
     *        Optional. Description of the message to reply to
     *
     * @return Message[]
     * @throws Exception
     */
    public function sendMediaGroup(
        $chat_id,
        $media,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'media'],
                [
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'reply_parameters',
                ],
                [Message::class],
                true
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send point on the map. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendlocation
     * @see https://telegram.org/blog/live-locations
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param float                                                                   $latitude
     *        Latitude of the location
     * @param float                                                                   $longitude
     *        Longitude of the location
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param float                                                                   $horizontal_accuracy
     *        Optional. The radius of uncertainty for the location, measured in meters; 0-1500
     * @param integer                                                                 $live_period
     *        Optional. Period in seconds during which the location will be updated (see Live Locations), must be
     *        between 60 and 86400, or 0x7FFFFFFF for live locations that can be edited indefinitely. Must be 0 for
     *        ephemeral messages.
     * @param integer                                                                 $heading
     *        Optional. For live locations, a direction in which the user is moving, in degrees. Must be between 1 and
     *        360 if specified.
     * @param integer                                                                 $proximity_alert_radius
     *        Optional. For live locations, a maximum distance for proximity alerts about approaching another chat
     *        member, in meters. Must be between 1 and 100000 if specified.
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendLocation(
        $chat_id,
        $latitude,
        $longitude,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $horizontal_accuracy = self::DEFAULT_OPTIONAL_VALUE,
        $live_period = self::DEFAULT_OPTIONAL_VALUE,
        $heading = self::DEFAULT_OPTIONAL_VALUE,
        $proximity_alert_radius = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['latitude', 'longitude'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'horizontal_accuracy',
                    'live_period',
                    'heading',
                    'proximity_alert_radius',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'latitude',
                    'longitude',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'horizontal_accuracy',
                    'live_period',
                    'heading',
                    'proximity_alert_radius',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send information about a venue. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendvenue
     * @see https://developers.google.com/places/web-service/supported_types
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param float                                                                   $latitude
     *        Latitude of the venue
     * @param float                                                                   $longitude
     *        Longitude of the venue
     * @param string                                                                  $title
     *        Name of the venue
     * @param string                                                                  $address
     *        Address of the venue
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $foursquare_id
     *        Optional. Foursquare identifier of the venue
     * @param string                                                                  $foursquare_type
     *        Optional. Foursquare type of the venue, if known. (For example, “arts_entertainment/default”,
     *        “arts_entertainment/aquarium” or “food/icecream”.)
     * @param string                                                                  $google_place_id
     *        Optional. Google Places identifier of the venue
     * @param string                                                                  $google_place_type
     *        Optional. Google Places type of the venue. (See supported types.)
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendVenue(
        $chat_id,
        $latitude,
        $longitude,
        $title,
        $address,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $foursquare_id = self::DEFAULT_OPTIONAL_VALUE,
        $foursquare_type = self::DEFAULT_OPTIONAL_VALUE,
        $google_place_id = self::DEFAULT_OPTIONAL_VALUE,
        $google_place_type = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['latitude', 'longitude', 'title', 'address'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'foursquare_id',
                    'foursquare_type',
                    'google_place_id',
                    'google_place_type',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'latitude',
                    'longitude',
                    'title',
                    'address',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'foursquare_id',
                    'foursquare_type',
                    'google_place_id',
                    'google_place_type',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send phone contacts. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendcontact
     * @see https://en.wikipedia.org/wiki/VCard
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param string                                                                  $phone_number
     *        Contact's phone number
     * @param string                                                                  $first_name
     *        Contact's first name
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $last_name
     *        Optional. Contact's last name
     * @param string                                                                  $vcard
     *        Optional. Additional data about the contact in the form of a vCard, 0-2048 bytes
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendContact(
        $chat_id,
        $phone_number,
        $first_name,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $last_name = self::DEFAULT_OPTIONAL_VALUE,
        $vcard = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['phone_number', 'first_name'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'last_name',
                    'vcard',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'phone_number',
                    'first_name',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'last_name',
                    'vcard',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send a native poll. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendpoll
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format
     *        @username. Polls can't be sent to channel direct messages chats.
     * @param string                                                                  $question
     *        Poll question, 1-300 characters
     * @param InputPollOption[]                                                       $options
     *        A JSON-serialized list of 1-12 answer options
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param string                                                                  $question_parse_mode
     *        Optional. Mode for parsing entities in the question. See formatting options for more details. Currently,
     *        only custom emoji entities are allowed.
     * @param MessageEntity[]                                                         $question_entities
     *        Optional. A JSON-serialized list of special entities that appear in the poll question. It can be specified
     *        instead of question_parse_mode.
     * @param boolean                                                                 $is_anonymous
     *        Optional. True, if the poll needs to be anonymous, defaults to True
     * @param string                                                                  $type
     *        Optional. Poll type, “quiz” or “regular”, defaults to “regular”
     * @param boolean                                                                 $allows_multiple_answers
     *        Optional. Pass True if the poll allows multiple answers, defaults to False
     * @param string                                                                  $explanation
     *        Optional. Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a
     *        quiz-style poll, 0-200 characters with at most 2 line feeds after entities parsing
     * @param string                                                                  $explanation_parse_mode
     *        Optional. Mode for parsing entities in the explanation. See formatting options for more details.
     * @param MessageEntity[]                                                         $explanation_entities
     *        Optional. A JSON-serialized list of special entities that appear in the poll explanation. It can be
     *        specified instead of explanation_parse_mode.
     * @param integer                                                                 $open_period
     *        Optional. Amount of time in seconds the poll will be active after creation, 5-2628000. Can't be used
     *        together with close_date.
     * @param integer                                                                 $close_date
     *        Optional. Point in time (Unix timestamp) when the poll will be automatically closed. Must be at least 5
     *        and no more than 2628000 seconds in the future. Can't be used together with open_period.
     * @param boolean                                                                 $is_closed
     *        Optional. Pass True if the poll needs to be immediately closed. This can be useful for poll preview.
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param boolean                                                                 $allows_revoting
     *        Optional. Pass True if the poll allows to change chosen answer options, defaults to False for quizzes and
     *        to True for regular polls
     * @param boolean                                                                 $shuffle_options
     *        Optional. Pass True if the poll options must be shown in random order
     * @param boolean                                                                 $allow_adding_options
     *        Optional. Pass True if answer options can be added to the poll after creation; not supported for anonymous
     *        polls and quizzes
     * @param boolean                                                                 $hide_results_until_closes
     *        Optional. Pass True if poll results must be shown only after the poll closes
     * @param boolean                                                                 $members_only
     *        Optional. Pass True if voting is limited to users who have been members of the chat where the poll is
     *        being sent for more than 24 hours; for channel chats only
     * @param string[]                                                                $country_codes
     *        Optional. A JSON-serialized list of 0-12 two-letter ISO 3166-1 alpha-2 country codes indicating the
     *        countries from which users can vote in the poll; for channel chats only. Use “FT” as a country code to
     *        allow users with anonymous numbers to vote. If omitted or empty, then users from any country can
     *        participate in the poll.
     * @param integer[]                                                               $correct_option_ids
     *        Optional. A JSON-serialized list of monotonically increasing 0-based identifiers of the correct answer
     *        options, required for polls in quiz mode
     * @param InputPollMedia                                                          $explanation_media
     *        Optional. Media added to the quiz explanation
     * @param string                                                                  $description
     *        Optional. Description of the poll to be sent, 0-1024 characters after entities parsing
     * @param string                                                                  $description_parse_mode
     *        Optional. Mode for parsing entities in the poll description. See formatting options for more details.
     * @param MessageEntity[]                                                         $description_entities
     *        Optional. A JSON-serialized list of special entities that appear in the poll description, which can be
     *        specified instead of description_parse_mode
     * @param InputPollMedia                                                          $media
     *        Optional. Media added to the poll description
     *
     * @return Message
     * @throws Exception
     */
    public function sendPoll(
        $chat_id,
        $question,
        $options,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $question_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $question_entities = self::DEFAULT_OPTIONAL_VALUE,
        $is_anonymous = self::DEFAULT_OPTIONAL_VALUE,
        $type = self::DEFAULT_OPTIONAL_VALUE,
        $allows_multiple_answers = self::DEFAULT_OPTIONAL_VALUE,
        $explanation = self::DEFAULT_OPTIONAL_VALUE,
        $explanation_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $explanation_entities = self::DEFAULT_OPTIONAL_VALUE,
        $open_period = self::DEFAULT_OPTIONAL_VALUE,
        $close_date = self::DEFAULT_OPTIONAL_VALUE,
        $is_closed = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $allows_revoting = self::DEFAULT_OPTIONAL_VALUE,
        $shuffle_options = self::DEFAULT_OPTIONAL_VALUE,
        $allow_adding_options = self::DEFAULT_OPTIONAL_VALUE,
        $hide_results_until_closes = self::DEFAULT_OPTIONAL_VALUE,
        $members_only = self::DEFAULT_OPTIONAL_VALUE,
        $country_codes = self::DEFAULT_OPTIONAL_VALUE,
        $correct_option_ids = self::DEFAULT_OPTIONAL_VALUE,
        $explanation_media = self::DEFAULT_OPTIONAL_VALUE,
        $description = self::DEFAULT_OPTIONAL_VALUE,
        $description_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $description_entities = self::DEFAULT_OPTIONAL_VALUE,
        $media = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'question', 'options'],
                [
                    'business_connection_id',
                    'message_thread_id',
                    'question_parse_mode',
                    'question_entities',
                    'is_anonymous',
                    'type',
                    'allows_multiple_answers',
                    'explanation',
                    'explanation_parse_mode',
                    'explanation_entities',
                    'open_period',
                    'close_date',
                    'is_closed',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'reply_parameters',
                    'reply_markup',
                    'allows_revoting',
                    'shuffle_options',
                    'allow_adding_options',
                    'hide_results_until_closes',
                    'members_only',
                    'country_codes',
                    'correct_option_ids',
                    'explanation_media',
                    'description',
                    'description_parse_mode',
                    'description_entities',
                    'media',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send a checklist on behalf of a connected business account. On success, the sent Message is
     * returned.
     *
     * @see https://core.telegram.org/bots/api#sendchecklist
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $business_connection_id Unique identifier of the business connection on behalf of
     *                                                     which the message will be sent
     * @param integer|string       $chat_id                Unique identifier for the target chat or username of the
     *                                                     target bot in the format @username
     * @param InputChecklist       $checklist              A JSON-serialized object for the checklist to send
     * @param boolean              $disable_notification   Optional. Sends the message silently. Users will receive a
     *                                                     notification with no sound.
     * @param boolean              $protect_content        Optional. Protects the contents of the sent message from
     *                                                     forwarding and saving
     * @param string               $message_effect_id      Optional. Unique identifier of the message effect to be added
     *                                                     to the message
     * @param ReplyParameters      $reply_parameters       Optional. A JSON-serialized object for description of the
     *                                                     message to reply to
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for an inline keyboard
     *
     * @return Message
     * @throws Exception
     */
    public function sendChecklist(
        $business_connection_id,
        $chat_id,
        $checklist,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'chat_id', 'checklist'],
                ['disable_notification', 'protect_content', 'message_effect_id', 'reply_parameters', 'reply_markup'],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send an animated emoji that will display a random value. On success, the sent Message is
     * returned.
     *
     * @see https://core.telegram.org/bots/api#senddice
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Unique identifier for the target chat or username of the target bot, supergroup, or channel in the format
     *        @username
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $emoji
     *        Optional. Emoji on which the dice throw animation is based. Currently, must be one of “🎲”, “🎯”, “🏀”, “⚽”,
     *        “🎳”, or “🎰”. Dice can have values 1-6 for “🎲”, “🎯” and “🎳”, values 1-5 for “🏀” and “⚽”, and values 1-64
     *        for “🎰”. Defaults to “🎲”.
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendDice(
        $chat_id,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $emoji = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id'],
                [
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'emoji',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to stream a partial message to a user while the message is being generated. Note that the
     * streamed draft is ephemeral and acts as a temporary 30-second preview - once the output is finalized, you must
     * call sendMessage with the complete message to persist it in the user's chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#sendmessagedraft
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param integer         $chat_id           Unique identifier for the target private chat
     * @param integer         $draft_id          Unique identifier of the message draft; must be non-zero. Changes to
     *                                           drafts with the same identifier are animated. Otherwise, the draft is
     *                                           replaced without animation.
     * @param string          $text              Optional. Text of the message to be sent, 0-4096 characters after
     *                                           entities parsing. Pass an empty text to show a “Thinking…” placeholder.
     * @param integer         $message_thread_id Optional. Unique identifier for the target message thread
     * @param string          $parse_mode        Optional. Mode for parsing entities in the message text. See formatting
     *                                           options for more details.
     * @param MessageEntity[] $entities          Optional. A JSON-serialized list of special entities that appear in
     *                                           message text, which can be specified instead of parse_mode
     * @param boolean         $can_stop          Optional. Pass True to show the user a button to stop further drafts.
     *                                           The bot will receive an Update “stopped_message_generation” if the user
     *                                           presses the button.
     * @param boolean         $keep_on_stop      Optional. Pass True to keep the draft in the chat when the button is
     *                                           pressed. The draft will still disappear after a short time or if the
     *                                           bot sends a message. To fully preserve the partial draft, the bot
     *                                           should send it as a new message.
     *
     * @return boolean
     * @throws Exception
     */
    public function sendMessageDraft(
        $chat_id,
        $draft_id,
        $text,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $entities = self::DEFAULT_OPTIONAL_VALUE,
        $can_stop = self::DEFAULT_OPTIONAL_VALUE,
        $keep_on_stop = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'draft_id'],
                ['text', 'message_thread_id', 'parse_mode', 'entities', 'can_stop', 'keep_on_stop'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method when you need to tell the user that something is happening on the bot's side. The status is set
     * for 5 seconds or less (when a message arrives from your bot, Telegram clients clear its typing status). Returns
     * True on success.
     *
     * Example: The ImageBot needs some time to process a request and upload the image. Instead of sending a text
     * message along the lines of “Retrieving image, please wait…”, the bot may use sendChatAction with action =
     * upload_photo. The user will see a “sending photo” status for the bot.
     *
     * We only recommend using this method when a response from the bot will take a noticeable amount of time to arrive.
     *
     * @see https://core.telegram.org/bots/api#sendchataction
     * @see https://t.me/imagebot
     *
     * @param integer|string $chat_id                Unique identifier for the target chat or username of the target bot
     *                                               or supergroup in the format @username. Channel chats and channel
     *                                               direct messages chats aren't supported.
     * @param string         $action                 Type of action to broadcast. Choose one, depending on what the user
     *                                               is about to receive: typing for text messages, upload_photo for
     *                                               photos, record_video or upload_video for videos, record_voice or
     *                                               upload_voice for voice notes, upload_document for general files,
     *                                               choose_sticker for stickers, find_location for location data,
     *                                               record_video_note or upload_video_note for video notes.
     * @param string         $business_connection_id Optional. Unique identifier of the business connection on behalf of
     *                                               which the action will be sent
     * @param integer        $message_thread_id      Optional. Unique identifier for the target message thread or topic
     *                                               of a forum; for supergroups and private chats of bots with forum
     *                                               topic mode enabled only
     *
     * @return boolean
     * @throws Exception
     */
    public function sendChatAction(
        $chat_id,
        $action,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'action'], ['business_connection_id', 'message_thread_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the chosen reactions on a message. Service messages of some types can't be reacted to.
     * Automatically forwarded messages from a channel to its discussion group have the same available reactions as
     * messages in the channel. Bots can't use paid reactions. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmessagereaction
     *
     * @param integer|string $chat_id    Unique identifier for the target chat or username of the target bot,
     *                                   supergroup, or channel in the format @username
     * @param integer        $message_id Identifier of the target message. If the message belongs to a media group, the
     *                                   reaction is set to the first non-deleted message in the group instead.
     * @param ReactionType[] $reaction   Optional. A JSON-serialized list of reaction types to set on the message.
     *                                   Currently, as non-premium users, bots can set up to one reaction per message. A
     *                                   custom emoji reaction can be used if it is either already present on the
     *                                   message or explicitly allowed by chat administrators. Paid reactions can't be
     *                                   used by bots.
     * @param boolean        $is_big     Optional. Pass True to set the reaction with a big animation
     *
     * @return boolean
     * @throws Exception
     */
    public function setMessageReaction(
        $chat_id,
        $message_id,
        $reaction = self::DEFAULT_OPTIONAL_VALUE,
        $is_big = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], ['reaction', 'is_big'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get a list of profile pictures for a user. Returns a UserProfilePhotos object.
     *
     * @see https://core.telegram.org/bots/api#getuserprofilephotos
     *
     * @param integer $user_id Unique identifier of the target user
     * @param integer $offset  Optional. Sequential number of the first photo to be returned. By default, all photos are
     *                         returned.
     * @param integer $limit   Optional. Limits the number of photos to be retrieved. Values between 1-100 are accepted.
     *                         Defaults to 100.
     *
     * @return UserProfilePhotos
     * @throws Exception
     */
    public function getUserProfilePhotos(
        $user_id,
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], ['offset', 'limit'], [UserProfilePhotos::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get a list of profile audios for a user. Returns a UserProfileAudios object.
     *
     * @see https://core.telegram.org/bots/api#getuserprofileaudios
     *
     * @param integer $user_id Unique identifier of the target user
     * @param integer $offset  Optional. Sequential number of the first audio to be returned. By default, all audios are
     *                         returned.
     * @param integer $limit   Optional. Limits the number of audios to be retrieved. Values between 1-100 are accepted.
     *                         Defaults to 100.
     *
     * @return UserProfileAudios
     * @throws Exception
     */
    public function getUserProfileAudios(
        $user_id,
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], ['offset', 'limit'], [UserProfileAudios::class]),
            func_get_args()
        );
    }

    /**
     * Changes the emoji status for a given user that previously allowed the bot to manage their emoji status via the
     * Mini App method requestEmojiStatusAccess. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setuseremojistatus
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @param integer $user_id                      Unique identifier of the target user
     * @param string  $emoji_status_custom_emoji_id Optional. Custom emoji identifier of the emoji status to set. Pass
     *                                              an empty string to remove the status.
     * @param integer $emoji_status_expiration_date Optional. Expiration date of the emoji status, if any
     *
     * @return boolean
     * @throws Exception
     */
    public function setUserEmojiStatus(
        $user_id,
        $emoji_status_custom_emoji_id = self::DEFAULT_OPTIONAL_VALUE,
        $emoji_status_expiration_date = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id'],
                ['emoji_status_custom_emoji_id', 'emoji_status_expiration_date'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to get basic information about a file and prepare it for downloading. For the moment, bots can
     * download files of up to 20MB in size. On success, a File object is returned. The file can then be downloaded via
     * the link https://api.telegram.org/file/bot<token>/<file_path>, where <file_path> is taken from the response. It
     * is guaranteed that the link will be valid for at least 1 hour. When the link expires, a new one can be requested
     * by calling getFile again.
     *
     * Note: This function may not preserve the original file name and MIME type. You should save the file's MIME type
     * and name (if available) when the File object is received.
     *
     * @see https://core.telegram.org/bots/api#getfile
     *
     * @param string $file_id File identifier to get information about
     *
     * @return File
     * @throws Exception
     */
    public function getFile($file_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['file_id'], [], [File::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to ban a user in a group, a supergroup or a channel. In the case of supergroups and channels, the
     * user will not be able to return to the chat on their own using invite links, etc., unless unbanned first. The bot
     * must be an administrator in the chat for this to work and must have the appropriate administrator rights. Returns
     * True on success.
     *
     * @see https://core.telegram.org/bots/api#banchatmember
     *
     * @param integer|string $chat_id         Unique identifier for the target group or username of the target
     *                                        supergroup or channel in the format @username
     * @param integer        $user_id         Unique identifier of the target user
     * @param integer        $until_date      Optional. Date when the user will be unbanned; Unix time. If user is
     *                                        banned for more than 366 days or less than 30 seconds from the current
     *                                        time they are considered to be banned forever. Applied for supergroups and
     *                                        channels only.
     * @param boolean        $revoke_messages Optional. Pass True to delete all messages from the chat for the user that
     *                                        is being removed. If False, the user will be able to see messages in the
     *                                        group that were sent before the user was removed. Always True for
     *                                        supergroups and channels.
     *
     * @return boolean
     * @throws Exception
     */
    public function banChatMember(
        $chat_id,
        $user_id,
        $until_date = self::DEFAULT_OPTIONAL_VALUE,
        $revoke_messages = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], ['until_date', 'revoke_messages'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to unban a previously banned user in a supergroup or channel. The user will not return to the
     * group or channel automatically, but will be able to join via link, etc. The bot must be an administrator for this
     * to work. By default, this method guarantees that after the call the user is not a member of the chat, but will be
     * able to join it. So if the user is a member of the chat they will also be removed from the chat. If you don't
     * want this, use the parameter only_if_banned. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unbanchatmember
     *
     * @param integer|string $chat_id        Unique identifier for the target group or username of the target supergroup
     *                                       or channel in the format @username
     * @param integer        $user_id        Unique identifier of the target user
     * @param boolean        $only_if_banned Optional. Do nothing if the user is not banned
     *
     * @return boolean
     * @throws Exception
     */
    public function unbanChatMember($chat_id, $user_id, $only_if_banned = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], ['only_if_banned'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to restrict a user in a supergroup. The bot must be an administrator in the supergroup for this
     * to work and must have the appropriate administrator rights. Pass True for all permissions to lift restrictions
     * from a user. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#restrictchatmember
     *
     * @param integer|string  $chat_id                          Unique identifier for the target chat or username of the
     *                                                          target supergroup in the format @username
     * @param integer         $user_id                          Unique identifier of the target user
     * @param ChatPermissions $permissions                      A JSON-serialized object for new user permissions
     * @param boolean         $use_independent_chat_permissions Optional. Pass True if chat permissions are set
     *                                                          independently. Otherwise, the can_send_other_messages
     *                                                          and can_add_web_page_previews permissions will imply the
     *                                                          can_send_messages, can_send_audios, can_send_documents,
     *                                                          can_send_photos, can_send_videos, can_send_video_notes,
     *                                                          and can_send_voice_notes permissions; the can_send_polls
     *                                                          permission will imply the can_send_messages permission.
     * @param integer         $until_date                       Optional. Date when restrictions will be lifted for the
     *                                                          user; Unix time. If user is restricted for more than 366
     *                                                          days or less than 30 seconds from the current time, they
     *                                                          are considered to be restricted forever.
     *
     * @return boolean
     * @throws Exception
     */
    public function restrictChatMember(
        $chat_id,
        $user_id,
        $permissions,
        $use_independent_chat_permissions = self::DEFAULT_OPTIONAL_VALUE,
        $until_date = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'user_id', 'permissions'],
                ['use_independent_chat_permissions', 'until_date'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to promote or demote a user in a supergroup or a channel. The bot must be an administrator in the
     * chat for this to work and must have the appropriate administrator rights. Pass False for all boolean parameters
     * to demote a user. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#promotechatmember
     *
     * @param integer|string $chat_id                    Unique identifier for the target chat or username of the target
     *                                                   channel in the format @username
     * @param integer        $user_id                    Unique identifier of the target user
     * @param boolean        $is_anonymous               Optional. Pass True if the administrator's presence in the chat
     *                                                   is hidden
     * @param boolean        $can_manage_chat            Optional. Pass True if the administrator can access the chat
     *                                                   event log, get boost list, see hidden supergroup and channel
     *                                                   members, report spam messages, ignore slow mode, and send
     *                                                   messages to the chat without paying Telegram Stars. Implied by
     *                                                   any other administrator privilege.
     * @param boolean        $can_delete_messages        Optional. Pass True if the administrator can delete messages of
     *                                                   other users
     * @param boolean        $can_manage_video_chats     Optional. Pass True if the administrator can manage video chats
     * @param boolean        $can_restrict_members       Optional. Pass True if the administrator can restrict, ban or
     *                                                   unban chat members, or access supergroup statistics. For
     *                                                   backward compatibility, defaults to True for promotions of
     *                                                   channel administrators.
     * @param boolean        $can_promote_members        Optional. Pass True if the administrator can add new
     *                                                   administrators with a subset of their own privileges or demote
     *                                                   administrators that they have promoted, directly or indirectly
     *                                                   (promoted by administrators that were appointed by him)
     * @param boolean        $can_change_info            Optional. Pass True if the administrator can change chat title,
     *                                                   photo and other settings
     * @param boolean        $can_invite_users           Optional. Pass True if the administrator can invite new users
     *                                                   to the chat
     * @param boolean        $can_post_stories           Optional. Pass True if the administrator can post stories to
     *                                                   the chat
     * @param boolean        $can_edit_stories           Optional. Pass True if the administrator can edit stories
     *                                                   posted by other users, post stories to the chat page, pin chat
     *                                                   stories, and access the chat's story archive
     * @param boolean        $can_delete_stories         Optional. Pass True if the administrator can delete stories
     *                                                   posted by other users
     * @param boolean        $can_post_messages          Optional. Pass True if the administrator can post messages in
     *                                                   the channel, approve suggested posts, or access channel
     *                                                   statistics; for channels only
     * @param boolean        $can_edit_messages          Optional. Pass True if the administrator can edit messages of
     *                                                   other users and can pin messages; for channels only
     * @param boolean        $can_pin_messages           Optional. Pass True if the administrator can pin messages; for
     *                                                   supergroups only
     * @param boolean        $can_manage_topics          Optional. Pass True if the user is allowed to create, rename,
     *                                                   close, and reopen forum topics; for supergroups only
     * @param boolean        $can_manage_direct_messages Optional. Pass True if the administrator can manage direct
     *                                                   messages within the channel and decline suggested posts; for
     *                                                   channels only
     * @param boolean        $can_manage_tags            Optional. Pass True if the administrator can edit the tags of
     *                                                   regular members; for groups and supergroups only
     * @param boolean        $can_send_welcome_messages  Optional. Pass True if the administrator can manage chat
     *                                                   welcome messages or directly send them in the case of bots
     *
     * @return boolean
     * @throws Exception
     */
    public function promoteChatMember(
        $chat_id,
        $user_id,
        $is_anonymous = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_chat = self::DEFAULT_OPTIONAL_VALUE,
        $can_delete_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_video_chats = self::DEFAULT_OPTIONAL_VALUE,
        $can_restrict_members = self::DEFAULT_OPTIONAL_VALUE,
        $can_promote_members = self::DEFAULT_OPTIONAL_VALUE,
        $can_change_info = self::DEFAULT_OPTIONAL_VALUE,
        $can_invite_users = self::DEFAULT_OPTIONAL_VALUE,
        $can_post_stories = self::DEFAULT_OPTIONAL_VALUE,
        $can_edit_stories = self::DEFAULT_OPTIONAL_VALUE,
        $can_delete_stories = self::DEFAULT_OPTIONAL_VALUE,
        $can_post_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_edit_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_pin_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_topics = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_direct_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_tags = self::DEFAULT_OPTIONAL_VALUE,
        $can_send_welcome_messages = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'user_id'],
                [
                    'is_anonymous',
                    'can_manage_chat',
                    'can_delete_messages',
                    'can_manage_video_chats',
                    'can_restrict_members',
                    'can_promote_members',
                    'can_change_info',
                    'can_invite_users',
                    'can_post_stories',
                    'can_edit_stories',
                    'can_delete_stories',
                    'can_post_messages',
                    'can_edit_messages',
                    'can_pin_messages',
                    'can_manage_topics',
                    'can_manage_direct_messages',
                    'can_manage_tags',
                    'can_send_welcome_messages',
                ],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to set a custom title for an administrator in a supergroup promoted by the bot. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setchatadministratorcustomtitle
     *
     * @param integer|string $chat_id      Unique identifier for the target chat or username of the target supergroup in
     *                                     the format @username
     * @param integer        $user_id      Unique identifier of the target user
     * @param string         $custom_title New custom title for the administrator; 0-16 characters, emoji are not
     *                                     allowed
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatAdministratorCustomTitle($chat_id, $user_id, $custom_title)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id', 'custom_title'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set a tag for a regular member in a group or a supergroup. The bot must be an administrator in
     * the chat for this to work and must have the can_manage_tags administrator right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setchatmembertag
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     * @param integer        $user_id Unique identifier of the target user
     * @param string         $tag     Optional. New tag for the member; 0-16 characters, emoji are not allowed
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatMemberTag($chat_id, $user_id, $tag = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], ['tag'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to ban a channel chat in a supergroup or a channel. Until the chat is unbanned, the owner of the
     * banned chat won't be able to send messages on behalf of any of their channels. The bot must be an administrator
     * in the supergroup or channel for this to work and must have the appropriate administrator rights. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#banchatsenderchat
     *
     * @param integer|string $chat_id        Unique identifier for the target chat or username of the target channel in
     *                                       the format @username
     * @param integer        $sender_chat_id Unique identifier of the target sender chat
     *
     * @return boolean
     * @throws Exception
     */
    public function banChatSenderChat($chat_id, $sender_chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'sender_chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to unban a previously banned channel chat in a supergroup or channel. The bot must be an
     * administrator for this to work and must have the appropriate administrator rights. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unbanchatsenderchat
     *
     * @param integer|string $chat_id        Unique identifier for the target chat or username of the target channel in
     *                                       the format @username
     * @param integer        $sender_chat_id Unique identifier of the target sender chat
     *
     * @return boolean
     * @throws Exception
     */
    public function unbanChatSenderChat($chat_id, $sender_chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'sender_chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set default chat permissions for all members. The bot must be an administrator in the group or
     * a supergroup for this to work and must have the can_restrict_members administrator rights. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setchatpermissions
     *
     * @param integer|string  $chat_id                          Unique identifier for the target chat or username of the
     *                                                          target supergroup in the format @username
     * @param ChatPermissions $permissions                      A JSON-serialized object for new default chat
     *                                                          permissions
     * @param boolean         $use_independent_chat_permissions Optional. Pass True if chat permissions are set
     *                                                          independently. Otherwise, the can_send_other_messages
     *                                                          and can_add_web_page_previews permissions will imply the
     *                                                          can_send_messages, can_send_audios, can_send_documents,
     *                                                          can_send_photos, can_send_videos, can_send_video_notes,
     *                                                          and can_send_voice_notes permissions; the can_send_polls
     *                                                          permission will imply the can_send_messages permission.
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatPermissions(
        $chat_id,
        $permissions,
        $use_independent_chat_permissions = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'permissions'], ['use_independent_chat_permissions'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to generate a new primary invite link for a chat; any previously generated primary link is
     * revoked. The bot must be an administrator in the chat for this to work and must have the appropriate
     * administrator rights. Returns the new invite link as String on success.
     *
     * Note: Each administrator in a chat generates their own invite links. Bots can't use invite links generated by
     * other administrators. If you want your bot to work with invite links, it will need to generate its own link using
     * exportChatInviteLink or by calling the getChat method. If your bot needs to generate a new primary invite link
     * replacing its previous one, use exportChatInviteLink again.
     *
     * @see https://core.telegram.org/bots/api#exportchatinvitelink
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     *
     * @return string
     * @throws Exception
     */
    public function exportChatInviteLink($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_STRING]),
            func_get_args()
        );
    }

    /**
     * Use this method to create an additional invite link for a chat. The bot must be an administrator in the chat for
     * this to work and must have the appropriate administrator rights. The link can be revoked using the method
     * revokeChatInviteLink. Returns the new invite link as ChatInviteLink object.
     *
     * @see https://core.telegram.org/bots/api#createchatinvitelink
     *
     * @param integer|string $chat_id              Unique identifier for the target chat or username of the target
     *                                             channel in the format @username
     * @param string         $name                 Optional. Invite link name; 0-32 characters
     * @param integer        $expire_date          Optional. Point in time (Unix timestamp) when the link will expire
     * @param integer        $member_limit         Optional. The maximum number of users that can be members of the chat
     *                                             simultaneously after joining the chat via this invite link; 1-99999
     * @param boolean        $creates_join_request Optional. True, if users joining the chat via the link need to be
     *                                             approved by chat administrators. If True, member_limit can't be
     *                                             specified.
     *
     * @return ChatInviteLink
     * @throws Exception
     */
    public function createChatInviteLink(
        $chat_id,
        $name = self::DEFAULT_OPTIONAL_VALUE,
        $expire_date = self::DEFAULT_OPTIONAL_VALUE,
        $member_limit = self::DEFAULT_OPTIONAL_VALUE,
        $creates_join_request = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id'],
                ['name', 'expire_date', 'member_limit', 'creates_join_request'],
                [ChatInviteLink::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit a non-primary invite link created by the bot. The bot must be an administrator in the
     * chat for this to work and must have the appropriate administrator rights. Returns the edited invite link as a
     * ChatInviteLink object.
     *
     * @see https://core.telegram.org/bots/api#editchatinvitelink
     *
     * @param integer|string $chat_id              Unique identifier for the target chat or username of the target
     *                                             channel in the format @username
     * @param string         $invite_link          The invite link to edit
     * @param string         $name                 Optional. Invite link name; 0-32 characters
     * @param integer        $expire_date          Optional. Point in time (Unix timestamp) when the link will expire
     * @param integer        $member_limit         Optional. The maximum number of users that can be members of the chat
     *                                             simultaneously after joining the chat via this invite link; 1-99999
     * @param boolean        $creates_join_request Optional. True, if users joining the chat via the link need to be
     *                                             approved by chat administrators. If True, member_limit can't be
     *                                             specified.
     *
     * @return ChatInviteLink
     * @throws Exception
     */
    public function editChatInviteLink(
        $chat_id,
        $invite_link,
        $name = self::DEFAULT_OPTIONAL_VALUE,
        $expire_date = self::DEFAULT_OPTIONAL_VALUE,
        $member_limit = self::DEFAULT_OPTIONAL_VALUE,
        $creates_join_request = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'invite_link'],
                ['name', 'expire_date', 'member_limit', 'creates_join_request'],
                [ChatInviteLink::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to create a subscription invite link for a channel chat. The bot must have the can_invite_users
     * administrator rights. The link can be edited using the method editChatSubscriptionInviteLink or revoked using the
     * method revokeChatInviteLink. Returns the new invite link as a ChatInviteLink object.
     *
     * @see https://core.telegram.org/bots/api#createchatsubscriptioninvitelink
     * @see https://telegram.org/blog/superchannels-star-reactions-subscriptions#star-subscriptions
     *
     * @param integer|string $chat_id             Unique identifier for the target channel chat or username of the
     *                                            target channel in the format @username
     * @param integer        $subscription_period The number of seconds the subscription will be active for before the
     *                                            next payment. Currently, it must always be 2592000 (30 days).
     * @param integer        $subscription_price  The amount of Telegram Stars a user must pay initially and after each
     *                                            subsequent subscription period to be a member of the chat; 1-10000
     * @param string         $name                Optional. Invite link name; 0-32 characters
     *
     * @return ChatInviteLink
     * @throws Exception
     */
    public function createChatSubscriptionInviteLink(
        $chat_id,
        $subscription_period,
        $subscription_price,
        $name = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'subscription_period', 'subscription_price'], ['name'], [ChatInviteLink::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit a subscription invite link created by the bot. The bot must have the can_invite_users
     * administrator rights. Returns the edited invite link as a ChatInviteLink object.
     *
     * @see https://core.telegram.org/bots/api#editchatsubscriptioninvitelink
     *
     * @param integer|string $chat_id     Unique identifier for the target chat or username of the target channel in the
     *                                    format @username
     * @param string         $invite_link The invite link to edit
     * @param string         $name        Optional. Invite link name; 0-32 characters
     *
     * @return ChatInviteLink
     * @throws Exception
     */
    public function editChatSubscriptionInviteLink($chat_id, $invite_link, $name = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'invite_link'], ['name'], [ChatInviteLink::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to revoke an invite link created by the bot. If the primary link is revoked, a new link is
     * automatically generated. The bot must be an administrator in the chat for this to work and must have the
     * appropriate administrator rights. Returns the revoked invite link as ChatInviteLink object.
     *
     * @see https://core.telegram.org/bots/api#revokechatinvitelink
     *
     * @param integer|string $chat_id     Unique identifier of the target chat or username of the target channel in the
     *                                    format @username
     * @param string         $invite_link The invite link to revoke
     *
     * @return ChatInviteLink
     * @throws Exception
     */
    public function revokeChatInviteLink($chat_id, $invite_link)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'invite_link'], [], [ChatInviteLink::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to approve a chat join request. The bot must be an administrator in the chat for this to work and
     * must have the can_invite_users administrator right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#approvechatjoinrequest
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     * @param integer        $user_id Unique identifier of the target user
     *
     * @return boolean
     * @throws Exception
     */
    public function approveChatJoinRequest($chat_id, $user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to decline a chat join request. The bot must be an administrator in the chat for this to work and
     * must have the can_invite_users administrator right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#declinechatjoinrequest
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     * @param integer        $user_id Unique identifier of the target user
     *
     * @return boolean
     * @throws Exception
     */
    public function declineChatJoinRequest($chat_id, $user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to process a received chat join request query. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#answerchatjoinrequestquery
     *
     * @param string $chat_join_request_query_id Unique identifier of the join request query
     * @param string $result                     Result of the query. Must be either “approve” to allow the user to join
     *                                           the chat, “decline” to disallow the user to join the chat, or “queue”
     *                                           to leave the decision to other administrators.
     *
     * @return boolean
     * @throws Exception
     */
    public function answerChatJoinRequestQuery($chat_join_request_query_id, $result)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_join_request_query_id', 'result'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to process a received chat join request query by showing a Mini App to the user before deciding
     * the outcome. Call answerChatJoinRequestQuery to resolve the join request query based on the user interaction with
     * the Mini App. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#sendchatjoinrequestwebapp
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @param string $chat_join_request_query_id Unique identifier of the join request query
     * @param string $web_app_url                An HTTPS URL of a Web App to be opened with additional data as
     *                                           specified in Initializing Web Apps
     *
     * @return boolean
     * @throws Exception
     */
    public function sendChatJoinRequestWebApp($chat_join_request_query_id, $web_app_url)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_join_request_query_id', 'web_app_url'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set a new profile photo for the chat. Photos can't be changed for private chats. The bot must
     * be an administrator in the chat for this to work and must have the appropriate administrator rights. Returns True
     * on success.
     *
     * @see https://core.telegram.org/bots/api#setchatphoto
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     * @param InputFile      $photo   New chat photo, uploaded using multipart/form-data
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatPhoto($chat_id, $photo)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'photo'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a chat photo. Photos can't be changed for private chats. The bot must be an
     * administrator in the chat for this to work and must have the appropriate administrator rights. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#deletechatphoto
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteChatPhoto($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the title of a chat. Titles can't be changed for private chats. The bot must be an
     * administrator in the chat for this to work and must have the appropriate administrator rights. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setchattitle
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     * @param string         $title   New chat title, 1-128 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatTitle($chat_id, $title)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'title'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the description of a group, a supergroup or a channel. The bot must be an administrator
     * in the chat for this to work and must have the appropriate administrator rights. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setchatdescription
     *
     * @param integer|string $chat_id     Unique identifier for the target chat or username of the target channel in the
     *                                    format @username
     * @param string         $description Optional. New chat description, 0-255 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatDescription($chat_id, $description = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], ['description'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to add a message to the list of pinned messages in a chat. In private chats and channel direct
     * messages chats, all non-service messages can be pinned. Conversely, the bot must be an administrator with the
     * 'can_pin_messages' right or the 'can_edit_messages' right to pin messages in groups and channels respectively.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#pinchatmessage
     *
     * @param integer|string $chat_id                Unique identifier for the target chat or username of the target
     *                                               channel in the format @username
     * @param integer        $message_id             Identifier of a message to pin
     * @param string         $business_connection_id Optional. Unique identifier of the business connection on behalf of
     *                                               which the message will be pinned
     * @param boolean        $disable_notification   Optional. Pass True if it is not necessary to send a notification
     *                                               to all chat members about the new pinned message. Notifications are
     *                                               always disabled in channels and private chats.
     *
     * @return boolean
     * @throws Exception
     */
    public function pinChatMessage(
        $chat_id,
        $message_id,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'message_id'],
                ['business_connection_id', 'disable_notification'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to remove a message from the list of pinned messages in a chat. In private chats and channel
     * direct messages chats, all messages can be unpinned. Conversely, the bot must be an administrator with the
     * 'can_pin_messages' right or the 'can_edit_messages' right to unpin messages in groups and channels respectively.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unpinchatmessage
     *
     * @param integer|string $chat_id                Unique identifier for the target chat or username of the target
     *                                               channel in the format @username
     * @param string         $business_connection_id Optional. Unique identifier of the business connection on behalf of
     *                                               which the message will be unpinned
     * @param integer        $message_id             Optional. Identifier of the message to unpin. Required if
     *                                               business_connection_id is specified. If not specified, the most
     *                                               recent pinned message (by sending date) will be unpinned.
     *
     * @return boolean
     * @throws Exception
     */
    public function unpinChatMessage(
        $chat_id,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], ['business_connection_id', 'message_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to clear the list of pinned messages in a chat. In private chats and channel direct messages
     * chats, no additional rights are required to unpin all pinned messages. Conversely, the bot must be an
     * administrator with the 'can_pin_messages' right or the 'can_edit_messages' right to unpin all pinned messages in
     * groups and channels respectively. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unpinallchatmessages
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target channel in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function unpinAllChatMessages($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method for your bot to leave a group, supergroup or channel. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#leavechat
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup or
     *                                channel in the format @username. Channel direct messages chats aren't supported;
     *                                leave the corresponding channel instead.
     *
     * @return boolean
     * @throws Exception
     */
    public function leaveChat($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get up-to-date information about the chat. Returns a ChatFullInfo object on success.
     *
     * @see https://core.telegram.org/bots/api#getchat
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup or
     *                                channel in the format @username
     *
     * @return ChatFullInfo
     * @throws Exception
     */
    public function getChat($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [ChatFullInfo::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get a list of administrators in a chat. Returns an Array of ChatMember objects.
     *
     * @see https://core.telegram.org/bots/api#getchatadministrators
     *
     * @param integer|string $chat_id     Unique identifier for the target chat or username of the target supergroup or
     *                                    channel in the format @username
     * @param boolean        $return_bots Optional. Pass True to additionally receive all bots that are administrators
     *                                    of the chat. By default, bots other than the current bot are omitted.
     *
     * @return ChatMember[]
     * @throws Exception
     */
    public function getChatAdministrators($chat_id, $return_bots = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], ['return_bots'], [ChatMember::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to get the number of members in a chat. Returns Integer on success.
     *
     * @see https://core.telegram.org/bots/api#getchatmembercount
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup or
     *                                channel in the format @username
     *
     * @return integer
     * @throws Exception
     */
    public function getChatMemberCount($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_INTEGER]),
            func_get_args()
        );
    }

    /**
     * Use this method to get information about a member of a chat. The method is only guaranteed to work for other
     * users if the bot is an administrator in the chat. Returns a ChatMember object on success.
     *
     * @see https://core.telegram.org/bots/api#getchatmember
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup or
     *                                channel in the format @username
     * @param integer        $user_id Unique identifier of the target user
     *
     * @return ChatMember
     * @throws Exception
     */
    public function getChatMember($chat_id, $user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], [], [ChatMember::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the list of backdrops, which can be used as the background of a theme of the screen for
     * sharing a link to a user or a chat. Requires no parameters. Returns a ChatShareThemeBackdrops object.
     *
     * @see https://core.telegram.org/bots/api#getchatsharethemebackdrops
     *
     * @return ChatShareThemeBackdrops
     * @throws Exception
     */
    public function getChatShareThemeBackdrops()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [ChatShareThemeBackdrops::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the last messages from the personal chat (i.e., the chat currently added to their profile)
     * of a given user. On success, an Array of Message objects is returned.
     *
     * @see https://core.telegram.org/bots/api#getuserpersonalchatmessages
     *
     * @param integer $user_id Unique identifier for the target user
     * @param integer $limit   The maximum number of messages to return; 1-20
     *
     * @return Message[]
     * @throws Exception
     */
    public function getUserPersonalChatMessages($user_id, $limit)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'limit'], [], [Message::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to set a new group sticker set for a supergroup. The bot must be an administrator in the chat for
     * this to work and must have the appropriate administrator rights. Use the field can_set_sticker_set optionally
     * returned in getChat requests to check if the bot can use this method. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setchatstickerset
     *
     * @param integer|string $chat_id          Unique identifier for the target chat or username of the target
     *                                         supergroup in the format @username
     * @param string         $sticker_set_name Name of the sticker set to be set as the group sticker set
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatStickerSet($chat_id, $sticker_set_name)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'sticker_set_name'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a group sticker set from a supergroup. The bot must be an administrator in the chat for
     * this to work and must have the appropriate administrator rights. Use the field can_set_sticker_set optionally
     * returned in getChat requests to check if the bot can use this method. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletechatstickerset
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteChatStickerSet($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get custom emoji stickers, which can be used as a forum topic icon by any user. Requires no
     * parameters. Returns an Array of Sticker objects.
     *
     * @see https://core.telegram.org/bots/api#getforumtopiciconstickers
     *
     * @return Sticker[]
     * @throws Exception
     */
    public function getForumTopicIconStickers()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [Sticker::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to create a topic in a forum supergroup chat or a private chat with a user. In the case of a
     * supergroup chat the bot must be an administrator in the chat for this to work and must have the can_manage_topics
     * administrator right. In the case of a private chat, a link to the topic can be created in the format
     * https://t.me/<bot_username>/<message_thread_id>; the link opens the topic only for the user. Returns information
     * about the created topic as a ForumTopic object.
     *
     * @see https://core.telegram.org/bots/api#createforumtopic
     *
     * @param integer|string $chat_id              Unique identifier for the target chat or username of the target
     *                                             supergroup in the format @username
     * @param string         $name                 Topic name, 1-128 characters
     * @param integer        $icon_color           Optional. Color of the topic icon in RGB format. Currently, must be
     *                                             one of 7322096 (0x6FB9F0), 16766590 (0xFFD67E), 13338331 (0xCB86DB),
     *                                             9367192 (0x8EEE98), 16749490 (0xFF93B2), or 16478047 (0xFB6F5F).
     * @param string         $icon_custom_emoji_id Optional. Unique identifier of the custom emoji shown as the topic
     *                                             icon. Use getForumTopicIconStickers to get all allowed custom emoji
     *                                             identifiers.
     *
     * @return ForumTopic
     * @throws Exception
     */
    public function createForumTopic(
        $chat_id,
        $name,
        $icon_color = self::DEFAULT_OPTIONAL_VALUE,
        $icon_custom_emoji_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'name'], ['icon_color', 'icon_custom_emoji_id'], [ForumTopic::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit name and icon of a topic in a forum supergroup chat or a private chat with a user. In the
     * case of a supergroup chat the bot must be an administrator in the chat for this to work and must have the
     * can_manage_topics administrator rights, unless it is the creator of the topic. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#editforumtopic
     *
     * @param integer|string $chat_id              Unique identifier for the target chat or username of the target
     *                                             supergroup in the format @username
     * @param integer        $message_thread_id    Unique identifier for the target message thread of the forum topic
     * @param string         $name                 Optional. New topic name, 0-128 characters. If not specified or
     *                                             empty, the current name of the topic will be kept.
     * @param string         $icon_custom_emoji_id Optional. New unique identifier of the custom emoji shown as the
     *                                             topic icon. Use getForumTopicIconStickers to get all allowed custom
     *                                             emoji identifiers. Pass an empty string to remove the icon. If not
     *                                             specified, the current icon will be kept.
     *
     * @return boolean
     * @throws Exception
     */
    public function editForumTopic(
        $chat_id,
        $message_thread_id,
        $name = self::DEFAULT_OPTIONAL_VALUE,
        $icon_custom_emoji_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_thread_id'], ['name', 'icon_custom_emoji_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to close an open topic in a forum supergroup chat. The bot must be an administrator in the chat
     * for this to work and must have the can_manage_topics administrator rights, unless it is the creator of the topic.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#closeforumtopic
     *
     * @param integer|string $chat_id           Unique identifier for the target chat or username of the target
     *                                          supergroup in the format @username
     * @param integer        $message_thread_id Unique identifier for the target message thread of the forum topic
     *
     * @return boolean
     * @throws Exception
     */
    public function closeForumTopic($chat_id, $message_thread_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_thread_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to reopen a closed topic in a forum supergroup chat. The bot must be an administrator in the chat
     * for this to work and must have the can_manage_topics administrator rights, unless it is the creator of the topic.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#reopenforumtopic
     *
     * @param integer|string $chat_id           Unique identifier for the target chat or username of the target
     *                                          supergroup in the format @username
     * @param integer        $message_thread_id Unique identifier for the target message thread of the forum topic
     *
     * @return boolean
     * @throws Exception
     */
    public function reopenForumTopic($chat_id, $message_thread_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_thread_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a forum topic along with all its messages in a forum supergroup chat or a private chat
     * with a user. In the case of a supergroup chat the bot must be an administrator in the chat for this to work and
     * must have the can_delete_messages administrator rights. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deleteforumtopic
     *
     * @param integer|string $chat_id           Unique identifier for the target chat or username of the target
     *                                          supergroup in the format @username
     * @param integer        $message_thread_id Unique identifier for the target message thread of the forum topic
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteForumTopic($chat_id, $message_thread_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_thread_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to clear the list of pinned messages in a forum topic in a forum supergroup chat or a private
     * chat with a user. In the case of a supergroup chat the bot must be an administrator in the chat for this to work
     * and must have the can_pin_messages administrator right in the supergroup. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unpinallforumtopicmessages
     *
     * @param integer|string $chat_id           Unique identifier for the target chat or username of the target
     *                                          supergroup in the format @username
     * @param integer        $message_thread_id Unique identifier for the target message thread of the forum topic
     *
     * @return boolean
     * @throws Exception
     */
    public function unpinAllForumTopicMessages($chat_id, $message_thread_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_thread_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit the name of the 'General' topic in a forum supergroup chat. The bot must be an
     * administrator in the chat for this to work and must have the can_manage_topics administrator rights. Returns True
     * on success.
     *
     * @see https://core.telegram.org/bots/api#editgeneralforumtopic
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     * @param string         $name    New topic name, 1-128 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function editGeneralForumTopic($chat_id, $name)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'name'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to close an open 'General' topic in a forum supergroup chat. The bot must be an administrator in
     * the chat for this to work and must have the can_manage_topics administrator rights. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#closegeneralforumtopic
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function closeGeneralForumTopic($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to reopen a closed 'General' topic in a forum supergroup chat. The bot must be an administrator
     * in the chat for this to work and must have the can_manage_topics administrator rights. The topic will be
     * automatically unhidden if it was hidden. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#reopengeneralforumtopic
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function reopenGeneralForumTopic($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to hide the 'General' topic in a forum supergroup chat. The bot must be an administrator in the
     * chat for this to work and must have the can_manage_topics administrator rights. The topic will be automatically
     * closed if it was open. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#hidegeneralforumtopic
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function hideGeneralForumTopic($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to unhide the 'General' topic in a forum supergroup chat. The bot must be an administrator in the
     * chat for this to work and must have the can_manage_topics administrator rights. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#unhidegeneralforumtopic
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function unhideGeneralForumTopic($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to clear the list of pinned messages in a General forum topic. The bot must be an administrator
     * in the chat for this to work and must have the can_pin_messages administrator right in the supergroup. Returns
     * True on success.
     *
     * @see https://core.telegram.org/bots/api#unpinallgeneralforumtopicmessages
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target supergroup in the
     *                                format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function unpinAllGeneralForumTopicMessages($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send answers to callback queries sent from inline keyboards or rich messages. The answer will
     * be displayed to the user as a notification at the top of the chat screen or as an alert. On success, True is
     * returned.
     *
     * Alternatively, the user can be redirected to the specified Game URL. For this option to work, you must first
     * create a game for your bot via @BotFather and accept the terms. Otherwise, you may use links like
     * t.me/your_bot?start=XXXX that open your bot with a parameter.
     *
     * @see https://core.telegram.org/bots/api#answercallbackquery
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://t.me/botfather
     *
     * @param string  $callback_query_id Unique identifier for the query to be answered
     * @param string  $text              Optional. Text of the notification. If not specified, nothing will be shown to
     *                                   the user, 0-200 characters.
     * @param boolean $show_alert        Optional. If True, an alert will be shown by the client instead of a
     *                                   notification at the top of the chat screen. Defaults to False.
     * @param string  $url               Optional. URL that will be opened by the user's client. If you have created a
     *                                   Game and accepted the conditions via @BotFather, specify the URL that opens
     *                                   your game - note that this will only work if the query comes from a
     *                                   callback_game button. Otherwise, you may use links like
     *                                   t.me/your_bot?start=XXXX that open your bot with a parameter.
     * @param integer $cache_time        Optional. The maximum amount of time in seconds that the result of the callback
     *                                   query may be cached client-side. Defaults to 0.
     *
     * @return boolean
     * @throws Exception
     */
    public function answerCallbackQuery(
        $callback_query_id,
        $text = self::DEFAULT_OPTIONAL_VALUE,
        $show_alert = self::DEFAULT_OPTIONAL_VALUE,
        $url = self::DEFAULT_OPTIONAL_VALUE,
        $cache_time = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['callback_query_id'], ['text', 'show_alert', 'url', 'cache_time'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send an answer to a query from a widget. The query must be answered within 15 seconds. The
     * answer is received only by the widget that sent the query and doesn't change data of the widget; use
     * editMessageWidgetData or editSharedWidgetData to change it. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#answerwidgetquery
     *
     * @param string $widget_query_id Unique identifier for the query to be answered
     * @param string $data            Optional. Data to be returned to the widget, 0-1024 bytes
     *
     * @return boolean
     * @throws Exception
     */
    public function answerWidgetQuery($widget_query_id, $data = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['widget_query_id'], ['data'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to reply to a received guest message. On success, a SentGuestMessage object is returned.
     *
     * @see https://core.telegram.org/bots/api#answerguestquery
     *
     * @param string            $guest_query_id Unique identifier for the query to be answered
     * @param InlineQueryResult $result         A JSON-serialized object describing the message to be sent
     *
     * @return SentGuestMessage
     * @throws Exception
     */
    public function answerGuestQuery($guest_query_id, $result)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['guest_query_id', 'result'], [], [SentGuestMessage::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the list of boosts added to a chat by a user. Requires administrator rights in the chat.
     * Returns a UserChatBoosts object.
     *
     * @see https://core.telegram.org/bots/api#getuserchatboosts
     *
     * @param integer|string $chat_id Unique identifier for the chat or username of the channel in the format @username
     * @param integer        $user_id Unique identifier of the target user
     *
     * @return UserChatBoosts
     * @throws Exception
     */
    public function getUserChatBoosts($chat_id, $user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'user_id'], [], [UserChatBoosts::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get information about the connection of the bot with a business account. Returns a
     * BusinessConnection object on success.
     *
     * @see https://core.telegram.org/bots/api#getbusinessconnection
     *
     * @param string $business_connection_id Unique identifier of the business connection
     *
     * @return BusinessConnection
     * @throws Exception
     */
    public function getBusinessConnection($business_connection_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id'], [], [BusinessConnection::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the token of a managed bot. Returns the token as String on success.
     *
     * @see https://core.telegram.org/bots/api#getmanagedbottoken
     *
     * @param integer $user_id User identifier of the managed bot whose token will be returned
     *
     * @return string
     * @throws Exception
     */
    public function getManagedBotToken($user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], [], [Method::TYPE_STRING]),
            func_get_args()
        );
    }

    /**
     * Use this method to revoke the current token of a managed bot and generate a new one. Returns the new token as
     * String on success.
     *
     * @see https://core.telegram.org/bots/api#replacemanagedbottoken
     *
     * @param integer $user_id User identifier of the managed bot whose token will be replaced
     *
     * @return string
     * @throws Exception
     */
    public function replaceManagedBotToken($user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], [], [Method::TYPE_STRING]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the access settings of a managed bot. Returns a BotAccessSettings object on success.
     *
     * @see https://core.telegram.org/bots/api#getmanagedbotaccesssettings
     *
     * @param integer $user_id User identifier of the managed bot whose access settings will be returned
     *
     * @return BotAccessSettings
     * @throws Exception
     */
    public function getManagedBotAccessSettings($user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], [], [BotAccessSettings::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the access settings of a managed bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmanagedbotaccesssettings
     *
     * @param integer   $user_id              User identifier of the managed bot whose access settings will be changed
     * @param boolean   $is_access_restricted Pass True if only selected users can access the bot. The bot's owner can
     *                                        always access it.
     * @param integer[] $added_user_ids       Optional. A JSON-serialized list of up to 10 identifiers of users who will
     *                                        have access to the bot in addition to its owner. Ignored if
     *                                        is_access_restricted is False.
     *
     * @return boolean
     * @throws Exception
     */
    public function setManagedBotAccessSettings(
        $user_id,
        $is_access_restricted,
        $added_user_ids = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'is_access_restricted'], ['added_user_ids'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change settings of the bot. Settings that aren't specified remain unchanged. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setmysettings
     * @see https://core.telegram.org/bots/api#inline-mode
     * @see https://core.telegram.org/bots/features#privacy-mode
     *
     * @param boolean $supports_inline_queries           Optional. Pass True to enable inline mode for the bot or False
     *                                                   to disable it
     * @param string  $inline_query_placeholder          Optional. New placeholder for inline queries, which is shown in
     *                                                   the input field after the bot's username. Pass an empty string
     *                                                   to use the default placeholder.
     * @param boolean $needs_inline_query_location       Optional. Pass True to request the location of the user with
     *                                                   every inline query to the bot or False to stop requesting it
     * @param integer $inline_feedback_share_denominator Optional. Denominator of the share of chosen inline results
     *                                                   received by the bot; the bot receives 1 out of
     *                                                   inline_feedback_share_denominator chosen results. Must be one
     *                                                   of 1, 10, 100, or 1000. Pass 0 to stop receiving chosen inline
     *                                                   results.
     * @param boolean $can_join_groups                   Optional. Pass True to allow adding the bot to groups or False
     *                                                   to disallow it
     * @param boolean $can_read_all_group_messages       Optional. Pass True to disable privacy mode for the bot or
     *                                                   False to enable it
     * @param boolean $can_connect_to_business           Optional. Pass True to allow connecting the bot to user
     *                                                   accounts to manage them or False to disallow it
     * @param boolean $can_manage_bots                   Optional. Pass True to allow creating other bots that will be
     *                                                   controlled by the bot or False to disallow it
     * @param boolean $supports_guest_queries            Optional. Pass True to allow guest queries to the bot from
     *                                                   chats it isn't a member of or False to disallow them
     * @param boolean $supports_join_request_queries     Optional. Pass True to allow assigning the bot to process join
     *                                                   request queries or False to disallow it
     * @param boolean $has_topics_enabled                Optional. Pass True to enable forum topic mode in private chats
     *                                                   with the bot or False to disable it
     * @param boolean $allows_users_to_create_topics     Optional. Pass True to allow users to create and delete topics
     *                                                   in private chats with the bot or False to disallow it
     * @param boolean $has_topic_sidebar                 Optional. Pass True to show topics in private chats with the
     *                                                   bot in a sidebar or False to stop showing them in a sidebar
     * @param boolean $can_communicate_with_bots         Optional. Pass True to allow the bot to communicate with other
     *                                                   bots in groups, private chats, and through business accounts or
     *                                                   False to disallow it
     * @param string  $callback_query_mode               Optional. Mode in which the bot receives callback queries from
     *                                                   buttons in messages sent by the bot. Must be one of “default”
     *                                                   (the field message is always used and contains an
     *                                                   InaccessibleMessage if the message is inaccessible to the bot),
     *                                                   “auto” (the field inline_message_id is used instead of the
     *                                                   field message if the message is inaccessible to the bot; the
     *                                                   field message can still contain an inaccessible message if the
     *                                                   message has just been deleted), or “inline” (the field
     *                                                   inline_message_id is always used instead of the field message).
     *
     * @return boolean
     * @throws Exception
     */
    public function setMySettings(
        $supports_inline_queries = self::DEFAULT_OPTIONAL_VALUE,
        $inline_query_placeholder = self::DEFAULT_OPTIONAL_VALUE,
        $needs_inline_query_location = self::DEFAULT_OPTIONAL_VALUE,
        $inline_feedback_share_denominator = self::DEFAULT_OPTIONAL_VALUE,
        $can_join_groups = self::DEFAULT_OPTIONAL_VALUE,
        $can_read_all_group_messages = self::DEFAULT_OPTIONAL_VALUE,
        $can_connect_to_business = self::DEFAULT_OPTIONAL_VALUE,
        $can_manage_bots = self::DEFAULT_OPTIONAL_VALUE,
        $supports_guest_queries = self::DEFAULT_OPTIONAL_VALUE,
        $supports_join_request_queries = self::DEFAULT_OPTIONAL_VALUE,
        $has_topics_enabled = self::DEFAULT_OPTIONAL_VALUE,
        $allows_users_to_create_topics = self::DEFAULT_OPTIONAL_VALUE,
        $has_topic_sidebar = self::DEFAULT_OPTIONAL_VALUE,
        $can_communicate_with_bots = self::DEFAULT_OPTIONAL_VALUE,
        $callback_query_mode = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                [
                    'supports_inline_queries',
                    'inline_query_placeholder',
                    'needs_inline_query_location',
                    'inline_feedback_share_denominator',
                    'can_join_groups',
                    'can_read_all_group_messages',
                    'can_connect_to_business',
                    'can_manage_bots',
                    'supports_guest_queries',
                    'supports_join_request_queries',
                    'has_topics_enabled',
                    'allows_users_to_create_topics',
                    'has_topic_sidebar',
                    'can_communicate_with_bots',
                    'callback_query_mode',
                ],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to change the list of the bot's commands. See this manual for more details about bot commands.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmycommands
     * @see https://core.telegram.org/bots/features#commands
     *
     * @param BotCommand[]    $commands      A JSON-serialized list of bot commands to be set as the list of the bot's
     *                                       commands. At most 100 commands can be specified.
     * @param BotCommandScope $scope         Optional. A JSON-serialized object, describing scope of users for which the
     *                                       commands are relevant. Defaults to BotCommandScopeDefault.
     * @param string          $language_code Optional. A two-letter ISO 639-1 language code. If empty, commands will be
     *                                       applied to all users from the given scope, for whose language there are no
     *                                       dedicated commands.
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyCommands(
        $commands,
        $scope = self::DEFAULT_OPTIONAL_VALUE,
        $language_code = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['commands'], ['scope', 'language_code'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete the list of the bot's commands for the given scope and user language. After deletion,
     * higher level commands will be shown to affected users. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletemycommands
     * @see https://core.telegram.org/bots/api#determining-list-of-commands
     *
     * @param BotCommandScope $scope         Optional. A JSON-serialized object, describing scope of users for which the
     *                                       commands are relevant. Defaults to BotCommandScopeDefault.
     * @param string          $language_code Optional. A two-letter ISO 639-1 language code. If empty, commands will be
     *                                       applied to all users from the given scope, for whose language there are no
     *                                       dedicated commands.
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteMyCommands(
        $scope = self::DEFAULT_OPTIONAL_VALUE,
        $language_code = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['scope', 'language_code'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current list of the bot's commands for the given scope and user language. Returns an
     * Array of BotCommand objects. If commands aren't set, an empty list is returned.
     *
     * @see https://core.telegram.org/bots/api#getmycommands
     *
     * @param BotCommandScope $scope         Optional. A JSON-serialized object, describing scope of users. Defaults to
     *                                       BotCommandScopeDefault.
     * @param string          $language_code Optional. A two-letter ISO 639-1 language code or an empty string
     *
     * @return BotCommand[]
     * @throws Exception
     */
    public function getMyCommands($scope = self::DEFAULT_OPTIONAL_VALUE, $language_code = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['scope', 'language_code'], [BotCommand::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to change the bot's name. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmyname
     *
     * @param string $name          Optional. New bot name; 0-64 characters. Pass an empty string to remove the
     *                              dedicated name for the given language.
     * @param string $language_code Optional. A two-letter ISO 639-1 language code. If empty, the name will be shown to
     *                              all users for whose language there is no dedicated name.
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyName($name = self::DEFAULT_OPTIONAL_VALUE, $language_code = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['name', 'language_code'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current bot name for the given user language. Returns BotName on success.
     *
     * @see https://core.telegram.org/bots/api#getmyname
     *
     * @param string $language_code Optional. A two-letter ISO 639-1 language code or an empty string
     *
     * @return BotName
     * @throws Exception
     */
    public function getMyName($language_code = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['language_code'], [BotName::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the bot's description, which is shown in the chat with the bot if the chat is empty.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmydescription
     *
     * @param string $description   Optional. New bot description; 0-512 characters. Pass an empty string to remove the
     *                              dedicated description for the given language.
     * @param string $language_code Optional. A two-letter ISO 639-1 language code. If empty, the description will be
     *                              applied to all users for whose language there is no dedicated description.
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyDescription(
        $description = self::DEFAULT_OPTIONAL_VALUE,
        $language_code = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['description', 'language_code'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current bot description for the given user language. Returns BotDescription on
     * success.
     *
     * @see https://core.telegram.org/bots/api#getmydescription
     *
     * @param string $language_code Optional. A two-letter ISO 639-1 language code or an empty string
     *
     * @return BotDescription
     * @throws Exception
     */
    public function getMyDescription($language_code = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['language_code'], [BotDescription::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the bot's short description, which is shown on the bot's profile page and is sent
     * together with the link when users share the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmyshortdescription
     *
     * @param string $short_description Optional. New short description for the bot; 0-120 characters. Pass an empty
     *                                  string to remove the dedicated short description for the given language.
     * @param string $language_code     Optional. A two-letter ISO 639-1 language code. If empty, the short description
     *                                  will be applied to all users for whose language there is no dedicated short
     *                                  description.
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyShortDescription(
        $short_description = self::DEFAULT_OPTIONAL_VALUE,
        $language_code = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['short_description', 'language_code'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current bot short description for the given user language. Returns BotShortDescription
     * on success.
     *
     * @see https://core.telegram.org/bots/api#getmyshortdescription
     *
     * @param string $language_code Optional. A two-letter ISO 639-1 language code or an empty string
     *
     * @return BotShortDescription
     * @throws Exception
     */
    public function getMyShortDescription($language_code = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['language_code'], [BotShortDescription::class]),
            func_get_args()
        );
    }

    /**
     * Changes the profile photo of the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmyprofilephoto
     *
     * @param InputProfilePhoto $photo The new profile photo to set
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyProfilePhoto($photo)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['photo'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Removes the profile photo of the bot. Requires no parameters. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#removemyprofilephoto
     *
     * @return boolean
     * @throws Exception
     */
    public function removeMyProfilePhoto()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the bot's menu button in a private chat, or the default menu button. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setchatmenubutton
     *
     * @param integer    $chat_id     Optional. Unique identifier for the target private chat. If not specified, the
     *                                bot's default menu button will be changed.
     * @param MenuButton $menu_button Optional. A JSON-serialized object for the bot's new menu button. Defaults to
     *                                MenuButtonDefault.
     *
     * @return boolean
     * @throws Exception
     */
    public function setChatMenuButton(
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $menu_button = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['chat_id', 'menu_button'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current value of the bot's menu button in a private chat, or the default menu button.
     * Returns MenuButton on success.
     *
     * @see https://core.telegram.org/bots/api#getchatmenubutton
     *
     * @param integer $chat_id Optional. Unique identifier for the target private chat. If not specified, the bot's
     *                         default menu button will be returned.
     *
     * @return MenuButton
     * @throws Exception
     */
    public function getChatMenuButton($chat_id = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['chat_id'], [MenuButton::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the default administrator rights requested by the bot when it's added as an
     * administrator to groups or channels. These rights will be suggested to users, but they are free to modify the
     * list before adding the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setmydefaultadministratorrights
     *
     * @param ChatAdministratorRights $rights       Optional. A JSON-serialized object describing new default
     *                                              administrator rights. If not specified, the default administrator
     *                                              rights will be cleared.
     * @param boolean                 $for_channels Optional. Pass True to change the default administrator rights of
     *                                              the bot in channels. Otherwise, the default administrator rights of
     *                                              the bot for groups and supergroups will be changed.
     *
     * @return boolean
     * @throws Exception
     */
    public function setMyDefaultAdministratorRights(
        $rights = self::DEFAULT_OPTIONAL_VALUE,
        $for_channels = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method([], ['rights', 'for_channels'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to get the current default administrator rights of the bot. Returns ChatAdministratorRights on
     * success.
     *
     * @see https://core.telegram.org/bots/api#getmydefaultadministratorrights
     *
     * @param boolean $for_channels Optional. Pass True to get default administrator rights of the bot in channels.
     *                              Otherwise, default administrator rights of the bot for groups and supergroups will
     *                              be returned.
     *
     * @return ChatAdministratorRights
     * @throws Exception
     */
    public function getMyDefaultAdministratorRights($for_channels = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['for_channels'], [ChatAdministratorRights::class]),
            func_get_args()
        );
    }

    /**
     * Returns the list of gifts that can be sent by the bot to users and channel chats. Requires no parameters. Returns
     * a Gifts object.
     *
     * @see https://core.telegram.org/bots/api#getavailablegifts
     *
     * @return Gifts
     * @throws Exception
     */
    public function getAvailableGifts()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [Gifts::class]),
            func_get_args()
        );
    }

    /**
     * Sends a gift to the given user or channel chat. The gift can't be converted to Telegram Stars by the receiver.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#sendgift
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param string          $gift_id         Identifier of the gift; limited gifts can't be sent to channel chats
     * @param integer         $user_id         Optional. Required if chat_id is not specified. Unique identifier of the
     *                                         target user who will receive the gift.
     * @param integer|string  $chat_id         Optional. Required if user_id is not specified. Unique identifier for the
     *                                         chat that will receive the gift or username of the channel in the format
     *                                         @username.
     * @param boolean         $pay_for_upgrade Optional. Pass True to pay for the gift upgrade from the bot's balance,
     *                                         thereby making the upgrade free for the receiver
     * @param string          $text            Optional. Text that will be shown along with the gift; 0-128 characters
     * @param string          $text_parse_mode Optional. Mode for parsing entities in the text. See formatting options
     *                                         for more details. Entities other than “bold”, “italic”, “underline”,
     *                                         “strikethrough”, “spoiler”, “custom_emoji”, and “date_time” are ignored.
     * @param MessageEntity[] $text_entities   Optional. A JSON-serialized list of special entities that appear in the
     *                                         gift text. It can be specified instead of text_parse_mode. Entities other
     *                                         than “bold”, “italic”, “underline”, “strikethrough”, “spoiler”,
     *                                         “custom_emoji”, and “date_time” are ignored.
     *
     * @return boolean
     * @throws Exception
     */
    public function sendGift(
        $gift_id,
        $user_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $pay_for_upgrade = self::DEFAULT_OPTIONAL_VALUE,
        $text = self::DEFAULT_OPTIONAL_VALUE,
        $text_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $text_entities = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['gift_id'],
                ['user_id', 'chat_id', 'pay_for_upgrade', 'text', 'text_parse_mode', 'text_entities'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Gifts a Telegram Premium subscription to the given user. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#giftpremiumsubscription
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param integer         $user_id         Unique identifier of the target user who will receive a Telegram Premium
     *                                         subscription
     * @param integer         $month_count     Number of months the Telegram Premium subscription will be active for the
     *                                         user; must be one of 3, 6, or 12
     * @param integer         $star_count      Number of Telegram Stars to pay for the Telegram Premium subscription;
     *                                         must be 1000 for 3 months, 1500 for 6 months, and 2500 for 12 months
     * @param string          $text            Optional. Text that will be shown along with the service message about
     *                                         the subscription; 0-128 characters
     * @param string          $text_parse_mode Optional. Mode for parsing entities in the text. See formatting options
     *                                         for more details. Entities other than “bold”, “italic”, “underline”,
     *                                         “strikethrough”, “spoiler”, “custom_emoji”, and “date_time” are ignored.
     * @param MessageEntity[] $text_entities   Optional. A JSON-serialized list of special entities that appear in the
     *                                         gift text. It can be specified instead of text_parse_mode. Entities other
     *                                         than “bold”, “italic”, “underline”, “strikethrough”, “spoiler”,
     *                                         “custom_emoji”, and “date_time” are ignored.
     *
     * @return boolean
     * @throws Exception
     */
    public function giftPremiumSubscription(
        $user_id,
        $month_count,
        $star_count,
        $text = self::DEFAULT_OPTIONAL_VALUE,
        $text_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $text_entities = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id', 'month_count', 'star_count'],
                ['text', 'text_parse_mode', 'text_entities'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Verifies a user on behalf of the organization which is represented by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#verifyuser
     * @see https://telegram.org/verify#third-party-verification
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param integer         $user_id                       Unique identifier of the target user
     * @param string          $custom_description            Optional. Custom description for the verification; 0-70
     *                                                       characters. Must be empty if the organization isn't allowed
     *                                                       to provide a custom verification description.
     * @param string          $custom_description_parse_mode Optional. Mode for parsing entities in the custom
     *                                                       description. See formatting options for more details. Only
     *                                                       “text_link” entities are supported.
     * @param MessageEntity[] $custom_description_entities   Optional. A JSON-serialized list of special entities that
     *                                                       appear in the custom description, which can be specified
     *                                                       instead of custom_description_parse_mode. Only “text_link”
     *                                                       entities are supported.
     *
     * @return boolean
     * @throws Exception
     */
    public function verifyUser(
        $user_id,
        $custom_description = self::DEFAULT_OPTIONAL_VALUE,
        $custom_description_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $custom_description_entities = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id'],
                ['custom_description', 'custom_description_parse_mode', 'custom_description_entities'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Verifies a chat on behalf of the organization which is represented by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#verifychat
     * @see https://telegram.org/verify#third-party-verification
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param integer|string  $chat_id                       Unique identifier for the target chat or username of the
     *                                                       target bot, supergroup, or channel in the format @username.
     *                                                       Channel direct messages chats can't be verified.
     * @param string          $custom_description            Optional. Custom description for the verification; 0-70
     *                                                       characters. Must be empty if the organization isn't allowed
     *                                                       to provide a custom verification description.
     * @param string          $custom_description_parse_mode Optional. Mode for parsing entities in the custom
     *                                                       description. See formatting options for more details. Only
     *                                                       “text_link” entities are supported.
     * @param MessageEntity[] $custom_description_entities   Optional. A JSON-serialized list of special entities that
     *                                                       appear in the custom description, which can be specified
     *                                                       instead of custom_description_parse_mode. Only “text_link”
     *                                                       entities are supported.
     *
     * @return boolean
     * @throws Exception
     */
    public function verifyChat(
        $chat_id,
        $custom_description = self::DEFAULT_OPTIONAL_VALUE,
        $custom_description_parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $custom_description_entities = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id'],
                ['custom_description', 'custom_description_parse_mode', 'custom_description_entities'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Removes verification from a user who is currently verified on behalf of the organization represented by the bot.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#removeuserverification
     * @see https://telegram.org/verify#third-party-verification
     *
     * @param integer $user_id Unique identifier of the target user
     *
     * @return boolean
     * @throws Exception
     */
    public function removeUserVerification($user_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Removes verification from a chat that is currently verified on behalf of the organization represented by the bot.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#removechatverification
     * @see https://telegram.org/verify#third-party-verification
     *
     * @param integer|string $chat_id Unique identifier for the target chat or username of the target bot or channel in
     *                                the format @username
     *
     * @return boolean
     * @throws Exception
     */
    public function removeChatVerification($chat_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Marks incoming message as read on behalf of a business account. Requires the can_read_messages business bot
     * right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#readbusinessmessage
     *
     * @param string  $business_connection_id Unique identifier of the business connection on behalf of which to read
     *                                        the message
     * @param integer $chat_id                Unique identifier of the chat in which the message was received. The chat
     *                                        must have been active in the last 24 hours.
     * @param integer $message_id             Unique identifier of the message to mark as read
     *
     * @return boolean
     * @throws Exception
     */
    public function readBusinessMessage($business_connection_id, $chat_id, $message_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'chat_id', 'message_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Delete messages on behalf of a business account. Requires the can_delete_sent_messages business bot right to
     * delete messages sent by the bot itself, or the can_delete_all_messages business bot right to delete any message.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletebusinessmessages
     *
     * @param string    $business_connection_id Unique identifier of the business connection on behalf of which to
     *                                          delete the messages
     * @param integer[] $message_ids            A JSON-serialized list of 1-100 identifiers of messages to delete. All
     *                                          messages must be from the same chat. See deleteMessage for limitations
     *                                          on which messages can be deleted.
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteBusinessMessages($business_connection_id, $message_ids)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'message_ids'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Changes the first and last name of a managed business account. Requires the can_change_name business bot right.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setbusinessaccountname
     *
     * @param string $business_connection_id Unique identifier of the business connection
     * @param string $first_name             The new value of the first name for the business account; 1-64 characters
     * @param string $last_name              Optional. The new value of the last name for the business account; 0-64
     *                                       characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setBusinessAccountName(
        $business_connection_id,
        $first_name,
        $last_name = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'first_name'], ['last_name'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Changes the username of a managed business account. Requires the can_change_username business bot right. Returns
     * True on success.
     *
     * @see https://core.telegram.org/bots/api#setbusinessaccountusername
     *
     * @param string $business_connection_id Unique identifier of the business connection
     * @param string $username               Optional. The new value of the username for the business account; 0-32
     *                                       characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setBusinessAccountUsername($business_connection_id, $username = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id'], ['username'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Changes the bio of a managed business account. Requires the can_change_bio business bot right. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#setbusinessaccountbio
     *
     * @param string $business_connection_id Unique identifier of the business connection
     * @param string $bio                    Optional. The new value of the bio for the business account; 0-140
     *                                       characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setBusinessAccountBio($business_connection_id, $bio = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id'], ['bio'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Changes the profile photo of a managed business account. Requires the can_edit_profile_photo business bot right.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setbusinessaccountprofilephoto
     *
     * @param string            $business_connection_id Unique identifier of the business connection
     * @param InputProfilePhoto $photo                  The new profile photo to set
     * @param boolean           $is_public              Optional. Pass True to set the public photo, which will be
     *                                                  visible even if the main photo is hidden by the business
     *                                                  account's privacy settings. An account can have only one public
     *                                                  photo.
     *
     * @return boolean
     * @throws Exception
     */
    public function setBusinessAccountProfilePhoto(
        $business_connection_id,
        $photo,
        $is_public = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'photo'], ['is_public'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Removes the current profile photo of a managed business account. Requires the can_edit_profile_photo business bot
     * right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#removebusinessaccountprofilephoto
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param boolean $is_public              Optional. Pass True to remove the public photo, which is visible even if
     *                                        the main photo is hidden by the business account's privacy settings. After
     *                                        the main photo is removed, the previous profile photo (if present) becomes
     *                                        the main photo.
     *
     * @return boolean
     * @throws Exception
     */
    public function removeBusinessAccountProfilePhoto(
        $business_connection_id,
        $is_public = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id'], ['is_public'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Changes the privacy settings pertaining to incoming gifts in a managed business account. Requires the
     * can_change_gift_settings business bot right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setbusinessaccountgiftsettings
     *
     * @param string            $business_connection_id Unique identifier of the business connection
     * @param boolean           $show_gift_button       Pass True if a button for sending a gift to the user or by the
     *                                                  business account must always be shown in the input field
     * @param AcceptedGiftTypes $accepted_gift_types    Types of gifts accepted by the business account
     *
     * @return boolean
     * @throws Exception
     */
    public function setBusinessAccountGiftSettings($business_connection_id, $show_gift_button, $accepted_gift_types)
    {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'show_gift_button', 'accepted_gift_types'],
                [],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Returns the amount of Telegram Stars owned by a managed business account. Requires the can_view_gifts_and_stars
     * business bot right. Returns StarAmount on success.
     *
     * @see https://core.telegram.org/bots/api#getbusinessaccountstarbalance
     *
     * @param string $business_connection_id Unique identifier of the business connection
     *
     * @return StarAmount
     * @throws Exception
     */
    public function getBusinessAccountStarBalance($business_connection_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id'], [], [StarAmount::class]),
            func_get_args()
        );
    }

    /**
     * Transfers Telegram Stars from the business account balance to the bot's balance. Requires the can_transfer_stars
     * business bot right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#transferbusinessaccountstars
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param integer $star_count             Number of Telegram Stars to transfer; 1-10000
     *
     * @return boolean
     * @throws Exception
     */
    public function transferBusinessAccountStars($business_connection_id, $star_count)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'star_count'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Returns the gifts received and owned by a managed business account. Requires the can_view_gifts_and_stars
     * business bot right. Returns OwnedGifts on success.
     *
     * @see https://core.telegram.org/bots/api#getbusinessaccountgifts
     *
     * @param string  $business_connection_id         Unique identifier of the business connection
     * @param boolean $exclude_unsaved                Optional. Pass True to exclude gifts that aren't saved to the
     *                                                account's profile page
     * @param boolean $exclude_saved                  Optional. Pass True to exclude gifts that are saved to the
     *                                                account's profile page
     * @param boolean $exclude_unlimited              Optional. Pass True to exclude gifts that can be purchased an
     *                                                unlimited number of times
     * @param boolean $exclude_limited_upgradable     Optional. Pass True to exclude gifts that can be purchased a
     *                                                limited number of times and can be upgraded to unique
     * @param boolean $exclude_limited_non_upgradable Optional. Pass True to exclude gifts that can be purchased a
     *                                                limited number of times and can't be upgraded to unique
     * @param boolean $exclude_unique                 Optional. Pass True to exclude unique gifts
     * @param boolean $exclude_from_blockchain        Optional. Pass True to exclude gifts that were assigned from the
     *                                                TON blockchain and can't be resold or transferred in Telegram
     * @param boolean $sort_by_price                  Optional. Pass True to sort results by gift price instead of send
     *                                                date. Sorting is applied before pagination.
     * @param string  $offset                         Optional. Offset of the first entry to return as received from the
     *                                                previous request; use empty string to get the first chunk of
     *                                                results
     * @param integer $limit                          Optional. The maximum number of gifts to be returned; 1-100.
     *                                                Defaults to 100.
     *
     * @return OwnedGifts
     * @throws Exception
     */
    public function getBusinessAccountGifts(
        $business_connection_id,
        $exclude_unsaved = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_saved = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_unlimited = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_non_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_unique = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_from_blockchain = self::DEFAULT_OPTIONAL_VALUE,
        $sort_by_price = self::DEFAULT_OPTIONAL_VALUE,
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id'],
                [
                    'exclude_unsaved',
                    'exclude_saved',
                    'exclude_unlimited',
                    'exclude_limited_upgradable',
                    'exclude_limited_non_upgradable',
                    'exclude_unique',
                    'exclude_from_blockchain',
                    'sort_by_price',
                    'offset',
                    'limit',
                ],
                [OwnedGifts::class]
            ),
            func_get_args()
        );
    }

    /**
     * Returns the gifts owned and hosted by a user. Returns OwnedGifts on success.
     *
     * @see https://core.telegram.org/bots/api#getusergifts
     *
     * @param integer $user_id                        Unique identifier of the user
     * @param boolean $exclude_unlimited              Optional. Pass True to exclude gifts that can be purchased an
     *                                                unlimited number of times
     * @param boolean $exclude_limited_upgradable     Optional. Pass True to exclude gifts that can be purchased a
     *                                                limited number of times and can be upgraded to unique
     * @param boolean $exclude_limited_non_upgradable Optional. Pass True to exclude gifts that can be purchased a
     *                                                limited number of times and can't be upgraded to unique
     * @param boolean $exclude_from_blockchain        Optional. Pass True to exclude gifts that were assigned from the
     *                                                TON blockchain and can't be resold or transferred in Telegram
     * @param boolean $exclude_unique                 Optional. Pass True to exclude unique gifts
     * @param boolean $sort_by_price                  Optional. Pass True to sort results by gift price instead of send
     *                                                date. Sorting is applied before pagination.
     * @param string  $offset                         Optional. Offset of the first entry to return as received from the
     *                                                previous request; use an empty string to get the first chunk of
     *                                                results
     * @param integer $limit                          Optional. The maximum number of gifts to be returned; 1-100.
     *                                                Defaults to 100.
     *
     * @return OwnedGifts
     * @throws Exception
     */
    public function getUserGifts(
        $user_id,
        $exclude_unlimited = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_non_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_from_blockchain = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_unique = self::DEFAULT_OPTIONAL_VALUE,
        $sort_by_price = self::DEFAULT_OPTIONAL_VALUE,
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id'],
                [
                    'exclude_unlimited',
                    'exclude_limited_upgradable',
                    'exclude_limited_non_upgradable',
                    'exclude_from_blockchain',
                    'exclude_unique',
                    'sort_by_price',
                    'offset',
                    'limit',
                ],
                [OwnedGifts::class]
            ),
            func_get_args()
        );
    }

    /**
     * Returns the gifts owned by a chat. Returns OwnedGifts on success.
     *
     * @see https://core.telegram.org/bots/api#getchatgifts
     *
     * @param integer|string $chat_id                        Unique identifier for the target chat or username of the
     *                                                       target channel in the format @username
     * @param boolean        $exclude_unsaved                Optional. Pass True to exclude gifts that aren't saved to
     *                                                       the chat's profile page. Always True, unless the bot has
     *                                                       the can_post_messages administrator right in the channel.
     * @param boolean        $exclude_saved                  Optional. Pass True to exclude gifts that are saved to the
     *                                                       chat's profile page. Always False, unless the bot has the
     *                                                       can_post_messages administrator right in the channel.
     * @param boolean        $exclude_unlimited              Optional. Pass True to exclude gifts that can be purchased
     *                                                       an unlimited number of times
     * @param boolean        $exclude_limited_upgradable     Optional. Pass True to exclude gifts that can be purchased
     *                                                       a limited number of times and can be upgraded to unique
     * @param boolean        $exclude_limited_non_upgradable Optional. Pass True to exclude gifts that can be purchased
     *                                                       a limited number of times and can't be upgraded to unique
     * @param boolean        $exclude_from_blockchain        Optional. Pass True to exclude gifts that were assigned
     *                                                       from the TON blockchain and can't be resold or transferred
     *                                                       in Telegram
     * @param boolean        $exclude_unique                 Optional. Pass True to exclude unique gifts
     * @param boolean        $sort_by_price                  Optional. Pass True to sort results by gift price instead
     *                                                       of send date. Sorting is applied before pagination.
     * @param string         $offset                         Optional. Offset of the first entry to return as received
     *                                                       from the previous request; use an empty string to get the
     *                                                       first chunk of results
     * @param integer        $limit                          Optional. The maximum number of gifts to be returned;
     *                                                       1-100. Defaults to 100.
     *
     * @return OwnedGifts
     * @throws Exception
     */
    public function getChatGifts(
        $chat_id,
        $exclude_unsaved = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_saved = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_unlimited = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_limited_non_upgradable = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_from_blockchain = self::DEFAULT_OPTIONAL_VALUE,
        $exclude_unique = self::DEFAULT_OPTIONAL_VALUE,
        $sort_by_price = self::DEFAULT_OPTIONAL_VALUE,
        $offset = self::DEFAULT_OPTIONAL_VALUE,
        $limit = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id'],
                [
                    'exclude_unsaved',
                    'exclude_saved',
                    'exclude_unlimited',
                    'exclude_limited_upgradable',
                    'exclude_limited_non_upgradable',
                    'exclude_from_blockchain',
                    'exclude_unique',
                    'sort_by_price',
                    'offset',
                    'limit',
                ],
                [OwnedGifts::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to get information about a unique gift by its name. Returns a UniqueGift object on success.
     *
     * @see https://core.telegram.org/bots/api#getuniquegift
     *
     * @param string $name Unique name of the gift
     *
     * @return UniqueGift
     * @throws Exception
     */
    public function getUniqueGift($name)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name'], [], [UniqueGift::class]),
            func_get_args()
        );
    }

    /**
     * Converts a given regular gift to Telegram Stars. Requires the can_convert_gifts_to_stars business bot right.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#convertgifttostars
     *
     * @param string $business_connection_id Unique identifier of the business connection
     * @param string $owned_gift_id          Unique identifier of the regular gift that should be converted to Telegram
     *                                       Stars
     *
     * @return boolean
     * @throws Exception
     */
    public function convertGiftToStars($business_connection_id, $owned_gift_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'owned_gift_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Upgrades a given regular gift to a unique gift. Requires the can_transfer_and_upgrade_gifts business bot right.
     * Additionally requires the can_transfer_stars business bot right if the upgrade is paid. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#upgradegift
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param string  $owned_gift_id          Unique identifier of the regular gift that should be upgraded to a unique
     *                                        one
     * @param boolean $keep_original_details  Optional. Pass True to keep the original gift text, sender and receiver in
     *                                        the upgraded gift
     * @param integer $star_count             Optional. The amount of Telegram Stars that will be paid for the upgrade
     *                                        from the business account balance. If gift.prepaid_upgrade_star_count > 0,
     *                                        then pass 0, otherwise, the can_transfer_stars business bot right is
     *                                        required and gift.upgrade_star_count must be passed.
     *
     * @return boolean
     * @throws Exception
     */
    public function upgradeGift(
        $business_connection_id,
        $owned_gift_id,
        $keep_original_details = self::DEFAULT_OPTIONAL_VALUE,
        $star_count = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'owned_gift_id'],
                ['keep_original_details', 'star_count'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Transfers an owned unique gift to another user. Requires the can_transfer_and_upgrade_gifts business bot right.
     * Requires can_transfer_stars business bot right if the transfer is paid. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#transfergift
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param string  $owned_gift_id          Unique identifier of the regular gift that should be transferred
     * @param integer $new_owner_chat_id      Unique identifier of the chat which will own the gift. The chat must be
     *                                        active in the last 24 hours.
     * @param integer $star_count             Optional. The amount of Telegram Stars that will be paid for the transfer
     *                                        from the business account balance. If positive, then the
     *                                        can_transfer_stars business bot right is required.
     *
     * @return boolean
     * @throws Exception
     */
    public function transferGift(
        $business_connection_id,
        $owned_gift_id,
        $new_owner_chat_id,
        $star_count = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'owned_gift_id', 'new_owner_chat_id'],
                ['star_count'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Deletes a regular gift owned by a managed business account without receiving Telegram Stars for it. Requires the
     * can_convert_gifts_to_stars business bot right. The gift can be deleted only if it isn't limited (the field
     * total_count of the Gift is omitted) and wasn't refunded. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletebusinessaccountgift
     *
     * @param string $business_connection_id Unique identifier of the business connection
     * @param string $owned_gift_id          Unique identifier of the regular gift that should be deleted
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteBusinessAccountGift($business_connection_id, $owned_gift_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'owned_gift_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Posts a story on behalf of a managed business account. Requires the can_manage_stories business bot right.
     * Returns Story on success.
     *
     * @see https://core.telegram.org/bots/api#poststory
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param string            $business_connection_id Unique identifier of the business connection
     * @param InputStoryContent $content                Content of the story
     * @param integer           $active_period          Period after which the story is moved to the archive, in
     *                                                  seconds; must be one of 6 * 3600, 12 * 3600, 86400, or 2 * 86400
     * @param string            $caption                Optional. Caption of the story, 0-2048 characters after entities
     *                                                  parsing
     * @param string            $parse_mode             Optional. Mode for parsing entities in the story caption. See
     *                                                  formatting options for more details.
     * @param MessageEntity[]   $caption_entities       Optional. A JSON-serialized list of special entities that appear
     *                                                  in the caption, which can be specified instead of parse_mode
     * @param StoryArea[]       $areas                  Optional. A JSON-serialized list of clickable areas to be shown
     *                                                  on the story
     * @param boolean           $post_to_chat_page      Optional. Pass True to keep the story accessible after it
     *                                                  expires
     * @param boolean           $protect_content        Optional. Pass True if the content of the story must be
     *                                                  protected from forwarding and screenshotting
     *
     * @return Story
     * @throws Exception
     */
    public function postStory(
        $business_connection_id,
        $content,
        $active_period,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $areas = self::DEFAULT_OPTIONAL_VALUE,
        $post_to_chat_page = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'content', 'active_period'],
                ['caption', 'parse_mode', 'caption_entities', 'areas', 'post_to_chat_page', 'protect_content'],
                [Story::class]
            ),
            func_get_args()
        );
    }

    /**
     * Reposts a story on behalf of a business account from another business account. Both business accounts must be
     * managed by the same bot, and the story on the source account must have been posted (or reposted) by the bot.
     * Requires the can_manage_stories business bot right for both business accounts. Returns Story on success.
     *
     * @see https://core.telegram.org/bots/api#repoststory
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param integer $from_chat_id           Unique identifier of the chat which posted the story that should be
     *                                        reposted
     * @param integer $from_story_id          Unique identifier of the story that should be reposted
     * @param integer $active_period          Period after which the story is moved to the archive, in seconds; must be
     *                                        one of 6 * 3600, 12 * 3600, 86400, or 2 * 86400
     * @param boolean $post_to_chat_page      Optional. Pass True to keep the story accessible after it expires
     * @param boolean $protect_content        Optional. Pass True if the content of the story must be protected from
     *                                        forwarding and screenshotting
     *
     * @return Story
     * @throws Exception
     */
    public function repostStory(
        $business_connection_id,
        $from_chat_id,
        $from_story_id,
        $active_period,
        $post_to_chat_page = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'from_chat_id', 'from_story_id', 'active_period'],
                ['post_to_chat_page', 'protect_content'],
                [Story::class]
            ),
            func_get_args()
        );
    }

    /**
     * Edits a story previously posted by the bot on behalf of a managed business account. Requires the
     * can_manage_stories business bot right. Returns Story on success.
     *
     * @see https://core.telegram.org/bots/api#editstory
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @param string            $business_connection_id Unique identifier of the business connection
     * @param integer           $story_id               Unique identifier of the story to edit
     * @param InputStoryContent $content                Content of the story
     * @param string            $caption                Optional. Caption of the story, 0-2048 characters after entities
     *                                                  parsing
     * @param string            $parse_mode             Optional. Mode for parsing entities in the story caption. See
     *                                                  formatting options for more details.
     * @param MessageEntity[]   $caption_entities       Optional. A JSON-serialized list of special entities that appear
     *                                                  in the caption, which can be specified instead of parse_mode
     * @param StoryArea[]       $areas                  Optional. A JSON-serialized list of clickable areas to be shown
     *                                                  on the story
     *
     * @return Story
     * @throws Exception
     */
    public function editStory(
        $business_connection_id,
        $story_id,
        $content,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $areas = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'story_id', 'content'],
                ['caption', 'parse_mode', 'caption_entities', 'areas'],
                [Story::class]
            ),
            func_get_args()
        );
    }

    /**
     * Deletes a story previously posted by the bot on behalf of a managed business account. Requires the
     * can_manage_stories business bot right. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletestory
     *
     * @param string  $business_connection_id Unique identifier of the business connection
     * @param integer $story_id               Unique identifier of the story to delete
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteStory($business_connection_id, $story_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['business_connection_id', 'story_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set the result of an interaction with a Web App and send a corresponding message on behalf of
     * the user to the chat from which the query originated. On success, a SentWebAppMessage object is returned.
     *
     * @see https://core.telegram.org/bots/api#answerwebappquery
     * @see https://core.telegram.org/bots/webapps
     *
     * @param string            $web_app_query_id Unique identifier for the query to be answered
     * @param InlineQueryResult $result           A JSON-serialized object describing the message to be sent
     *
     * @return SentWebAppMessage
     * @throws Exception
     */
    public function answerWebAppQuery($web_app_query_id, $result)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['web_app_query_id', 'result'], [], [SentWebAppMessage::class]),
            func_get_args()
        );
    }

    /**
     * Stores a message that can be sent by a user of a Mini App. Returns a PreparedInlineMessage object.
     *
     * @see https://core.telegram.org/bots/api#savepreparedinlinemessage
     *
     * @param integer           $user_id             Unique identifier of the target user that can use the prepared
     *                                               message
     * @param InlineQueryResult $result              A JSON-serialized object describing the message to be sent
     * @param boolean           $allow_user_chats    Optional. Pass True if the message can be sent to private chats
     *                                               with users
     * @param boolean           $allow_bot_chats     Optional. Pass True if the message can be sent to private chats
     *                                               with bots
     * @param boolean           $allow_group_chats   Optional. Pass True if the message can be sent to group and
     *                                               supergroup chats
     * @param boolean           $allow_channel_chats Optional. Pass True if the message can be sent to channel chats
     *
     * @return PreparedInlineMessage
     * @throws Exception
     */
    public function savePreparedInlineMessage(
        $user_id,
        $result,
        $allow_user_chats = self::DEFAULT_OPTIONAL_VALUE,
        $allow_bot_chats = self::DEFAULT_OPTIONAL_VALUE,
        $allow_group_chats = self::DEFAULT_OPTIONAL_VALUE,
        $allow_channel_chats = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id', 'result'],
                ['allow_user_chats', 'allow_bot_chats', 'allow_group_chats', 'allow_channel_chats'],
                [PreparedInlineMessage::class]
            ),
            func_get_args()
        );
    }

    /**
     * Stores a keyboard button that can be used by a user within a Mini App. Returns a PreparedKeyboardButton object.
     *
     * @see https://core.telegram.org/bots/api#savepreparedkeyboardbutton
     *
     * @param integer        $user_id Unique identifier of the target user that can use the button
     * @param KeyboardButton $button  A JSON-serialized object describing the button to be saved. The button must be of
     *                                the type request_users, request_chat, or request_managed_bot.
     *
     * @return PreparedKeyboardButton
     * @throws Exception
     */
    public function savePreparedKeyboardButton($user_id, $button)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'button'], [], [PreparedKeyboardButton::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit text, rich and game messages. On success, if the edited message is not an inline message,
     * the edited Message is returned, otherwise True is returned. Note that business messages that were not sent by the
     * bot and do not contain an inline keyboard can only be edited within 48 hours from the time they were sent.
     *
     * @see https://core.telegram.org/bots/api#editmessagetext
     * @see https://core.telegram.org/bots/api#games
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $text                   Optional. New text of the message, 1-4096 characters after
     *                                                     entity parsing; required if rich_message isn't specified
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                Optional. Required if inline_message_id is not specified.
     *                                                     Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id             Optional. Required if inline_message_id is not specified.
     *                                                     Identifier of the message to edit.
     * @param string               $inline_message_id      Optional. Required if chat_id and message_id are not
     *                                                     specified. Identifier of the inline message.
     * @param string               $parse_mode             Optional. Mode for parsing entities in the message text. See
     *                                                     formatting options for more details.
     * @param MessageEntity[]      $entities               Optional. A JSON-serialized list of special entities that
     *                                                     appear in message text, which can be specified instead of
     *                                                     parse_mode
     * @param LinkPreviewOptions   $link_preview_options   Optional. Link preview generation options for the message
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for an inline keyboard
     * @param InputRichMessage     $rich_message           Optional. New rich content of the message; required if text
     *                                                     isn't specified. Direct upload of new files and explicit
     *                                                     upload of files by a URL isn't supported when an inline
     *                                                     message is edited.
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function editMessageText(
        $text,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $entities = self::DEFAULT_OPTIONAL_VALUE,
        $link_preview_options = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $rich_message = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                [
                    'text',
                    'business_connection_id',
                    'chat_id',
                    'message_id',
                    'inline_message_id',
                    'parse_mode',
                    'entities',
                    'link_preview_options',
                    'reply_markup',
                    'rich_message',
                ],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit captions of messages. On success, if the edited message is not an inline message, the
     * edited Message is returned, otherwise True is returned. Note that business messages that were not sent by the bot
     * and do not contain an inline keyboard can only be edited within 48 hours from the time they were sent.
     *
     * @see https://core.telegram.org/bots/api#editmessagecaption
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $business_connection_id   Optional. Unique identifier of the business connection on
     *                                                       behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                  Optional. Required if inline_message_id is not specified.
     *                                                       Unique identifier for the target chat or username of the
     *                                                       target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id               Optional. Required if inline_message_id is not specified.
     *                                                       Identifier of the message to edit.
     * @param string               $inline_message_id        Optional. Required if chat_id and message_id are not
     *                                                       specified. Identifier of the inline message.
     * @param string               $caption                  Optional. New caption of the message, 0-1024 characters
     *                                                       after entities parsing
     * @param string               $parse_mode               Optional. Mode for parsing entities in the message caption.
     *                                                       See formatting options for more details.
     * @param MessageEntity[]      $caption_entities         Optional. A JSON-serialized list of special entities that
     *                                                       appear in the caption, which can be specified instead of
     *                                                       parse_mode
     * @param boolean              $show_caption_above_media Optional. Pass True if the caption must be shown above the
     *                                                       message media. Supported only for animation, photo and
     *                                                       video messages.
     * @param InlineKeyboardMarkup $reply_markup             Optional. A JSON-serialized object for an inline keyboard
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function editMessageCaption(
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                [
                    'business_connection_id',
                    'chat_id',
                    'message_id',
                    'inline_message_id',
                    'caption',
                    'parse_mode',
                    'caption_entities',
                    'show_caption_above_media',
                    'reply_markup',
                ],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit animation, audio, document, live photo, photo, or video messages, or to replace a text or
     * a rich message with a media. If a message is part of a message album, then it can be edited only to an audio for
     * audio albums, only to a document for document albums and to a photo, a live photo, or a video otherwise. When an
     * inline message is edited, a new file can't be uploaded; use a previously uploaded file via its file_id or specify
     * a URL. On success, if the edited message is not an inline message, the edited Message is returned, otherwise True
     * is returned. Note that business messages that were not sent by the bot and do not contain an inline keyboard can
     * only be edited within 48 hours from the time they were sent.
     *
     * @see https://core.telegram.org/bots/api#editmessagemedia
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param InputMedia           $media                  A JSON-serialized object for the new media content of the
     *                                                     message
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                Optional. Required if inline_message_id is not specified.
     *                                                     Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id             Optional. Required if inline_message_id is not specified.
     *                                                     Identifier of the message to edit.
     * @param string               $inline_message_id      Optional. Required if chat_id and message_id are not
     *                                                     specified. Identifier of the inline message.
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for a new inline keyboard
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function editMessageMedia(
        $media,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['media'],
                ['business_connection_id', 'chat_id', 'message_id', 'inline_message_id', 'reply_markup'],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit live location messages. A location can be edited until its live_period expires or editing
     * is explicitly disabled by a call to stopMessageLiveLocation. On success, if the edited message is not an inline
     * message, the edited Message is returned, otherwise True is returned.
     *
     * @see https://core.telegram.org/bots/api#editmessagelivelocation
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param float                $latitude               Latitude of new location
     * @param float                $longitude              Longitude of new location
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                Optional. Required if inline_message_id is not specified.
     *                                                     Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id             Optional. Required if inline_message_id is not specified.
     *                                                     Identifier of the message to edit.
     * @param string               $inline_message_id      Optional. Required if chat_id and message_id are not
     *                                                     specified. Identifier of the inline message.
     * @param integer              $live_period            Optional. New period in seconds during which the location can
     *                                                     be updated, starting from the message send date. If
     *                                                     0x7FFFFFFF is specified, then the location can be updated
     *                                                     forever. Otherwise, the new value must not exceed the current
     *                                                     live_period by more than a day, and the live location
     *                                                     expiration date must remain within the next 90 days. If not
     *                                                     specified, then live_period remains unchanged.
     * @param float                $horizontal_accuracy    Optional. The radius of uncertainty for the location,
     *                                                     measured in meters; 0-1500
     * @param integer              $heading                Optional. Direction in which the user is moving, in degrees.
     *                                                     Must be between 1 and 360 if specified.
     * @param integer              $proximity_alert_radius Optional. The maximum distance for proximity alerts about
     *                                                     approaching another chat member, in meters. Must be between 1
     *                                                     and 100000 if specified.
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for a new inline keyboard
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function editMessageLiveLocation(
        $latitude,
        $longitude,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $live_period = self::DEFAULT_OPTIONAL_VALUE,
        $horizontal_accuracy = self::DEFAULT_OPTIONAL_VALUE,
        $heading = self::DEFAULT_OPTIONAL_VALUE,
        $proximity_alert_radius = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['latitude', 'longitude'],
                [
                    'business_connection_id',
                    'chat_id',
                    'message_id',
                    'inline_message_id',
                    'live_period',
                    'horizontal_accuracy',
                    'heading',
                    'proximity_alert_radius',
                    'reply_markup',
                ],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to stop updating a live location message before live_period expires. On success, if the message
     * is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @see https://core.telegram.org/bots/api#stopmessagelivelocation
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                Optional. Required if inline_message_id is not specified.
     *                                                     Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id             Optional. Required if inline_message_id is not specified.
     *                                                     Identifier of the message with live location to stop.
     * @param string               $inline_message_id      Optional. Required if chat_id and message_id are not
     *                                                     specified. Identifier of the inline message.
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for a new inline keyboard
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function stopMessageLiveLocation(
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                ['business_connection_id', 'chat_id', 'message_id', 'inline_message_id', 'reply_markup'],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit a checklist on behalf of a connected business account. On success, the edited Message is
     * returned.
     *
     * @see https://core.telegram.org/bots/api#editmessagechecklist
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $business_connection_id Unique identifier of the business connection on behalf of
     *                                                     which the message will be sent
     * @param integer|string       $chat_id                Unique identifier for the target chat or username of the
     *                                                     target bot in the format @username
     * @param integer              $message_id             Unique identifier for the target message
     * @param InputChecklist       $checklist              A JSON-serialized object for the new checklist
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for the new inline
     *                                                     keyboard for the message
     *
     * @return Message
     * @throws Exception
     */
    public function editMessageChecklist(
        $business_connection_id,
        $chat_id,
        $message_id,
        $checklist,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['business_connection_id', 'chat_id', 'message_id', 'checklist'],
                ['reply_markup'],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit data of a widget in a message sent by the bot or via the bot (for inline bots). Public
     * data of a shared widget can be changed at most once per second. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editmessagewidgetdata
     *
     * @param integer|string $chat_id           Optional. Required if inline_message_id is not specified. Unique
     *                                          identifier for the target chat or username of the target supergroup in
     *                                          the format @username.
     * @param integer        $message_id        Optional. Required if inline_message_id is not specified. Identifier of
     *                                          the message with the widget.
     * @param string         $inline_message_id Optional. Required if chat_id and message_id are not specified.
     *                                          Identifier of the inline message.
     * @param string         $public_data       Optional. New public data of the widget, 0-1024 bytes; pass an empty
     *                                          string to remove the public data. If omitted, then the public data isn't
     *                                          changed.
     * @param string         $chat_data         Optional. New data of the widget, which is specific to the message,
     *                                          0-1024 bytes; pass an empty string to remove the data. If omitted, then
     *                                          the data isn't changed.
     *
     * @return boolean
     * @throws Exception
     */
    public function editMessageWidgetData(
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $public_data = self::DEFAULT_OPTIONAL_VALUE,
        $chat_data = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                ['chat_id', 'message_id', 'inline_message_id', 'public_data', 'chat_data'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit public data of a shared widget created by the bot. A shared widget can be edited at most
     * once per second. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editsharedwidgetdata
     *
     * @param string  $widget_id   Unique identifier of the shared widget
     * @param string  $public_data New public data of the widget, 0-1024 bytes; pass an empty string to remove the
     *                             public data
     * @param integer $cache_time  Optional. The maximum amount of time in seconds that the public data of the widget
     *                             may be cached client-side; 5-3600. If omitted, then the current value is kept, which
     *                             is 30 by default.
     *
     * @return boolean
     * @throws Exception
     */
    public function editSharedWidgetData($widget_id, $public_data, $cache_time = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['widget_id', 'public_data'], ['cache_time'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit only the reply markup of messages. On success, if the edited message is not an inline
     * message, the edited Message is returned, otherwise True is returned. Note that business messages that were not
     * sent by the bot and do not contain an inline keyboard can only be edited within 48 hours from the time they were
     * sent.
     *
     * @see https://core.telegram.org/bots/api#editmessagereplymarkup
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param integer|string       $chat_id                Optional. Required if inline_message_id is not specified.
     *                                                     Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username.
     * @param integer              $message_id             Optional. Required if inline_message_id is not specified.
     *                                                     Identifier of the message to edit.
     * @param string               $inline_message_id      Optional. Required if chat_id and message_id are not
     *                                                     specified. Identifier of the inline message.
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for an inline keyboard
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function editMessageReplyMarkup(
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                [],
                ['business_connection_id', 'chat_id', 'message_id', 'inline_message_id', 'reply_markup'],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to stop a poll which was sent by the bot. On success, the stopped Poll is returned.
     *
     * @see https://core.telegram.org/bots/api#stoppoll
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id                Unique identifier for the target chat or username of the
     *                                                     target bot, supergroup, or channel in the format @username
     * @param integer              $message_id             Identifier of the original message with the poll
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message to be edited was sent
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for a new message inline
     *                                                     keyboard
     *
     * @return Poll
     * @throws Exception
     */
    public function stopPoll(
        $chat_id,
        $message_id,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], ['business_connection_id', 'reply_markup'], [Poll::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to edit an ephemeral text or rich message. Note that it is not guaranteed that the user will
     * receive the message edit event, especially if they are offline. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editephemeralmessagetext
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id              Unique identifier for the target chat or username of the target
     *                                                   supergroup in the format @username
     * @param integer              $receiver_user_id     Identifier of the user who received the message
     * @param integer              $ephemeral_message_id Identifier of the ephemeral message to edit
     * @param string               $text                 Optional. New text of the message, 1-4096 characters after
     *                                                   entity parsing; required if rich_message isn't specified
     * @param string               $parse_mode           Optional. Mode for parsing entities in the message text. See
     *                                                   formatting options for more details.
     * @param MessageEntity[]      $entities             Optional. A JSON-serialized list of special entities that
     *                                                   appear in message text, which can be specified instead of
     *                                                   parse_mode
     * @param InputRichMessage     $rich_message         Optional. New rich content of the message; required if text
     *                                                   isn't specified
     * @param LinkPreviewOptions   $link_preview_options Optional. Link preview generation options for the message
     * @param InlineKeyboardMarkup $reply_markup         Optional. A JSON-serialized object for an inline keyboard
     *
     * @return boolean
     * @throws Exception
     */
    public function editEphemeralMessageText(
        $chat_id,
        $receiver_user_id,
        $ephemeral_message_id,
        $text = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $entities = self::DEFAULT_OPTIONAL_VALUE,
        $rich_message = self::DEFAULT_OPTIONAL_VALUE,
        $link_preview_options = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'receiver_user_id', 'ephemeral_message_id'],
                ['text', 'parse_mode', 'entities', 'rich_message', 'link_preview_options', 'reply_markup'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit the media of an ephemeral message. Note that it is not guaranteed that the user will
     * receive the message edit event, especially if they are offline. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editephemeralmessagemedia
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id              Unique identifier for the target chat or username of the target
     *                                                   supergroup in the format @username
     * @param integer              $receiver_user_id     Identifier of the user who received the message
     * @param integer              $ephemeral_message_id Identifier of the ephemeral message to edit
     * @param InputMedia           $media                A JSON-serialized object for the new media content of the
     *                                                   message
     * @param InlineKeyboardMarkup $reply_markup         Optional. A JSON-serialized object for an inline keyboard
     *
     * @return boolean
     * @throws Exception
     */
    public function editEphemeralMessageMedia(
        $chat_id,
        $receiver_user_id,
        $ephemeral_message_id,
        $media,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'receiver_user_id', 'ephemeral_message_id', 'media'],
                ['reply_markup'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit the caption of an ephemeral message. Note that it is not guaranteed that the user will
     * receive the message edit event, especially if they are offline. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editephemeralmessagecaption
     * @see https://core.telegram.org/bots/api#formatting-options
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id                  Unique identifier for the target chat or username of the
     *                                                       target supergroup in the format @username
     * @param integer              $receiver_user_id         Identifier of the user who received the message
     * @param integer              $ephemeral_message_id     Identifier of the ephemeral message to edit
     * @param string               $caption                  Optional. New caption of the message, 0-1024 characters
     *                                                       after entities parsing
     * @param string               $parse_mode               Optional. Mode for parsing entities in the message caption.
     *                                                       See formatting options for more details.
     * @param MessageEntity[]      $caption_entities         Optional. A JSON-serialized list of special entities that
     *                                                       appear in the caption, which can be specified instead of
     *                                                       parse_mode
     * @param boolean              $show_caption_above_media Optional. Pass True if the caption must be shown above the
     *                                                       message media. Supported only for animation, photo and
     *                                                       video messages.
     * @param InlineKeyboardMarkup $reply_markup             Optional. A JSON-serialized object for an inline keyboard
     *
     * @return boolean
     * @throws Exception
     */
    public function editEphemeralMessageCaption(
        $chat_id,
        $receiver_user_id,
        $ephemeral_message_id,
        $caption = self::DEFAULT_OPTIONAL_VALUE,
        $parse_mode = self::DEFAULT_OPTIONAL_VALUE,
        $caption_entities = self::DEFAULT_OPTIONAL_VALUE,
        $show_caption_above_media = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'receiver_user_id', 'ephemeral_message_id'],
                ['caption', 'parse_mode', 'caption_entities', 'show_caption_above_media', 'reply_markup'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to edit only the reply markup of an ephemeral message. Note that it is not guaranteed that the
     * user will receive the message edit event, especially if they are offline. On success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#editephemeralmessagereplymarkup
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id              Unique identifier for the target chat or username of the target
     *                                                   supergroup in the format @username
     * @param integer              $receiver_user_id     Identifier of the user who received the message
     * @param integer              $ephemeral_message_id Identifier of the ephemeral message to edit
     * @param InlineKeyboardMarkup $reply_markup         Optional. A JSON-serialized object for an inline keyboard
     *
     * @return boolean
     * @throws Exception
     */
    public function editEphemeralMessageReplyMarkup(
        $chat_id,
        $receiver_user_id,
        $ephemeral_message_id,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'receiver_user_id', 'ephemeral_message_id'],
                ['reply_markup'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to approve a suggested post in a direct messages chat. The bot must have the 'can_post_messages'
     * administrator right in the corresponding channel chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#approvesuggestedpost
     *
     * @param integer $chat_id    Unique identifier for the target direct messages chat
     * @param integer $message_id Identifier of a suggested post message to approve
     * @param integer $send_date  Optional. Point in time (Unix timestamp) when the post is expected to be published;
     *                            omit if the date has already been specified when the suggested post was created. If
     *                            specified, then the date must be not more than 2678400 seconds (30 days) in the
     *                            future.
     *
     * @return boolean
     * @throws Exception
     */
    public function approveSuggestedPost($chat_id, $message_id, $send_date = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], ['send_date'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to decline a suggested post in a direct messages chat. The bot must have the
     * 'can_manage_direct_messages' administrator right in the corresponding channel chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#declinesuggestedpost
     *
     * @param integer $chat_id    Unique identifier for the target direct messages chat
     * @param integer $message_id Identifier of a suggested post message to decline
     * @param string  $comment    Optional. Comment for the creator of the suggested post; 0-128 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function declineSuggestedPost($chat_id, $message_id, $comment = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], ['comment'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a message, including service messages, with the following limitations:
     *  - A message can only be deleted if it was sent less than 48 hours ago.
     *  - Service messages about a supergroup, channel, or forum topic creation can't be deleted.
     *  - A dice message in a private chat can only be deleted if it was sent more than 24 hours ago.
     *  - Bots can delete outgoing messages in private chats, groups, and supergroups.
     *  - Bots can delete incoming messages in private chats.
     *  - Bots granted can_post_messages permissions can delete outgoing messages in channels.
     *  - If the bot is an administrator of a group, it can delete any message there.
     *  - If the bot has can_delete_messages administrator right in a supergroup or a channel, it can delete any message
     *    there.
     *  - If the bot has can_manage_direct_messages administrator right in a channel, it can delete any message in the
     *    corresponding direct messages chat.
     * Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletemessage
     *
     * @param integer|string $chat_id    Unique identifier for the target chat or username of the target bot,
     *                                   supergroup, or channel in the format @username
     * @param integer        $message_id Identifier of the message to delete
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteMessage($chat_id, $message_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete multiple messages simultaneously. If some of the specified messages can't be found,
     * they are skipped. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletemessages
     *
     * @param integer|string $chat_id     Unique identifier for the target chat or username of the target bot,
     *                                    supergroup, or channel in the format @username
     * @param integer[]      $message_ids A JSON-serialized list of 1-100 identifiers of messages to delete. See
     *                                    deleteMessage for limitations on which messages can be deleted.
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteMessages($chat_id, $message_ids)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_ids'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete an ephemeral message. Note that it is not guaranteed that the user will receive the
     * message deletion event, especially if they are offline. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deleteephemeralmessage
     *
     * @param integer|string $chat_id              Unique identifier for the target chat or username of the target
     *                                             supergroup in the format @username
     * @param integer        $receiver_user_id     Identifier of the user who received the message
     * @param integer        $ephemeral_message_id Identifier of the ephemeral message to delete
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteEphemeralMessage($chat_id, $receiver_user_id, $ephemeral_message_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'receiver_user_id', 'ephemeral_message_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to remove a reaction from a message in a group or a supergroup chat. The bot must have the
     * 'can_delete_messages' administrator right in the chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletemessagereaction
     *
     * @param integer|string $chat_id       Unique identifier for the target chat or username of the target supergroup
     *                                      in the format @username
     * @param integer        $message_id    Identifier of the target message
     * @param integer        $user_id       Optional. Identifier of the user whose reaction will be removed, if the
     *                                      reaction was added by a user
     * @param integer        $actor_chat_id Optional. Identifier of the chat whose reaction will be removed, if the
     *                                      reaction was added by a chat
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteMessageReaction(
        $chat_id,
        $message_id,
        $user_id = self::DEFAULT_OPTIONAL_VALUE,
        $actor_chat_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id', 'message_id'], ['user_id', 'actor_chat_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to remove up to 10000 recent reactions in a group or a supergroup chat added by a given user or
     * chat. The bot must have the 'can_delete_messages' administrator right in the chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deleteallmessagereactions
     *
     * @param integer|string $chat_id       Unique identifier for the target chat or username of the target supergroup
     *                                      in the format @username
     * @param integer        $user_id       Optional. Identifier of the user whose reactions will be removed, if the
     *                                      reactions were added by a user
     * @param integer        $actor_chat_id Optional. Identifier of the chat whose reactions will be removed, if the
     *                                      reactions were added by a chat
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteAllMessageReactions(
        $chat_id,
        $user_id = self::DEFAULT_OPTIONAL_VALUE,
        $actor_chat_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['chat_id'], ['user_id', 'actor_chat_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send static .WEBP, animated .TGS, or video .WEBM stickers. On success, the sent Message is
     * returned.
     *
     * @see https://core.telegram.org/bots/api#sendsticker
     * @see https://telegram.org/blog/animated-stickers
     * @see https://telegram.org/blog/video-stickers-better-reactions
     * @see https://core.telegram.org/bots/api#sending-files
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param InputFile|string                                                        $sticker
     *        Sticker to send. Pass a file_id as String to send a file that exists on the Telegram servers
     *        (recommended), pass an HTTP URL as a String for Telegram to get a .WEBP sticker from the Internet, or
     *        upload a new .WEBP, .TGS, or .WEBM sticker using multipart/form-data. More information on Sending Files ».
     *        Video and animated stickers can't be sent via an HTTP URL.
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param string                                                                  $emoji
     *        Optional. Emoji associated with the sticker; only for just uploaded stickers
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     *
     * @return Message
     * @throws Exception
     */
    public function sendSticker(
        $chat_id,
        $sticker,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $emoji = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['sticker'],
                [
                    'chat_id',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'emoji',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ],
                [Message::class],
                false,
                [
                    'chat_id',
                    'sticker',
                    'business_connection_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'emoji',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                    'ephemeral_message_parameters',
                ]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to get a sticker set. On success, a StickerSet object is returned.
     *
     * @see https://core.telegram.org/bots/api#getstickerset
     *
     * @param string $name Name of the sticker set
     *
     * @return StickerSet
     * @throws Exception
     */
    public function getStickerSet($name)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name'], [], [StickerSet::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to get information about custom emoji stickers by their identifiers. Returns an Array of Sticker
     * objects.
     *
     * @see https://core.telegram.org/bots/api#getcustomemojistickers
     *
     * @param string[] $custom_emoji_ids A JSON-serialized list of custom emoji identifiers. At most 200 custom emoji
     *                                   identifiers can be specified.
     *
     * @return Sticker[]
     * @throws Exception
     */
    public function getCustomEmojiStickers($custom_emoji_ids)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['custom_emoji_ids'], [], [Sticker::class], true),
            func_get_args()
        );
    }

    /**
     * Use this method to upload a file with a sticker for later use in the createNewStickerSet, addStickerToSet, or
     * replaceStickerInSet methods (the file can be used multiple times). Returns the uploaded File on success.
     *
     * @see https://core.telegram.org/bots/api#uploadstickerfile
     * @see https://core.telegram.org/stickers
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @param integer   $user_id        User identifier of sticker file owner
     * @param InputFile $sticker        A file with the sticker in .WEBP, .PNG, .TGS, or .WEBM format. See
     *                                  https://core.telegram.org/stickers for technical requirements. More information
     *                                  on Sending Files »
     * @param string    $sticker_format Format of the sticker, must be one of “static”, “animated”, “video”
     *
     * @return File
     * @throws Exception
     */
    public function uploadStickerFile($user_id, $sticker, $sticker_format)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'sticker', 'sticker_format'], [], [File::class]),
            func_get_args()
        );
    }

    /**
     * Use this method to create a new sticker set owned by a user. The bot will be able to edit the sticker set thus
     * created. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#createnewstickerset
     *
     * @param integer        $user_id          User identifier of created sticker set owner
     * @param string         $name             Short name of sticker set, to be used in t.me/addstickers/ URLs (e.g.,
     *                                         animals). Can contain only English letters, digits and underscores. Must
     *                                         begin with a letter, can't contain consecutive underscores and must end
     *                                         in "_by_<bot_username>". <bot_username> is case insensitive. 1-64
     *                                         characters.
     * @param string         $title            Sticker set title, 1-64 characters
     * @param InputSticker[] $stickers         A JSON-serialized list of 1-50 initial stickers to be added to the
     *                                         sticker set
     * @param string         $sticker_type     Optional. Type of stickers in the set, pass “regular”, “mask”, or
     *                                         “custom_emoji”. By default, a regular sticker set is created.
     * @param boolean        $needs_repainting Optional. Pass True if stickers in the sticker set must be repainted to
     *                                         the color of text when used in messages, the accent color if used as
     *                                         emoji status, white on chat photos, or another appropriate color based on
     *                                         context; for custom emoji sticker sets only
     *
     * @return boolean
     * @throws Exception
     */
    public function createNewStickerSet(
        $user_id,
        $name,
        $title,
        $stickers,
        $sticker_type = self::DEFAULT_OPTIONAL_VALUE,
        $needs_repainting = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id', 'name', 'title', 'stickers'],
                ['sticker_type', 'needs_repainting'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to add a new sticker to a set created by the bot. Emoji sticker sets can have up to 200 stickers.
     * Other sticker sets can have up to 120 stickers. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#addstickertoset
     *
     * @param integer      $user_id User identifier of sticker set owner
     * @param string       $name    Sticker set name
     * @param InputSticker $sticker A JSON-serialized object with information about the added sticker. If exactly the
     *                              same sticker had already been added to the set, then the set isn't changed.
     *
     * @return boolean
     * @throws Exception
     */
    public function addStickerToSet($user_id, $name, $sticker)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'name', 'sticker'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to move a sticker in a set created by the bot to a specific position. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickerpositioninset
     *
     * @param string  $sticker  File identifier of the sticker
     * @param integer $position New sticker position in the set, zero-based
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerPositionInSet($sticker, $position)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['sticker', 'position'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a sticker from a set created by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletestickerfromset
     *
     * @param string $sticker File identifier of the sticker
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteStickerFromSet($sticker)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['sticker'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to replace an existing sticker in a sticker set with a new one. The method is equivalent to
     * calling deleteStickerFromSet, then addStickerToSet, then setStickerPositionInSet. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#replacestickerinset
     *
     * @param integer      $user_id     User identifier of the sticker set owner
     * @param string       $name        Sticker set name
     * @param string       $old_sticker File identifier of the replaced sticker
     * @param InputSticker $sticker     A JSON-serialized object with information about the added sticker. If exactly
     *                                  the same sticker had already been added to the set, then the set remains
     *                                  unchanged.
     *
     * @return boolean
     * @throws Exception
     */
    public function replaceStickerInSet($user_id, $name, $old_sticker, $sticker)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'name', 'old_sticker', 'sticker'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the list of emoji assigned to a regular or custom emoji sticker. The sticker must
     * belong to a sticker set created by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickeremojilist
     *
     * @param string   $sticker    File identifier of the sticker
     * @param string[] $emoji_list A JSON-serialized list of 1-20 emoji associated with the sticker
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerEmojiList($sticker, $emoji_list)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['sticker', 'emoji_list'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change search keywords assigned to a regular or custom emoji sticker. The sticker must belong
     * to a sticker set created by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickerkeywords
     *
     * @param string   $sticker  File identifier of the sticker
     * @param string[] $keywords Optional. A JSON-serialized list of 0-20 search keywords for the sticker with total
     *                           length of up to 64 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerKeywords($sticker, $keywords = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['sticker'], ['keywords'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to change the mask position of a mask sticker. The sticker must belong to a sticker set that was
     * created by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickermaskposition
     *
     * @param string       $sticker       File identifier of the sticker
     * @param MaskPosition $mask_position Optional. A JSON-serialized object with the position where the mask should be
     *                                    placed on faces. Omit the parameter to remove the mask position.
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerMaskPosition($sticker, $mask_position = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['sticker'], ['mask_position'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set the title of a created sticker set. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickersettitle
     *
     * @param string $name  Sticker set name
     * @param string $title Sticker set title, 1-64 characters
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerSetTitle($name, $title)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name', 'title'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set the thumbnail of a regular or mask sticker set. The format of the thumbnail file must
     * match the format of the stickers in the set. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setstickersetthumbnail
     * @see https://core.telegram.org/stickers#animation-requirements
     * @see https://core.telegram.org/stickers#video-requirements
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @param string           $name      Sticker set name
     * @param integer          $user_id   User identifier of the sticker set owner
     * @param string           $format    Format of the thumbnail, must be one of “static” for a .WEBP or .PNG image,
     *                                    “animated” for a .TGS animation, or “video” for a .WEBM video
     * @param InputFile|string $thumbnail Optional. A .WEBP or .PNG image with the thumbnail, must be up to 128
     *                                    kilobytes in size and have a width and height of exactly 100px, or a .TGS
     *                                    animation with a thumbnail up to 32 kilobytes in size (see
     *                                    https://core.telegram.org/stickers#animation-requirements for animated sticker
     *                                    technical requirements), or a .WEBM video with the thumbnail up to 32
     *                                    kilobytes in size; see https://core.telegram.org/stickers#video-requirements
     *                                    for video sticker technical requirements. Pass a file_id as a String to send a
     *                                    file that already exists on the Telegram servers, pass an HTTP URL as a String
     *                                    for Telegram to get a file from the Internet, or upload a new one using
     *                                    multipart/form-data. More information on Sending Files ». Animated and video
     *                                    sticker set thumbnails can't be uploaded via HTTP URL. If omitted, then the
     *                                    thumbnail is dropped and the first sticker is used as the thumbnail.
     *
     * @return boolean
     * @throws Exception
     */
    public function setStickerSetThumbnail($name, $user_id, $format, $thumbnail = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name', 'user_id', 'format'], ['thumbnail'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to set the thumbnail of a custom emoji sticker set. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#setcustomemojistickersetthumbnail
     *
     * @param string $name            Sticker set name
     * @param string $custom_emoji_id Optional. Custom emoji identifier of a sticker from the sticker set; pass an empty
     *                                string to drop the thumbnail and use the first sticker as the thumbnail
     *
     * @return boolean
     * @throws Exception
     */
    public function setCustomEmojiStickerSetThumbnail($name, $custom_emoji_id = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name'], ['custom_emoji_id'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to delete a sticker set that was created by the bot. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#deletestickerset
     *
     * @param string $name Sticker set name
     *
     * @return boolean
     * @throws Exception
     */
    public function deleteStickerSet($name)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['name'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send rich messages. If the message contains a block with a media element, then the bot must
     * have the right to send the media to the chat. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendrichmessage
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     * @see https://core.telegram.org/bots/features#keyboards
     *
     * @param InputRichMessage                                                        $rich_message
     *        The message to be sent
     * @param string                                                                  $business_connection_id
     *        Optional. Unique identifier of the business connection on behalf of which the message will be sent. Bot
     *        can send rich messages on behalf of a business account only if the corresponding user can send rich
     *        messages.
     * @param integer|string                                                          $chat_id
     *        Optional. Unique identifier for the target chat or username of the target bot, supergroup, or channel in
     *        the format @username; required unless the message is sent as an ephemeral reply to a callback query
     * @param integer                                                                 $message_thread_id
     *        Optional. Unique identifier for the target message thread (topic) of a forum; for forum supergroups and
     *        private chats of bots with forum topic mode enabled only
     * @param integer                                                                 $direct_messages_topic_id
     *        Optional. Identifier of the direct messages topic to which the message will be sent; required if the
     *        message is sent to a direct messages chat
     * @param EphemeralMessageParameters                                              $ephemeral_message_parameters
     *        Optional. A JSON-serialized object containing the parameters of the ephemeral message to send
     * @param boolean                                                                 $disable_notification
     *        Optional. Sends the message silently. Users will receive a notification with no sound.
     * @param boolean                                                                 $protect_content
     *        Optional. Protects the contents of the sent message from forwarding and saving
     * @param boolean                                                                 $allow_paid_broadcast
     *        Optional. Pass True to allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1
     *        Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance.
     * @param string                                                                  $message_effect_id
     *        Optional. Unique identifier of the message effect to be added to the message; for private chats only
     * @param SuggestedPostParameters                                                 $suggested_post_parameters
     *        Optional. A JSON-serialized object containing the parameters of the suggested post to send; for direct
     *        messages chats only. If the message is sent as a reply to another suggested post, then that suggested post
     *        is automatically declined.
     * @param ReplyParameters                                                         $reply_parameters
     *        Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply $reply_markup
     *        Optional. Additional interface options. A JSON-serialized object for an inline keyboard, custom reply
     *        keyboard, instructions to remove a reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendRichMessage(
        $rich_message,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $ephemeral_message_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['rich_message'],
                [
                    'business_connection_id',
                    'chat_id',
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'ephemeral_message_parameters',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to stream a partial rich message to a user while the message is being generated. Note that the
     * streamed draft is ephemeral and acts as a temporary 30-second preview - once the output is finalized, you must
     * call sendRichMessage with the complete message to persist it in the user's chat. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#sendrichmessagedraft
     *
     * @param integer          $chat_id           Unique identifier for the target private chat
     * @param integer          $draft_id          Unique identifier of the message draft; must be non-zero. Changes to
     *                                            drafts with the same identifier are animated. Otherwise, the draft is
     *                                            replaced without animation.
     * @param InputRichMessage $rich_message      The partial message to be streamed. Direct upload of new files and
     *                                            explicit upload of files by a URL isn't supported.
     * @param integer          $message_thread_id Optional. Unique identifier for the target message thread
     * @param boolean          $can_stop          Optional. Pass True to show the user a button to stop further drafts.
     *                                            The bot will receive an Update “stopped_message_generation” if the
     *                                            user presses the button.
     * @param boolean          $keep_on_stop      Optional. Pass True to keep the draft in the chat when the button is
     *                                            pressed. The draft will still disappear after a short time or if the
     *                                            bot sends a message. To fully preserve the partial draft, the bot
     *                                            should send it as a new message.
     *
     * @return boolean
     * @throws Exception
     */
    public function sendRichMessageDraft(
        $chat_id,
        $draft_id,
        $rich_message,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $can_stop = self::DEFAULT_OPTIONAL_VALUE,
        $keep_on_stop = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'draft_id', 'rich_message'],
                ['message_thread_id', 'can_stop', 'keep_on_stop'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send answers to an inline query. On success, True is returned.
     * No more than 50 results per query are allowed.
     *
     * @see https://core.telegram.org/bots/api#answerinlinequery
     *
     * @param string                   $inline_query_id Unique identifier for the answered query
     * @param InlineQueryResult[]      $results         A JSON-serialized Array of results for the inline query
     * @param integer                  $cache_time      Optional. The maximum amount of time in seconds that the result
     *                                                  of the inline query may be cached on the server. Defaults to
     *                                                  300.
     * @param boolean                  $is_personal     Optional. Pass True if results may be cached on the server side
     *                                                  only for the user that sent the query. By default, results may
     *                                                  be returned to any user who sends the same query.
     * @param string                   $next_offset     Optional. Pass the offset that a client should send in the next
     *                                                  query with the same text to receive more results. Pass an empty
     *                                                  string if there are no more results or if you don't support
     *                                                  pagination. Offset length can't exceed 64 bytes.
     * @param InlineQueryResultsButton $button          Optional. A JSON-serialized object describing a button to be
     *                                                  shown above inline query results
     *
     * @return boolean
     * @throws Exception
     */
    public function answerInlineQuery(
        $inline_query_id,
        $results,
        $cache_time = self::DEFAULT_OPTIONAL_VALUE,
        $is_personal = self::DEFAULT_OPTIONAL_VALUE,
        $next_offset = self::DEFAULT_OPTIONAL_VALUE,
        $button = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['inline_query_id', 'results'],
                ['cache_time', 'is_personal', 'next_offset', 'button'],
                [Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to send invoices. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendinvoice
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     * @see https://t.me/botfather
     * @see https://core.telegram.org/bots/payments/currencies.json
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string          $chat_id                       Unique identifier for the target chat or username
     *                                                               of the target bot, supergroup, or channel in the
     *                                                               format @username
     * @param string                  $title                         Product name, 1-32 characters
     * @param string                  $description                   Product description, 1-255 characters
     * @param string                  $payload                       Bot-defined invoice payload, 1-128 bytes. This will
     *                                                               not be displayed to the user, use it for your
     *                                                               internal processes.
     * @param string                  $currency                      Three-letter ISO 4217 currency code, see more on
     *                                                               currencies. Pass “XTR” for payments in Telegram
     *                                                               Stars.
     * @param LabeledPrice[]          $prices                        Price breakdown, a JSON-serialized list of
     *                                                               components (e.g. product price, tax, discount,
     *                                                               delivery cost, delivery tax, bonus, etc.). Must
     *                                                               contain exactly one item for payments in Telegram
     *                                                               Stars.
     * @param integer                 $message_thread_id             Optional. Unique identifier for the target message
     *                                                               thread (topic) of a forum; for forum supergroups
     *                                                               and private chats of bots with forum topic mode
     *                                                               enabled only
     * @param integer                 $direct_messages_topic_id      Optional. Identifier of the direct messages topic
     *                                                               to which the message will be sent; required if the
     *                                                               message is sent to a direct messages chat
     * @param string                  $provider_token                Optional. Payment provider token, obtained via
     *                                                               @BotFather. Pass an empty string for payments in
     *                                                               Telegram Stars.
     * @param integer                 $max_tip_amount                Optional. The maximum accepted amount for tips in
     *                                                               the smallest units of the currency (integer, not
     *                                                               float/double). For example, for a maximum tip of
     *                                                               US$ 1.45 pass max_tip_amount = 145. See the exp
     *                                                               parameter in currencies.json, it shows the number
     *                                                               of digits past the decimal point for each currency
     *                                                               (2 for the majority of currencies). Defaults to 0.
     *                                                               Not supported for payments in Telegram Stars.
     * @param integer[]               $suggested_tip_amounts         Optional. A JSON-serialized Array of suggested
     *                                                               amounts of tips in the smallest units of the
     *                                                               currency (integer, not float/double). At most 4
     *                                                               suggested tip amounts can be specified. The
     *                                                               suggested tip amounts must be positive, passed in a
     *                                                               strictly increased order and must not exceed
     *                                                               max_tip_amount.
     * @param string                  $start_parameter               Optional. Unique deep-linking parameter. If left
     *                                                               empty, forwarded copies of the sent message will
     *                                                               have a Pay button, allowing multiple users to pay
     *                                                               directly from the forwarded message, using the same
     *                                                               invoice. If non-empty, forwarded copies of the sent
     *                                                               message will have a URL button with a deep link to
     *                                                               the bot (instead of a Pay button), with the value
     *                                                               used as the start parameter.
     * @param string                  $provider_data                 Optional. JSON-serialized data about the invoice,
     *                                                               which will be shared with the payment provider. A
     *                                                               detailed description of required fields should be
     *                                                               provided by the payment provider.
     * @param string                  $photo_url                     Optional. URL of the product photo for the invoice.
     *                                                               Can be a photo of the goods or a marketing image
     *                                                               for a service. People like it better when they see
     *                                                               what they are paying for.
     * @param integer                 $photo_size                    Optional. Photo size in bytes
     * @param integer                 $photo_width                   Optional. Photo width
     * @param integer                 $photo_height                  Optional. Photo height
     * @param boolean                 $need_name                     Optional. Pass True if you require the user's full
     *                                                               name to complete the order. Ignored for payments in
     *                                                               Telegram Stars.
     * @param boolean                 $need_phone_number             Optional. Pass True if you require the user's phone
     *                                                               number to complete the order. Ignored for payments
     *                                                               in Telegram Stars.
     * @param boolean                 $need_email                    Optional. Pass True if you require the user's email
     *                                                               address to complete the order. Ignored for payments
     *                                                               in Telegram Stars.
     * @param boolean                 $need_shipping_address         Optional. Pass True if you require the user's
     *                                                               shipping address to complete the order. Ignored for
     *                                                               payments in Telegram Stars.
     * @param boolean                 $send_phone_number_to_provider Optional. Pass True if the user's phone number
     *                                                               should be sent to the provider. Ignored for
     *                                                               payments in Telegram Stars.
     * @param boolean                 $send_email_to_provider        Optional. Pass True if the user's email address
     *                                                               should be sent to the provider. Ignored for
     *                                                               payments in Telegram Stars.
     * @param boolean                 $is_flexible                   Optional. Pass True if the final price depends on
     *                                                               the shipping method. Ignored for payments in
     *                                                               Telegram Stars.
     * @param boolean                 $disable_notification          Optional. Sends the message silently. Users will
     *                                                               receive a notification with no sound.
     * @param boolean                 $protect_content               Optional. Protects the contents of the sent message
     *                                                               from forwarding and saving
     * @param boolean                 $allow_paid_broadcast          Optional. Pass True to allow up to 1000 messages
     *                                                               per second, ignoring broadcasting limits for a fee
     *                                                               of 0.1 Telegram Stars per message. The relevant
     *                                                               Stars will be withdrawn from the bot's balance.
     * @param string                  $message_effect_id             Optional. Unique identifier of the message effect
     *                                                               to be added to the message; for private chats only
     * @param SuggestedPostParameters $suggested_post_parameters     Optional. A JSON-serialized object containing the
     *                                                               parameters of the suggested post to send; for
     *                                                               direct messages chats only. If the message is sent
     *                                                               as a reply to another suggested post, then that
     *                                                               suggested post is automatically declined.
     * @param ReplyParameters         $reply_parameters              Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup    $reply_markup                  Optional. A JSON-serialized object for an inline
     *                                                               keyboard. If empty, one 'Pay total price' button
     *                                                               will be shown. If not empty, the first button must
     *                                                               be a Pay button.
     *
     * @return Message
     * @throws Exception
     */
    public function sendInvoice(
        $chat_id,
        $title,
        $description,
        $payload,
        $currency,
        $prices,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $direct_messages_topic_id = self::DEFAULT_OPTIONAL_VALUE,
        $provider_token = self::DEFAULT_OPTIONAL_VALUE,
        $max_tip_amount = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_tip_amounts = self::DEFAULT_OPTIONAL_VALUE,
        $start_parameter = self::DEFAULT_OPTIONAL_VALUE,
        $provider_data = self::DEFAULT_OPTIONAL_VALUE,
        $photo_url = self::DEFAULT_OPTIONAL_VALUE,
        $photo_size = self::DEFAULT_OPTIONAL_VALUE,
        $photo_width = self::DEFAULT_OPTIONAL_VALUE,
        $photo_height = self::DEFAULT_OPTIONAL_VALUE,
        $need_name = self::DEFAULT_OPTIONAL_VALUE,
        $need_phone_number = self::DEFAULT_OPTIONAL_VALUE,
        $need_email = self::DEFAULT_OPTIONAL_VALUE,
        $need_shipping_address = self::DEFAULT_OPTIONAL_VALUE,
        $send_phone_number_to_provider = self::DEFAULT_OPTIONAL_VALUE,
        $send_email_to_provider = self::DEFAULT_OPTIONAL_VALUE,
        $is_flexible = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_post_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'title', 'description', 'payload', 'currency', 'prices'],
                [
                    'message_thread_id',
                    'direct_messages_topic_id',
                    'provider_token',
                    'max_tip_amount',
                    'suggested_tip_amounts',
                    'start_parameter',
                    'provider_data',
                    'photo_url',
                    'photo_size',
                    'photo_width',
                    'photo_height',
                    'need_name',
                    'need_phone_number',
                    'need_email',
                    'need_shipping_address',
                    'send_phone_number_to_provider',
                    'send_email_to_provider',
                    'is_flexible',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'suggested_post_parameters',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to create a link for an invoice. Returns the created invoice link as String on success.
     *
     * @see https://core.telegram.org/bots/api#createinvoicelink
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     * @see https://t.me/botfather
     * @see https://core.telegram.org/bots/payments/currencies.json
     *
     * @param string         $title                         Product name, 1-32 characters
     * @param string         $description                   Product description, 1-255 characters
     * @param string         $payload                       Bot-defined invoice payload, 1-128 bytes. This will not be
     *                                                      displayed to the user, use it for your internal processes.
     * @param string         $currency                      Three-letter ISO 4217 currency code, see more on currencies.
     *                                                      Pass “XTR” for payments in Telegram Stars.
     * @param LabeledPrice[] $prices                        Price breakdown, a JSON-serialized list of components (e.g.
     *                                                      product price, tax, discount, delivery cost, delivery tax,
     *                                                      bonus, etc.). Must contain exactly one item for payments in
     *                                                      Telegram Stars.
     * @param string         $business_connection_id        Optional. Unique identifier of the business connection on
     *                                                      behalf of which the link will be created. For payments in
     *                                                      Telegram Stars only.
     * @param string         $provider_token                Optional. Payment provider token, obtained via @BotFather.
     *                                                      Pass an empty string for payments in Telegram Stars.
     * @param integer        $subscription_period           Optional. The number of seconds the subscription will be
     *                                                      active for before the next payment. The currency must be set
     *                                                      to “XTR” (Telegram Stars) if the parameter is used.
     *                                                      Currently, it must always be 2592000 (30 days) if specified.
     *                                                      Any number of subscriptions can be active for a given bot at
     *                                                      the same time, including multiple concurrent subscriptions
     *                                                      from the same user. Subscription price must no exceed 10000
     *                                                      Telegram Stars.
     * @param integer        $max_tip_amount                Optional. The maximum accepted amount for tips in the
     *                                                      smallest units of the currency (integer, not float/double).
     *                                                      For example, for a maximum tip of US$ 1.45 pass
     *                                                      max_tip_amount = 145. See the exp parameter in
     *                                                      currencies.json, it shows the number of digits past the
     *                                                      decimal point for each currency (2 for the majority of
     *                                                      currencies). Defaults to 0. Not supported for payments in
     *                                                      Telegram Stars.
     * @param integer[]      $suggested_tip_amounts         Optional. A JSON-serialized Array of suggested amounts of
     *                                                      tips in the smallest units of the currency (integer, not
     *                                                      float/double). At most 4 suggested tip amounts can be
     *                                                      specified. The suggested tip amounts must be positive,
     *                                                      passed in a strictly increased order and must not exceed
     *                                                      max_tip_amount.
     * @param string         $provider_data                 Optional. JSON-serialized data about the invoice, which will
     *                                                      be shared with the payment provider. A detailed description
     *                                                      of required fields should be provided by the payment
     *                                                      provider.
     * @param string         $photo_url                     Optional. URL of the product photo for the invoice. Can be a
     *                                                      photo of the goods or a marketing image for a service.
     * @param integer        $photo_size                    Optional. Photo size in bytes
     * @param integer        $photo_width                   Optional. Photo width
     * @param integer        $photo_height                  Optional. Photo height
     * @param boolean        $need_name                     Optional. Pass True if you require the user's full name to
     *                                                      complete the order. Ignored for payments in Telegram Stars.
     * @param boolean        $need_phone_number             Optional. Pass True if you require the user's phone number
     *                                                      to complete the order. Ignored for payments in Telegram
     *                                                      Stars.
     * @param boolean        $need_email                    Optional. Pass True if you require the user's email address
     *                                                      to complete the order. Ignored for payments in Telegram
     *                                                      Stars.
     * @param boolean        $need_shipping_address         Optional. Pass True if you require the user's shipping
     *                                                      address to complete the order. Ignored for payments in
     *                                                      Telegram Stars.
     * @param boolean        $send_phone_number_to_provider Optional. Pass True if the user's phone number should be
     *                                                      sent to the provider. Ignored for payments in Telegram
     *                                                      Stars.
     * @param boolean        $send_email_to_provider        Optional. Pass True if the user's email address should be
     *                                                      sent to the provider. Ignored for payments in Telegram
     *                                                      Stars.
     * @param boolean        $is_flexible                   Optional. Pass True if the final price depends on the
     *                                                      shipping method. Ignored for payments in Telegram Stars.
     *
     * @return string
     * @throws Exception
     */
    public function createInvoiceLink(
        $title,
        $description,
        $payload,
        $currency,
        $prices,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $provider_token = self::DEFAULT_OPTIONAL_VALUE,
        $subscription_period = self::DEFAULT_OPTIONAL_VALUE,
        $max_tip_amount = self::DEFAULT_OPTIONAL_VALUE,
        $suggested_tip_amounts = self::DEFAULT_OPTIONAL_VALUE,
        $provider_data = self::DEFAULT_OPTIONAL_VALUE,
        $photo_url = self::DEFAULT_OPTIONAL_VALUE,
        $photo_size = self::DEFAULT_OPTIONAL_VALUE,
        $photo_width = self::DEFAULT_OPTIONAL_VALUE,
        $photo_height = self::DEFAULT_OPTIONAL_VALUE,
        $need_name = self::DEFAULT_OPTIONAL_VALUE,
        $need_phone_number = self::DEFAULT_OPTIONAL_VALUE,
        $need_email = self::DEFAULT_OPTIONAL_VALUE,
        $need_shipping_address = self::DEFAULT_OPTIONAL_VALUE,
        $send_phone_number_to_provider = self::DEFAULT_OPTIONAL_VALUE,
        $send_email_to_provider = self::DEFAULT_OPTIONAL_VALUE,
        $is_flexible = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['title', 'description', 'payload', 'currency', 'prices'],
                [
                    'business_connection_id',
                    'provider_token',
                    'subscription_period',
                    'max_tip_amount',
                    'suggested_tip_amounts',
                    'provider_data',
                    'photo_url',
                    'photo_size',
                    'photo_width',
                    'photo_height',
                    'need_name',
                    'need_phone_number',
                    'need_email',
                    'need_shipping_address',
                    'send_phone_number_to_provider',
                    'send_email_to_provider',
                    'is_flexible',
                ],
                [Method::TYPE_STRING]
            ),
            func_get_args()
        );
    }

    /**
     * If you sent an invoice requesting a shipping address and the parameter is_flexible was specified, the Bot API
     * will send an Update with a shipping_query field to the bot. Use this method to reply to shipping queries. On
     * success, True is returned.
     *
     * @see https://core.telegram.org/bots/api#answershippingquery
     *
     * @param string           $shipping_query_id Unique identifier for the query to be answered
     * @param boolean          $ok                Pass True if delivery to the specified address is possible and False
     *                                            if there are any problems (for example, if delivery to the specified
     *                                            address is not possible)
     * @param ShippingOption[] $shipping_options  Optional. Required if ok is True. A JSON-serialized Array of available
     *                                            shipping options.
     * @param string           $error_message     Optional. Required if ok is False. Error message in human readable
     *                                            form that explains why it is impossible to complete the order (e.g.
     *                                            “Sorry, delivery to your desired address is unavailable”). Telegram
     *                                            will display this message to the user.
     *
     * @return boolean
     * @throws Exception
     */
    public function answerShippingQuery(
        $shipping_query_id,
        $ok,
        $shipping_options = self::DEFAULT_OPTIONAL_VALUE,
        $error_message = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['shipping_query_id', 'ok'], ['shipping_options', 'error_message'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Once the user has confirmed their payment and shipping details, the Bot API sends the final confirmation in the
     * form of an Update with the field pre_checkout_query. Use this method to respond to such pre-checkout queries. On
     * success, True is returned. Note: The Bot API must receive an answer within 10 seconds after the pre-checkout
     * query was sent.
     *
     * @see https://core.telegram.org/bots/api#answerprecheckoutquery
     *
     * @param string  $pre_checkout_query_id Unique identifier for the query to be answered
     * @param boolean $ok                    Specify True if everything is alright (goods are available, etc.) and the
     *                                       bot is ready to proceed with the order. Use False if there are any
     *                                       problems.
     * @param string  $error_message         Optional. Required if ok is False. Error message in human readable form
     *                                       that explains the reason for failure to proceed with the checkout (e.g.
     *                                       "Sorry, somebody just bought the last of our amazing black T-shirts while
     *                                       you were busy filling out your payment details. Please choose a different
     *                                       color or garment!"). Telegram will display this message to the user.
     *
     * @return boolean
     * @throws Exception
     */
    public function answerPreCheckoutQuery($pre_checkout_query_id, $ok, $error_message = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['pre_checkout_query_id', 'ok'], ['error_message'], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * A method to get the current Telegram Stars balance of the bot. Requires no parameters. On success, returns a
     * StarAmount object.
     *
     * @see https://core.telegram.org/bots/api#getmystarbalance
     *
     * @return StarAmount
     * @throws Exception
     */
    public function getMyStarBalance()
    {
        return $this->call(
            __FUNCTION__,
            new Method([], [], [StarAmount::class]),
            func_get_args()
        );
    }

    /**
     * Returns the bot's Telegram Star transactions in chronological order. On success, returns a StarTransactions
     * object.
     *
     * @see https://core.telegram.org/bots/api#getstartransactions
     *
     * @param integer $offset Optional. Number of transactions to skip in the response
     * @param integer $limit  Optional. The maximum number of transactions to be retrieved. Values between 1-100 are
     *                        accepted. Defaults to 100.
     *
     * @return StarTransactions
     * @throws Exception
     */
    public function getStarTransactions($offset = self::DEFAULT_OPTIONAL_VALUE, $limit = self::DEFAULT_OPTIONAL_VALUE)
    {
        return $this->call(
            __FUNCTION__,
            new Method([], ['offset', 'limit'], [StarTransactions::class]),
            func_get_args()
        );
    }

    /**
     * Refunds a successful payment in Telegram Stars. Returns True on success.
     *
     * @see https://core.telegram.org/bots/api#refundstarpayment
     * @see https://t.me/BotNews/90
     *
     * @param integer $user_id                    Identifier of the user whose payment will be refunded
     * @param string  $telegram_payment_charge_id Telegram payment identifier
     *
     * @return boolean
     * @throws Exception
     */
    public function refundStarPayment($user_id, $telegram_payment_charge_id)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'telegram_payment_charge_id'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Allows the bot to cancel or re-enable extension of a subscription paid in Telegram Stars. Returns True on
     * success.
     *
     * @see https://core.telegram.org/bots/api#edituserstarsubscription
     *
     * @param integer $user_id                    Identifier of the user whose subscription will be edited
     * @param string  $telegram_payment_charge_id Telegram payment identifier for the subscription
     * @param boolean $is_canceled                Pass True to cancel extension of the user subscription; the
     *                                            subscription must be active up to the end of the current subscription
     *                                            period. Pass False to allow the user to re-enable a subscription that
     *                                            was previously canceled by the bot.
     *
     * @return boolean
     * @throws Exception
     */
    public function editUserStarSubscription($user_id, $telegram_payment_charge_id, $is_canceled)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'telegram_payment_charge_id', 'is_canceled'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Informs a user that some of the Telegram Passport elements they provided contains errors. The user will not be
     * able to re-submit their Passport to you until the errors are fixed (the contents of the field for which you
     * returned the error must change). Returns True on success.
     *
     * Use this if the data submitted by the user doesn't satisfy the standards your service requires for any reason.
     * For example, if a birthday date seems invalid, a submitted document is blurry, a scan shows evidence of
     * tampering, etc. Supply some details in the error message to make sure the user knows how to correct the issues.
     *
     * @see https://core.telegram.org/bots/api#setpassportdataerrors
     *
     * @param integer                $user_id User identifier
     * @param PassportElementError[] $errors  A JSON-serialized Array describing the errors
     *
     * @return boolean
     * @throws Exception
     */
    public function setPassportDataErrors($user_id, $errors)
    {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id', 'errors'], [], [Method::TYPE_BOOLEAN]),
            func_get_args()
        );
    }

    /**
     * Use this method to send a game. On success, the sent Message is returned.
     *
     * @see https://core.telegram.org/bots/api#sendgame
     * @see https://t.me/botfather
     * @see https://telegram.org/blog/channels-2-0#silent-messages
     * @see https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @param integer|string       $chat_id                Unique identifier for the target chat or username of the
     *                                                     target bot in the format @username. Games can't be sent to
     *                                                     channel direct messages chats and channel chats.
     * @param string               $game_short_name        Short name of the game, serves as the unique identifier for
     *                                                     the game. Set up your games via @BotFather.
     * @param string               $business_connection_id Optional. Unique identifier of the business connection on
     *                                                     behalf of which the message will be sent
     * @param integer              $message_thread_id      Optional. Unique identifier for the target message thread
     *                                                     (topic) of a forum; for forum supergroups and private chats
     *                                                     of bots with forum topic mode enabled only
     * @param boolean              $disable_notification   Optional. Sends the message silently. Users will receive a
     *                                                     notification with no sound.
     * @param boolean              $protect_content        Optional. Protects the contents of the sent message from
     *                                                     forwarding and saving
     * @param boolean              $allow_paid_broadcast   Optional. Pass True to allow up to 1000 messages per second,
     *                                                     ignoring broadcasting limits for a fee of 0.1 Telegram Stars
     *                                                     per message. The relevant Stars will be withdrawn from the
     *                                                     bot's balance.
     * @param string               $message_effect_id      Optional. Unique identifier of the message effect to be added
     *                                                     to the message; for private chats only
     * @param ReplyParameters      $reply_parameters       Optional. Description of the message to reply to
     * @param InlineKeyboardMarkup $reply_markup           Optional. A JSON-serialized object for an inline keyboard. If
     *                                                     empty, one 'Play game_title' button will be shown. If not
     *                                                     empty, the first button must launch the game.
     *
     * @return Message
     * @throws Exception
     */
    public function sendGame(
        $chat_id,
        $game_short_name,
        $business_connection_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_thread_id = self::DEFAULT_OPTIONAL_VALUE,
        $disable_notification = self::DEFAULT_OPTIONAL_VALUE,
        $protect_content = self::DEFAULT_OPTIONAL_VALUE,
        $allow_paid_broadcast = self::DEFAULT_OPTIONAL_VALUE,
        $message_effect_id = self::DEFAULT_OPTIONAL_VALUE,
        $reply_parameters = self::DEFAULT_OPTIONAL_VALUE,
        $reply_markup = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['chat_id', 'game_short_name'],
                [
                    'business_connection_id',
                    'message_thread_id',
                    'disable_notification',
                    'protect_content',
                    'allow_paid_broadcast',
                    'message_effect_id',
                    'reply_parameters',
                    'reply_markup',
                ],
                [Message::class]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to set the score of the specified user in a game message. On success, if the message is not an
     * inline message, the Message is returned, otherwise True is returned. Returns an error, if the new score is not
     * greater than the user's current score in the chat and force is False.
     *
     * @see https://core.telegram.org/bots/api#setgamescore
     *
     * @param integer $user_id              User identifier
     * @param integer $score                New score, must be non-negative
     * @param boolean $force                Optional. Pass True if the high score is allowed to decrease. This can be
     *                                      useful when fixing mistakes or banning cheaters.
     * @param boolean $disable_edit_message Optional. Pass True if the game message should not be automatically edited
     *                                      to include the current scoreboard
     * @param integer $chat_id              Optional. Required if inline_message_id is not specified. Unique identifier
     *                                      for the target chat.
     * @param integer $message_id           Optional. Required if inline_message_id is not specified. Identifier of the
     *                                      sent message.
     * @param string  $inline_message_id    Optional. Required if chat_id and message_id are not specified. Identifier
     *                                      of the inline message.
     *
     * @return Message|boolean
     * @throws Exception
     */
    public function setGameScore(
        $user_id,
        $score,
        $force = self::DEFAULT_OPTIONAL_VALUE,
        $disable_edit_message = self::DEFAULT_OPTIONAL_VALUE,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(
                ['user_id', 'score'],
                ['force', 'disable_edit_message', 'chat_id', 'message_id', 'inline_message_id'],
                [Message::class, Method::TYPE_BOOLEAN]
            ),
            func_get_args()
        );
    }

    /**
     * Use this method to get data for high score tables. Will return the score of the specified user and several of
     * their neighbors in a game. Returns an Array of GameHighScore objects.
     *
     * This method will currently return scores for the target user, plus two of their closest neighbors on each side.
     * Will also return the top three users if the user and their neighbors are not among them. Please note that this
     * behavior is subject to change.
     *
     * @see https://core.telegram.org/bots/api#getgamehighscores
     *
     * @param integer $user_id           Target user id
     * @param integer $chat_id           Optional. Required if inline_message_id is not specified. Unique identifier for
     *                                   the target chat.
     * @param integer $message_id        Optional. Required if inline_message_id is not specified. Identifier of the
     *                                   sent message.
     * @param string  $inline_message_id Optional. Required if chat_id and message_id are not specified. Identifier of
     *                                   the inline message.
     *
     * @return GameHighScore[]
     * @throws Exception
     */
    public function getGameHighScores(
        $user_id,
        $chat_id = self::DEFAULT_OPTIONAL_VALUE,
        $message_id = self::DEFAULT_OPTIONAL_VALUE,
        $inline_message_id = self::DEFAULT_OPTIONAL_VALUE
    ) {
        return $this->call(
            __FUNCTION__,
            new Method(['user_id'], ['chat_id', 'message_id', 'inline_message_id'], [GameHighScore::class], true),
            func_get_args()
        );
    }
}
