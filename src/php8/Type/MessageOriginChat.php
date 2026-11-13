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
 * The message was originally sent on behalf of a chat to a group chat.
 *
 * @see     https://core.telegram.org/bots/api#messageoriginchat
 *
 * @package Telegram\Type
 */
class MessageOriginChat extends MessageOrigin
{
    /**
     * Type of the message origin, always “chat”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_CHAT;

    /**
     * Date the message was sent originally in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Chat that sent the message originally
     *
     * @var Chat
     */
    protected ?Chat $sender_chat = null;

    /**
     * Optional. For messages originally sent by an anonymous chat administrator, original message author signature
     *
     * @var string
     */
    protected ?string $author_signature = null;

    /**
     * @return integer
     */
    public function getDate(): ?int
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate(?int $date): static
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getSenderChat(): ?Chat
    {
        return $this->sender_chat;
    }

    /**
     * @param Chat $sender_chat
     *
     * @return $this
     */
    public function setSenderChat(?Chat $sender_chat): static
    {
        $this->sender_chat = $sender_chat;

        return $this;
    }

    /**
     * @return string
     */
    public function getAuthorSignature(): ?string
    {
        return $this->author_signature;
    }

    /**
     * @param string $author_signature
     *
     * @return $this
     */
    public function setAuthorSignature(?string $author_signature): static
    {
        $this->author_signature = $author_signature;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('sender_chat', false, Chat::class);

        $this->checkVarAndSet('author_signature', true);
    }
}
