<?php
/*
 * MIT License
 *
 * Copyright (c) 2017 Vitaly Khatlamadzhiyan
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
use Telegram\Type\Message;
use Telegram\Type\Update;
use Telegram\Type\User;
use Telegram\Type\WebhookInfo;

/**
 * The Bot API is an HTTP-based interface created for developers keen on building bots for Telegram. To learn how to
 * create and set up a bot, please consult our Introduction to Bots and Bot FAQ.
 *
 * @see     https://core.telegram.org/bots/api
 * @package Telegram
 */
class API
{
    /**
     * API calls URL
     */
    const TELEGRAM_URL = 'https://api.telegram.org/bot%s/%s';

    /**
     * @var API
     */
    private static $instance = null;

    /**
     * Telegram Bot token key
     *
     * @var string
     */
    protected $bot_token = null;

    /**
     * Response as string
     *
     * @var string
     */
    protected $raw_response = null;

    /**
     * Debug telegram id
     *
     * @var int|string
     */
    protected $debug_id = null;

    /**
     * Proxy type
     *
     * @var int
     */
    protected $proxy_type = CURLPROXY_HTTP;

    /**
     * Proxy settings
     *
     * @var string|null
     */
    protected $proxy = null;

    /**
     * @return string
     */
    public function getBotToken()
    {
        return $this->bot_token;
    }

    /**
     * @param string $bot_token
     *
     * @return $this
     */
    public function setBotToken($bot_token)
    {
        $this->bot_token = $bot_token;

        return $this;
    }

    /**
     * @return string
     */
    public function getRawResponse()
    {
        return $this->raw_response;
    }

    /**
     * @param string $raw_response
     *
     * @return $this
     */
    public function setRawResponse($raw_response)
    {
        $this->raw_response = $raw_response;

        return $this;
    }

    /**
     * @return int|string
     */
    public function getDebugId()
    {
        return $this->debug_id;
    }

    /**
     * @param int|string $debug_id
     *
     * @return $this
     */
    public function setDebugId($debug_id)
    {
        $this->debug_id = $debug_id;

        return $this;
    }

    /**
     * @return int
     */
    public function getProxyType()
    {
        return $this->proxy_type;
    }

    /**
     * @param int $proxy_type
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
     * Перезагрузка вызовов
     *
     * @param string $name
     * @param array  $arguments
     *
     * @return mixed
     * @throws Exception
     */
    public function __call($name, array $arguments)
    {
        if (!in_array($name, get_class_methods($this))) {
            throw new Exception(sprintf('Method "%s" not found', $name));
        }
        return call_user_func_array(array($this, $name), $arguments);
    }

    /**
     * Метод для выполнения запросов к API
     *
     * @param string $method
     * @param array  $params
     *
     * @return null|stdClass
     * @throws Exception
     */
    private function request($method, array $params = array())
    {
        if ($this->bot_token === null) {
            throw new Exception('Bot token is not set');
        }
        $ch = curl_init(sprintf(self::TELEGRAM_URL, $this->bot_token, $method));
        curl_setopt_array($ch, array(
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_ENCODING       => 'UTF-8',
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HEADER         => false,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $params,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5,
        ));
        if ($this->proxy !== null) {
            curl_setopt($ch, CURLOPT_PROXYTYPE, $this->proxy_type);
            curl_setopt($ch, CURLOPT_PROXY, $this->proxy);
        }
        foreach ($params as $param) {
            if ($param instanceof CURLFile || $param[0] == '@') {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));
            }
        }
        $this->raw_response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        $json = @json_decode($this->raw_response);
        if (empty($json) || $json->ok !== true || !isset($json->result)) {
            if (isset($json->description)) {
                throw new Exception(sprintf(
                    "[Code %d]: %s\nRequest: %s\nResponse: %s",
                    $json->error_code,
                    $json->description,
                    json_encode($params),
                    $this->raw_response
                ));
            }
            throw new Exception(sprintf(
                "Unexpected response: %s\ncURL info: %s",
                $this->raw_response,
                json_encode($info)
            ));
        }
        return $json->result;
    }

    /**
     * @param       $method
     * @param array $params
     * @param array $required
     * @param array $optional
     *
     * @return null|stdClass
     * @throws Exception
     */
    private function call($method, array $params = array(), array $required = array(), array $optional = array())
    {
        if (count($required) > 0) {
            foreach ($required as $item) {
                if (!array_key_exists($item, $params)) {
                    throw new Exception(sprintf('Required param "%s" not found', $item));
                } elseif (!is_object($params[$item]) && (string)$params[$item] === '') {
                    throw new Exception(sprintf('Required param "%s" is empty', $item));
                }
            }
        }
        return $this->request($method, $params);
    }

    /**
     * Use this method to receive incoming updates using long polling (wiki). An Array of Update objects is returned.
     *
     * @param array $params
     *                                                  - offset            Integer         Optional    Identifier of
     *                                                  the first update to be returned. Must be greater by one than
     *                                                  the highest among the identifiers of previously received
     *                                                  updates. By default, updates starting with the earliest
     *                                                  unconfirmed update are returned. An update is considered
     *                                                  confirmed as soon as getUpdates is called with an offset higher
     *                                                  than its update_id. The negative offset can be specified to
     *                                                  retrieve updates starting from -offset update from the end of
     *                                                  the updates queue. All previous updates will forgotten.
     *                                                  - limit             Integer         Optional    Limits the
     *                                                  number of updates to be retrieved. Values between 1—100 are
     *                                                  accepted. Defaults to 100.
     *                                                  - timeout           Integer         Optional    Timeout in
     *                                                  seconds for long polling. Defaults to 0, i.e. usual short
     *                                                  polling. Should be positive, short polling should be used for
     *                                                  testing purposes only.
     *                                                  - allowed_updates   Array of String Optional    List the types
     *                                                  of updates you want your bot to receive. For example, specify
     *                                                  [“message”, “edited_channel_post”, “callback_query”] to only
     *                                                  receive updates of these types. See Update for a complete list
     *                                                  of available update types. Specify an empty list to receive all
     *                                                  updates regardless of type (default). If not specified, the
     *                                                  previous setting will be used. Please note that this parameter
     *                                                  doesn't affect updates created before the call to the
     *                                                  getUpdates, so unwanted updates may be received for a short
     *                                                  period of time. Notes
     *                                                  1. This method will not work if an outgoing webhook is set up.
     *                                                  2. In order to avoid getting duplicate updates, recalculate
     *                                                  offset after each server response.
     *
     * @return Update[]
     * @throws Exception
     */
    public function getUpdates(array $params)
    {
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__,
            $params,
            array(),
            array(
                'offset',
                'limit',
                'timeout',
                'allowed_updates',
            )
        );
        if (is_array($result)) {
            foreach ($result as $key => $value) {
                $result[$key] = new Update($value);
            }
        } else {
            $result = array(new Update($result));
        }
        /* @var Update[] $result */
        return $result;
    }

    /**
     * Use this method to specify a url and receive incoming updates via an outgoing webhook. Whenever there is an
     * update for the bot, we will send an HTTPS POST request to the specified url, containing a JSON-serialized
     * Update. In case of an unsuccessful request, we will give up after a reasonable amount of attempts. Returns true.
     * If you'd like to make sure that the Webhook request comes from Telegram, we recommend using a secret path in the
     * URL, e.g. https://www.example.com/<token>. Since nobody else knows your bot‘s token, you can be pretty sure it’s
     * us.
     *
     * @param array $params
     *                                                  - url               String          Required    HTTPS url to
     *                                                  send updates to. Use an empty string to remove webhook
     *                                                  integration
     *                                                  - certificate       InputFile       Optional    Upload your
     *                                                  public key certificate so that the root certificate in use can
     *                                                  be checked. See our self-signed guide for details.
     *                                                  - max_connections   Integer         Optional    Maximum allowed
     *                                                  number of simultaneous HTTPS connections to the webhook for
     *                                                  update delivery, 1-100. Defaults to 40. Use lower values to
     *                                                  limit the load on your bot‘s server, and higher values to
     *                                                  increase your bot’s throughput.
     *                                                  - allowed_updates   Array of String Optional    List the types
     *                                                  of updates you want your bot to receive. For example, specify
     *                                                  [“message”, “edited_channel_post”, “callback_query”] to only
     *                                                  receive updates of these types. See Update for a complete list
     *                                                  of available update types. Specify an empty list to receive all
     *                                                  updates regardless of type (default). If not specified, the
     *                                                  previous setting will be used. Please note that this parameter
     *                                                  doesn't affect updates created before the call to the
     *                                                  setWebhook, so unwanted updates may be received for a short
     *                                                  period of time.
     *
     * Notes
     * 1. You will not be able to receive updates using getUpdates for as long as an outgoing webhook is set up.
     * 2. To use a self-signed certificate, you need to upload your public key certificate using certificate parameter.
     * Please upload as InputFile, sending a String will not work.
     * 3. Ports currently supported for Webhooks: 443, 80, 88, 8443.
     * NEW! If you're having any trouble setting up webhooks, please check out this amazing guide to Webhooks.
     *
     * @return bool
     * @throws Exception
     */
    public function setWebhook(array $params)
    {
        $params = array_intersect_key($params, array(
            'url'             => null,
            'certificate'     => null,
            'max_connections' => null,
            'allowed_updates' => null,
        ));
        /* @var bool $result */
        $result = $this->call(
            __FUNCTION__,
            $params,
            array(
                'url',
            ),
            array(
                'certificate',
                'max_connections',
                'allowed_updates',
            )
        );
        return $result;
    }

    /**
     * Use this method to remove webhook integration if you decide to switch back to getUpdates. Returns True on
     * success. Requires no parameters.
     *
     * @return bool
     * @throws Exception
     */
    public function deleteWebhook()
    {
        /* @var bool $result */
        $result = $this->call(
            __FUNCTION__
        );
        return $result;
    }

    /**
     * Use this method to get current webhook status. Requires no parameters. On success, returns a WebhookInfo object.
     * If the bot is using getUpdates, will return an object with the url field empty.
     *
     * @return WebhookInfo
     * @throws Exception
     */
    public function getWebhookInfo()
    {
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__
        );
        return new WebhookInfo($result);
    }

    /**
     * A simple method for testing your bot's auth token. Requires no parameters. Returns basic information about the
     * bot in form of a User object.
     *
     * @return User
     * @throws Exception
     */
    public function getMe()
    {
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__
        );
        return new User($result);
    }

    /**
     * Use this method to send text messages. On success, the sent Message is returned.
     *
     * @param array $params
     *  - chat_id                   Integer|String  Required    Unique identifier for the target chat or username of
     *  the target channel (in the format @channelusername)
     *  - text                      String          Required    Text of the message to be sent
     *  - parse_mode                String          Optional    Send Markdown or HTML, if you want Telegram apps to
     *  show bold, italic, fixed-width text or inline URLs in your bot's message.
     *  - disable_web_page_preview  Boolean         Optional    Disables link previews for links in this message
     *  - disable_notification      Boolean         Optional    Sends the message silently. iOS users will not receive
     *  a notification, Android users will receive a notification with no sound.
     *  - reply_to_message_id       Integer         Optional    If the message is a reply, ID of the original message
     *  - reply_markup              InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply Optional
     *  Additional interface options. A JSON-serialized object for an inline keyboard, custom reply keyboard,
     *  instructions to remove reply keyboard or to force a reply from the user.
     *
     * Formatting options
     * The Bot API supports basic formatting for messages. You can use bold and italic text, as well as inline links
     * and pre-formatted code in your bots' messages. Telegram clients will render them accordingly. You can use either
     * markdown-style or HTML-style formatting.
     *
     * Note that Telegram clients will display an alert to the user before opening an inline link (‘Open this link?’
     * together with the full URL).
     *
     * Markdown style
     * To use this mode, pass Markdown in the parse_mode field when using sendMessage. Use the following syntax in your
     * message:
     *     *bold text*
     *    _italic text_
     *    [text](http://www.example.com/)
     *    `inline fixed-width code`
     *    ```text
     *    pre-formatted fixed-width code block
     *    ```
     *
     * HTML style
     * To use this mode, pass HTML in the parse_mode field when using sendMessage. The following tags are currently
     * supported:
     *    <b>bold</b>, <strong>bold</strong>
     *    <i>italic</i>, <em>italic</em>
     *    <a href="http://www.example.com/">inline URL</a>
     *    <code>inline fixed-width code</code>
     *    <pre>pre-formatted fixed-width code block</pre>
     *
     * Please note:
     * 1. Only the tags mentioned above are currently supported.
     * 2. Tags must not be nested.
     * 3. All <, > and & symbols that are not a part of a tag or an HTML entity must be replaced with the corresponding
     * HTML entities (< with &lt;, > with &gt; and & with &amp;).
     * 4. All numerical HTML entities are supported.
     * 5. The API currently supports only the following named HTML entities: &lt;, &gt;, &amp; and &quot;.
     *
     * @return Message
     * @throws Exception
     */
    public function sendMessage(array $params)
    {
        $params = array_intersect_key($params, array(
            'chat_id'                  => null,
            'text'                     => null,
            'parse_mode'               => null,
            'disable_web_page_preview' => null,
            'disable_notification'     => null,
            'reply_to_message_id'      => null,
            'reply_markup'             => null,
        ));
        ($this->debug_id !== null) && $params['chat_id'] = $this->debug_id;
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__,
            $params,
            array(
                'chat_id',
                'text',
            ),
            array(
                'parse_mode',
                'disable_web_page_preview',
                'disable_notification',
                'reply_to_message_id',
                'reply_markup',
            )
        );
        return new Message($result);
    }

    /**
     * Use this method to forward messages of any kind. On success, the sent Message is returned.
     *
     * @param array $params
     *  - chat_id               Integer|String  Required    Unique identifier for the target chat or username of the
     *  target channel (in the format @channelusername)
     *  - from_chat_id          Integer|String  Required    Unique identifier for the chat where the original message
     *  was sent (or channel username in the format @channelusername)
     *  - message_id            Integer         Required    Message identifier in the chat specified in from_chat_id
     *  - disable_notification  Boolean         Optional    Sends the message silently. iOS users will not receive a
     *  notification, Android users will receive a notification with no sound.
     *
     * @return Message
     * @throws Exception
     */
    public function forwardMessage(array $params)
    {
        $params = array_intersect_key($params, array(
            'chat_id'              => null,
            'from_chat_id'         => null,
            'message_id'           => null,
            'disable_notification' => null,
        ));
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__,
            $params,
            array(
                'chat_id',
                'from_chat_id',
                'message_id',
            ),
            array(
                'disable_notification',
            )
        );
        return new Message($result);
    }

    /**
     * Use this method to send photos. On success, the sent Message is returned.
     *
     * @param array $params
     *  - chat_id               Integer|String      Required    Unique identifier for the target chat or username of
     *  the target channel (in the format @channelusername)
     *  - photo                 InputFile|String    Required    Photo to send. Pass a file_id as String to send a photo
     *  that exists on the Telegram servers (recommended), pass an HTTP URL as a String for Telegram to get a photo
     *  from the Internet, or upload a new photo using multipart/form-data. More info on Sending Files »
     *  - caption               String              Optional    Photo caption (may also be used when resending photos
     *  by file_id), 0-200 characters
     *  - disable_notification  Boolean             Optional    Sends the message silently. iOS users will not receive
     *  a notification, Android users will receive a notification with no sound.
     *  - reply_to_message_id   Integer             Optional    If the message is a reply, ID of the original message
     *  - reply_markup          InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply Optional
     *  Additional interface options. A JSON-serialized object for an inline keyboard, custom reply keyboard,
     *  instructions to remove reply keyboard or to force a reply from the user.
     *
     * @return Message
     * @throws Exception
     */
    public function sendPhoto(array $params)
    {
        $params = array_intersect_key($params, array(
            'chat_id'              => null,
            'photo'                => null,
            'caption'              => null,
            'disable_notification' => null,
            'reply_to_message_id'  => null,
            'reply_markup'         => null,
        ));
        ($this->debug_id !== null) && $params['chat_id'] = $this->debug_id;
        /* @var stdClass $result */
        $result = $this->call(
            __FUNCTION__,
            $params,
            array(
                'chat_id',
                'photo',
            ),
            array(
                'caption',
                'disable_notification',
                'reply_to_message_id',
                'reply_markup',
            )
        );
        return new Message($result);
    }
}
