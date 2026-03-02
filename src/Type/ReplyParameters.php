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
 * Describes reply parameters for the message that is being sent.
 *
 * @see     https://core.telegram.org/bots/api#replyparameters
 *
 * @package Telegram
 */
class ReplyParameters extends Generic
{
    /**
     * Identifier of the message that will be replied to in the current chat, or in the chat chat_id if it is specified
     *
     * @var integer
     */
    protected $message_id;

    /**
     * Optional. If the message to be replied to is from a different chat, unique identifier for the chat or username
     * of the channel (in the format @channelusername)
     *
     * @var integer|string
     */
    protected $chat_id;

    /**
     * Optional. Pass True if the message should be sent even if the specified message to be replied to is not found;
     * can be used only for replies in the same chat and forum topic.
     *
     * @var boolean
     */
    protected $allow_sending_without_reply;

    /**
     * Optional. Quoted part of the message to be replied to; 0-1024 characters after entities parsing. The quote must
     * be an exact substring of the message to be replied to, including bold, italic, underline, strikethrough,
     * spoiler, and custom_emoji entities. The message will fail to send if the quote isn't found in the original
     * message.
     *
     * @var string
     */
    protected $quote;

    /**
     * Optional. Mode for parsing entities in the quote. See formatting options for more details.
     *
     * @var string
     */
    protected $quote_parse_mode;

    /**
     * Optional. A JSON-serialized list of special entities that appear in the quote. It can be specified instead of
     * quote_parse_mode.
     *
     * @var MessageEntity[]
     */
    protected $quote_entities;

    /**
     * Optional. Position of the quote in the original message in UTF-16 code units
     *
     * @var integer
     */
    protected $quote_position;

    /**
     * Optional. Identifier of the specific checklist task to be replied to
     *
     * @var integer
     */
    protected $checklist_task_id;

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
     * @return integer|string
     */
    public function getChatId()
    {
        return $this->chat_id;
    }

    /**
     * @param integer|string $chat_id
     *
     * @return $this
     */
    public function setChatId($chat_id)
    {
        $this->chat_id = $chat_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowSendingWithoutReply()
    {
        return $this->allow_sending_without_reply;
    }

    /**
     * @param boolean $allow_sending_without_reply
     *
     * @return $this
     */
    public function setAllowSendingWithoutReply($allow_sending_without_reply)
    {
        $this->allow_sending_without_reply = $allow_sending_without_reply;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuote()
    {
        return $this->quote;
    }

    /**
     * @param string $quote
     *
     * @return $this
     */
    public function setQuote($quote)
    {
        $this->quote = $quote;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuoteParseMode()
    {
        return $this->quote_parse_mode;
    }

    /**
     * @param string $quote_parse_mode
     *
     * @return $this
     */
    public function setQuoteParseMode($quote_parse_mode)
    {
        $this->quote_parse_mode = $quote_parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getQuoteEntities()
    {
        return $this->quote_entities;
    }

    /**
     * @param MessageEntity[] $quote_entities
     *
     * @return $this
     */
    public function setQuoteEntities($quote_entities)
    {
        $this->quote_entities = $quote_entities;

        return $this;
    }

    /**
     * @return integer
     */
    public function getQuotePosition()
    {
        return $this->quote_position;
    }

    /**
     * @param integer $quote_position
     *
     * @return $this
     */
    public function setQuotePosition($quote_position)
    {
        $this->quote_position = $quote_position;

        return $this;
    }

    /**
     * @return integer
     */
    public function getChecklistTaskId()
    {
        return $this->checklist_task_id;
    }

    /**
     * @param integer $checklist_task_id
     *
     * @return $this
     */
    public function setChecklistTaskId($checklist_task_id)
    {
        $this->checklist_task_id = $checklist_task_id;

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
        $this->checkVarAndSet('message_id');

        $this->checkVarAndSet('chat_id', true);
        $this->checkVarAndSet('allow_sending_without_reply', true);
        $this->checkVarAndSet('quote', true);
        $this->checkVarAndSet('quote_parse_mode', true);
        $this->checkVarAndSet('quote_entities', true, MessageEntity::class);
        $this->checkVarAndSet('quote_position', true);
        $this->checkVarAndSet('checklist_task_id', true);
    }
}
