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
 * This object represents an incoming query from a widget in a message sent by the bot or via the bot. Use
 * answerWidgetQuery to answer the query. Each user can send at most 5 queries per 5 seconds to the bot from all its
 * widgets.
 *
 * @see     https://core.telegram.org/bots/api#widgetquery
 *
 * @package Telegram\Type
 */
class WidgetQuery extends Generic
{
    const CHAT_TYPE_SENDER     = 'sender';
    const CHAT_TYPE_PRIVATE    = 'private';
    const CHAT_TYPE_GROUP      = 'group';
    const CHAT_TYPE_SUPERGROUP = 'supergroup';
    const CHAT_TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this query
     *
     * @var string
     */
    protected $id;

    /**
     * Sender
     *
     * @var User
     */
    protected $from;

    /**
     * Optional. Chat with the message containing the widget; omitted if the widget is in an inline message
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Optional. Identifier of the message containing the widget; omitted if the widget is in an inline message
     *
     * @var integer
     */
    protected $message_id;

    /**
     * Optional. Identifier of the inline message containing the widget
     *
     * @var string
     */
    protected $inline_message_id;

    /**
     * Global identifier, uniquely corresponding to the chat to which the message with the widget was sent
     *
     * @var string
     */
    protected $chat_instance;

    /**
     * Optional. For widgets in inline messages, type of the chat to which the message was sent. Can be either “sender”
     * for a private chat with the inline query sender, “private”, “group”, “supergroup”, or “channel”.
     *
     * @var string
     */
    protected $chat_type;

    /**
     * Type of the query
     *
     * @var WidgetQueryType
     */
    protected $type;

    /**
     * Data of the query, 1-64 bytes
     *
     * @var string
     */
    protected $data;

    /**
     * Optional. Unique identifier of the shared widget, which sent the query; omitted if the widget isn't shared
     *
     * @var string
     */
    protected $widget_id;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom()
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom($from)
    {
        $this->from = $from;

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
    public function getInlineMessageId()
    {
        return $this->inline_message_id;
    }

    /**
     * @param string $inline_message_id
     *
     * @return $this
     */
    public function setInlineMessageId($inline_message_id)
    {
        $this->inline_message_id = $inline_message_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getChatInstance()
    {
        return $this->chat_instance;
    }

    /**
     * @param string $chat_instance
     *
     * @return $this
     */
    public function setChatInstance($chat_instance)
    {
        $this->chat_instance = $chat_instance;

        return $this;
    }

    /**
     * @return string
     */
    public function getChatType()
    {
        return $this->chat_type;
    }

    /**
     * @param string $chat_type
     *
     * @return $this
     */
    public function setChatType($chat_type)
    {
        $this->chat_type = $chat_type;

        return $this;
    }

    /**
     * @return WidgetQueryType
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param WidgetQueryType $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getWidgetId()
    {
        return $this->widget_id;
    }

    /**
     * @param string $widget_id
     *
     * @return $this
     */
    public function setWidgetId($widget_id)
    {
        $this->widget_id = $widget_id;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('chat_instance');
        $this->checkVarAndSet('type', false, WidgetQueryType::class);
        $this->checkVarAndSet('data');

        $this->checkVarAndSet('chat', true, Chat::class);
        $this->checkVarAndSet('message_id', true);
        $this->checkVarAndSet('inline_message_id', true);
        $this->checkVarAndSet('chat_type', true);
        $this->checkVarAndSet('widget_id', true);
    }
}
