<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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
 * This object is received when messages are deleted from a connected business account.
 *
 * @see     https://core.telegram.org/bots/api#businessmessagesdeleted
 *
 * @package Telegram\Type
 */
class BusinessMessagesDeleted extends Generic
{
    /**
     * Unique identifier of the business connection
     *
     * @var string
     */
    protected $business_connection_id;

    /**
     * Information about a chat in the business account. The bot may not have access to the chat or the corresponding
     * user.
     *
     * @var Chat
     */
    protected $chat;

    /**
     * A JSON-serialized list of identifiers of deleted messages in the chat of the business account
     *
     * @var integer[]
     */
    protected $message_ids;

    /**
     * @return string
     */
    public function getBusinessConnectionId()
    {
        return $this->business_connection_id;
    }

    /**
     * @param string $business_connection_id
     *
     * @return $this
     */
    public function setBusinessConnectionId($business_connection_id)
    {
        $this->business_connection_id = $business_connection_id;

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
     * @return integer[]
     */
    public function getMessageIds()
    {
        return $this->message_ids;
    }

    /**
     * @param integer[] $message_ids
     *
     * @return $this
     */
    public function setMessageIds($message_ids)
    {
        $this->message_ids = $message_ids;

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
        $this->checkVarAndSet('business_connection_id');
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarArrayAndSet('message_ids');
    }
}
