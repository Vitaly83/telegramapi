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
 * This object describes an update about a user stopping message generation.
 *
 * @see     https://core.telegram.org/bots/api#messagegenerationstopped
 *
 * @package Telegram\Type
 */
class MessageGenerationStopped extends Generic
{
    /**
     * Chat in which the message is generated
     *
     * @var Chat
     */
    protected ?Chat $chat = null;

    /**
     * Optional. Unique identifier of the message thread in which the message is generated
     *
     * @var integer
     */
    protected ?int $message_thread_id = null;

    /**
     * Unique identifier of the message draft which was stopped
     *
     * @var integer
     */
    protected ?int $draft_id = null;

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
    public function getMessageThreadId(): ?int
    {
        return $this->message_thread_id;
    }

    /**
     * @param integer $message_thread_id
     *
     * @return $this
     */
    public function setMessageThreadId(?int $message_thread_id): static
    {
        $this->message_thread_id = $message_thread_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDraftId(): ?int
    {
        return $this->draft_id;
    }

    /**
     * @param integer $draft_id
     *
     * @return $this
     */
    public function setDraftId(?int $draft_id): static
    {
        $this->draft_id = $draft_id;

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
        $this->checkVarAndSet('draft_id');

        $this->checkVarAndSet('message_thread_id', true);
    }
}
