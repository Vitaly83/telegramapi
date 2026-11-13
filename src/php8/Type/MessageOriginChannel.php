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
 * The message was originally sent to a channel chat.
 *
 * @see     https://core.telegram.org/bots/api#messageoriginchannel
 *
 * @package Telegram\Type
 */
class MessageOriginChannel extends MessageOrigin
{
    /**
     * Type of the message origin, always “channel”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_CHANNEL;

    /**
     * Date the message was sent originally in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Channel chat to which the message was originally sent
     *
     * @var Chat
     */
    protected ?Chat $chat = null;

    /**
     * Unique message identifier inside the chat
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * Optional. Signature of the original post author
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
    public function getChat(): ?Chat
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat(?Chat $chat): static
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageId(): ?int
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId(?int $message_id): static
    {
        $this->message_id = $message_id;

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
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('message_id');

        $this->checkVarAndSet('author_signature', true);
    }
}
