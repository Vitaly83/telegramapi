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
 * This object contains information about a chat that was shared with the bot using a KeyboardButtonRequestChat button.
 *
 * @see     https://core.telegram.org/bots/api#chatshared
 *
 * @package Telegram\Type
 */
class ChatShared extends Generic
{
    /**
     * Identifier of the request
     *
     * @var integer
     */
    protected ?int $request_id = null;

    /**
     * Identifier of the shared chat. This number may have more than 32 significant bits and some programming languages
     * may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a 64-bit
     * integer or double-precision float type are safe for storing this identifier. The bot may not have access to the
     * chat and could be unable to use this identifier, unless the chat is already known to the bot by some other means.
     *
     * @var integer
     */
    protected ?int $chat_id = null;

    /**
     * Optional. Title of the chat, if the title was requested by the bot
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. Username of the chat, if the username was requested by the bot and available
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. Available sizes of the chat photo, if the photo was requested by the bot
     *
     * @var PhotoSize[]
     */
    protected ?array $photo = null;

    /**
     * @return integer
     */
    public function getRequestId(): ?int
    {
        return $this->request_id;
    }

    /**
     * @param integer $request_id
     *
     * @return $this
     */
    public function setRequestId(?int $request_id): static
    {
        $this->request_id = $request_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getChatId(): ?int
    {
        return $this->chat_id;
    }

    /**
     * @param integer $chat_id
     *
     * @return $this
     */
    public function setChatId(?int $chat_id): static
    {
        $this->chat_id = $chat_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto(): ?array
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto(?array $photo): static
    {
        $this->photo = $photo;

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
        $this->checkVarAndSet('request_id');
        $this->checkVarAndSet('chat_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
    }
}
