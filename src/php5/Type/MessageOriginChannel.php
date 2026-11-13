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
    protected $type = self::TYPE_CHANNEL;

    /**
     * Date the message was sent originally in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Channel chat to which the message was originally sent
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Unique message identifier inside the chat
     *
     * @var integer
     */
    protected $message_id;

    /**
     * Optional. Signature of the original post author
     *
     * @var string
     */
    protected $author_signature;

    /**
     * @return integer
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat($chat)
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageId()
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId($message_id)
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getAuthorSignature()
    {
        return $this->author_signature;
    }

    /**
     * @param string $author_signature
     *
     * @return $this
     */
    public function setAuthorSignature($author_signature)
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
    protected function _check()
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('message_id');

        $this->checkVarAndSet('author_signature', true);
    }
}
