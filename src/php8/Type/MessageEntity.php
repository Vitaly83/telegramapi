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
 *
 * @package Telegram\Type
 */
class MessageEntity extends Generic
{
    const string TYPE_MENTION               = 'mention';
    const string TYPE_HASHTAG               = 'hashtag';
    const string TYPE_CASHTAG               = 'cashtag';
    const string TYPE_BOT_COMMAND           = 'bot_command';
    const string TYPE_URL                   = 'url';
    const string TYPE_EMAIL                 = 'email';
    const string TYPE_PHONE_NUMBER          = 'phone_number';
    const string TYPE_BANK_CARD_NUMBER      = 'bank_card_number';
    const string TYPE_TON_ADDRESS           = 'ton_address';
    const string TYPE_BOLD                  = 'bold';
    const string TYPE_ITALIC                = 'italic';
    const string TYPE_UNDERLINE             = 'underline';
    const string TYPE_STRIKETHROUGH         = 'strikethrough';
    const string TYPE_SPOILER               = 'spoiler';
    const string TYPE_BLOCKQUOTE            = 'blockquote';
    const string TYPE_EXPANDABLE_BLOCKQUOTE = 'expandable_blockquote';
    const string TYPE_CODE                  = 'code';
    const string TYPE_PRE                   = 'pre';
    const string TYPE_TEXT_LINK             = 'text_link';
    const string TYPE_TEXT_MENTION          = 'text_mention';
    const string TYPE_CUSTOM_EMOJI          = 'custom_emoji';
    const string TYPE_DATE_TIME             = 'date_time';

    /**
     * Type of the entity. Currently, can be “mention” (@username), “hashtag” (#hashtag or #hashtag@chatusername),
     * “cashtag” ($USD or $USD@chatusername), “bot_command” (/start@jobs_bot), “url” (https://telegram.org), “email”
     * (do-not-reply@telegram.org), “phone_number” (+1-212-555-0123), “bank_card_number” (bank card number),
     * “ton_address” (address in the TON blockchain), “bold” (bold text), “italic” (italic text), “underline”
     * (underlined text), “strikethrough” (strikethrough text), “spoiler” (spoiler message), “blockquote” (block
     * quotation), “expandable_blockquote” (collapsed-by-default block quotation), “code” (monowidth string), “pre”
     * (monowidth block), “text_link” (for clickable text URLs), “text_mention” (for users without usernames),
     * “custom_emoji” (for inline custom emoji stickers), or “date_time” (for formatted date and time).
     *
     * @see https://telegram.org/blog/edit#new-mentions
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Offset in UTF-16 code units to the start of the entity
     *
     * @see https://core.telegram.org/api/entities#entity-length
     *
     * @var integer
     */
    protected ?int $offset = null;

    /**
     * Length of the entity in UTF-16 code units
     *
     * @see https://core.telegram.org/api/entities#entity-length
     *
     * @var integer
     */
    protected ?int $length = null;

    /**
     * Optional. For “text_link” only, URL that will be opened after user taps on the text
     *
     * @var string
     */
    protected ?string $url = null;

    /**
     * Optional. For “text_mention” only, the mentioned user
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Optional. For “pre” only, the programming language of the entity text
     *
     * @var string
     */
    protected ?string $language = null;

    /**
     * Optional. For “custom_emoji” only, unique identifier of the custom emoji. Use getCustomEmojiStickers to get full
     * information about the sticker.
     *
     * @var string
     */
    protected ?string $custom_emoji_id = null;

    /**
     * Optional. For “date_time” only, the Unix time associated with the entity
     *
     * @var integer
     */
    protected ?int $unix_time = null;

    /**
     * Optional. For “date_time” only, the string that defines the formatting of the date and time. See date-time entity
     * formatting for more details.
     *
     * @see https://core.telegram.org/bots/api#date-time-entity-formatting
     *
     * @var string
     */
    protected ?string $date_time_format = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return integer
     */
    public function getOffset(): ?int
    {
        return $this->offset;
    }

    /**
     * @param integer $offset
     *
     * @return $this
     */
    public function setOffset(?int $offset): static
    {
        $this->offset = $offset;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLength(): ?int
    {
        return $this->length;
    }

    /**
     * @param integer $length
     *
     * @return $this
     */
    public function setLength(?int $length): static
    {
        $this->length = $length;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return string
     */
    public function getLanguage(): ?string
    {
        return $this->language;
    }

    /**
     * @param string $language
     *
     * @return $this
     */
    public function setLanguage(?string $language): static
    {
        $this->language = $language;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomEmojiId(): ?string
    {
        return $this->custom_emoji_id;
    }

    /**
     * @param string $custom_emoji_id
     *
     * @return $this
     */
    public function setCustomEmojiId(?string $custom_emoji_id): static
    {
        $this->custom_emoji_id = $custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnixTime(): ?int
    {
        return $this->unix_time;
    }

    /**
     * @param integer $unix_time
     *
     * @return $this
     */
    public function setUnixTime(?int $unix_time): static
    {
        $this->unix_time = $unix_time;

        return $this;
    }

    /**
     * @return string
     */
    public function getDateTimeFormat(): ?string
    {
        return $this->date_time_format;
    }

    /**
     * @param string $date_time_format
     *
     * @return $this
     */
    public function setDateTimeFormat(?string $date_time_format): static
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
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('offset');
        $this->checkVarAndSet('length');

        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('user', true, User::class);
        $this->checkVarAndSet('language', true);
        $this->checkVarAndSet('custom_emoji_id', true);
        $this->checkVarAndSet('unix_time', true);
        $this->checkVarAndSet('date_time_format', true);
    }
}
