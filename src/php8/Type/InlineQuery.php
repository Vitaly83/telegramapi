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
 * This object represents an incoming inline query. When the user sends an empty query, your bot could return some
 * default or trending results.
 *
 * @see     https://core.telegram.org/bots/api#inlinequery
 *
 * @package Telegram\Type
 */
class InlineQuery extends Generic
{
    const string CHAT_TYPE_SENDER     = 'sender';
    const string CHAT_TYPE_PRIVATE    = 'private';
    const string CHAT_TYPE_GROUP      = 'group';
    const string CHAT_TYPE_SUPERGROUP = 'supergroup';
    const string CHAT_TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this query
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Sender
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Text of the query (up to 256 characters)
     *
     * @var string
     */
    protected ?string $query = null;

    /**
     * Offset of the results to be returned, can be controlled by the bot
     *
     * @var string
     */
    protected ?string $offset = null;

    /**
     * Optional. Type of the chat from which the inline query was sent. Can be either “sender” for a private chat with
     * the inline query sender, “private”, “group”, “supergroup”, or “channel”. The chat type should be always known for
     * requests sent from official clients and most third-party clients, unless the request was sent from a secret chat.
     *
     * @var string
     */
    protected ?string $chat_type = null;

    /**
     * Optional. Sender location, only for bots that enabled user location requests via @BotFather or using the
     * parameter needs_inline_query_location of the method setMySettings
     *
     * @see https://t.me/botfather
     *
     * @var Location
     */
    protected ?Location $location = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom(): ?User
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom(?User $from): static
    {
        $this->from = $from;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * @param string $query
     *
     * @return $this
     */
    public function setQuery(?string $query): static
    {
        $this->query = $query;

        return $this;
    }

    /**
     * @return string
     */
    public function getOffset(): ?string
    {
        return $this->offset;
    }

    /**
     * @param string $offset
     *
     * @return $this
     */
    public function setOffset(?string $offset): static
    {
        $this->offset = $offset;

        return $this;
    }

    /**
     * @return string
     */
    public function getChatType(): ?string
    {
        return $this->chat_type;
    }

    /**
     * @param string $chat_type
     *
     * @return $this
     */
    public function setChatType(?string $chat_type): static
    {
        $this->chat_type = $chat_type;

        return $this;
    }

    /**
     * @return Location
     */
    public function getLocation(): ?Location
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation(?Location $location): static
    {
        $this->location = $location;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('query');
        $this->checkVarAndSet('offset');

        $this->checkVarAndSet('chat_type', true);
        $this->checkVarAndSet('location', true, Location::class);
    }
}
