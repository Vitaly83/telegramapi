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

namespace Telegram\Type;

use Telegram\Exception;

/**
 * This object represents one special entity in a text message. For example, hashtags, usernames, URLs, etc.
 *
 * @see     https://core.telegram.org/bots/api#messageentity
 * @see     https://core.telegram.org/api/entities#entity-length
 * @see     https://core.telegram.org/bots/api#getcustomemojistickers
 *
 * @package Telegram\Type
 */
class MessageEntity extends Generic
{
    /**
     * Example: @username
     */
    const TYPE_MENTION = 'mention';

    /**
     * Example: #hashtag
     */
    const TYPE_HASHTAG = 'hashtag';

    /**
     * Example: $USD
     */
    const TYPE_CASHTAG = 'cashtag';

    /**
     * Example: /start@jobs_bot
     */
    const TYPE_BOT_COMMAND = 'bot_command';

    /**
     * Example: https://telegram.org
     */
    const TYPE_URL = 'url';

    /**
     * Example: do-not-reply@telegram.org
     */
    const TYPE_EMAIL = 'email';

    /**
     * Example: +1-212-555-0123
     */
    const TYPE_PHONE_NUMBER = 'phone_number';

    /**
     * Example: bold text
     */

    const TYPE_BOLD = 'bold';

    /**language
     * Example: italic text
     */
    const TYPE_ITALIC = 'italic';

    /**
     * Example: underlined text
     */
    const TYPE_UNDERLINE = 'underline';

    /**
     * Example: strikethrough text
     */
    const TYPE_STRIKETHROUGH = 'strikethrough';

    /**
     * Example: spoiler message
     */
    const TYPE_SPOILER = 'spoiler';

    /**
     * Example: block quotation
     */
    const TYPE_BLOCKQUOTE = 'blockquote';

    /**
     * Example: collapsed-by-default block quotation
     */
    const TYPE_EXPANDABLE_BLOCKQUOTE = 'expandable_blockquote';

    /**
     * Example: monowidth string
     */
    const TYPE_CODE = 'code';

    /**
     * Example: monowidth block
     */
    const TYPE_PRE = 'pre';

    /**
     * Example: for clickable text URLs
     */
    const TYPE_TEXT_LINK = 'text_link';

    /**
     * Example: for users without usernames
     *
     * @see https://telegram.org/blog/edit#new-mentions
     */
    const TYPE_TEXT_MENTION = 'text_mention';

    /**
     * Example: for inline custom emoji stickers
     */
    const TYPE_CUSTOM_EMOJI = 'custom_emoji';

    /**
     * Example: for formatted date and time
     */
    const TYPE_DATE_TIME = 'date_time';

    /**
     * Type of the entity. Currently, can be “mention” (@username), “hashtag” (#hashtag or #hashtag@chatusername),
     * “cashtag” ($USD or $USD@chatusername), “bot_command” (/start@jobs_bot), “url” (https://telegram.org), “email”
     * (do-not-reply@telegram.org), “phone_number” (+1-212-555-0123), “bold” (bold text), “italic” (italic text),
     * “underline” (underlined text), “strikethrough” (strikethrough text), “spoiler” (spoiler message), “blockquote”
     * (block quotation), “expandable_blockquote” (collapsed-by-default block quotation), “code” (monowidth string),
     * “pre” (monowidth block), “text_link” (for clickable text URLs), “text_mention” (for users without usernames),
     * “custom_emoji” (for inline custom emoji stickers), or “date_time” (for formatted date and time)
     *
     * @var string
     */
    protected $type;

    /**
     * Offset in UTF-16 code units to the start of the entity
     *
     * @var integer
     */
    protected $offset;

    /**
     * Length of the entity in UTF-16 code units
     *
     * @var integer
     */
    protected $length;

    /**
     * Optional. For “text_link” only, url that will be opened after user taps on the text
     *
     * @var string
     */
    protected $url;

    /**
     * Optional. For “text_mention” only, the mentioned user
     *
     * @var User
     */
    protected $user;

    /**
     * Optional. For “pre” only, the programming language of the entity text
     *
     * @var string
     */
    protected $language;

    /**
     * Optional. For “custom_emoji” only, unique identifier of the custom emoji. Use getCustomEmojiStickers to get full
     * information about the sticker
     *
     * @see https://core.telegram.org/bots/api#getcustomemojistickers
     *
     * @var string
     */
    protected $custom_emoji_id;

    /**
     * Optional. For “date_time” only, the Unix time associated with the entity
     *
     * @var integer
     */
    protected $unix_time;

    /**
     * Optional. For “date_time” only, the string that defines the formatting of the date and time. See date-time entity formatting for more details.
     *
     * @var string
     */
    protected $date_time_format;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return integer
     */
    public function getOffset()
    {
        return $this->offset;
    }

    /**
     * @param integer $offset
     *
     * @return $this
     */
    public function setOffset($offset)
    {
        $this->offset = $offset;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLength()
    {
        return $this->length;
    }

    /**
     * @param integer $length
     *
     * @return $this
     */
    public function setLength($length)
    {
        $this->length = $length;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return string
     */
    public function getLanguage()
    {
        return $this->language;
    }

    /**
     * @param string $language
     *
     * @return $this
     */
    public function setLanguage($language)
    {
        $this->language = $language;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomEmojiId()
    {
        return $this->custom_emoji_id;
    }

    /**
     * @param string $custom_emoji_id
     *
     * @return $this
     */
    public function setCustomEmojiId($custom_emoji_id)
    {
        $this->custom_emoji_id = $custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnixTime()
    {
        return $this->unix_time;
    }

    /**
     * @param integer $unix_time
     *
     * @return $this
     */
    public function setUnixTime($unix_time)
    {
        $this->unix_time = $unix_time;

        return $this;
    }

    /**
     * @return string
     */
    public function getDateTimeFormat()
    {
        return $this->date_time_format;
    }

    /**
     * @param string $date_time_format
     *
     * @return $this
     */
    public function setDateTimeFormat($date_time_format)
    {
        $this->date_time_format = $date_time_format;

        return $this;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('length');

        $this->checkVarAndSet('offset', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('user', true, User::class);
        $this->checkVarAndSet('language', true);
        $this->checkVarAndSet('custom_emoji_id', true);
        $this->checkVarAndSet('unix_time', true);
        $this->checkVarAndSet('date_time_format', true);
    }
}
