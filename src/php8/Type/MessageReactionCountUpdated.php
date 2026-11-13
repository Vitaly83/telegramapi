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
 * This object represents reaction changes on a message with anonymous reactions.
 *
 * @see     https://core.telegram.org/bots/api#messagereactioncountupdated
 *
 * @package Telegram\Type
 */
class MessageReactionCountUpdated extends Generic
{
    /**
     * The chat containing the message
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
     * Date of the change in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * List of reactions that are present on the message
     *
     * @var ReactionCount[]
     */
    protected ?array $reactions = null;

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
     * @return ReactionCount[]
     */
    public function getReactions(): ?array
    {
        return $this->reactions;
    }

    /**
     * @param ReactionCount[] $reactions
     *
     * @return $this
     */
    public function setReactions(?array $reactions): static
    {
        $this->reactions = $reactions;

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
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('message_id');
        $this->checkVarAndSet('date');
        $this->checkVarArrayAndSet('reactions', false, ReactionCount::class);
    }
}
