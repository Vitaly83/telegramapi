<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
 * This object represents a boost removed from a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatboostremoved
 *
 * @package Telegram\Type
 */
class ChatBoostRemoved extends Generic
{
    /**
     * Chat which was boosted
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Unique identifier of the boost
     *
     * @var string
     */
    protected $boost_id;

    /**
     * Point in time (Unix timestamp) when the boost was removed
     *
     * @var integer
     */
    protected $remove_date;

    /**
     * Source of the removed boost
     *
     * @var ChatBoostSource
     */
    protected $source;

    /**
     * @return string
     */
    public function getBoostId()
    {
        return $this->boost_id;
    }

    /**
     * @param string $boost_id
     *
     * @return $this
     */
    public function setBoostId($boost_id)
    {
        $this->boost_id = $boost_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRemoveDate()
    {
        return $this->remove_date;
    }

    /**
     * @param integer $remove_date
     *
     * @return $this
     */
    public function setRemoveDate($remove_date)
    {
        $this->remove_date = $remove_date;

        return $this;
    }

    /**
     * @return ChatBoostSource
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * @param ChatBoostSource $source
     *
     * @return $this
     */
    public function setSource($source)
    {
        $this->source = $source;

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
     * @return ChatBoost
     */
    public function getBoost()
    {
        return $this->boost;
    }

    /**
     * @param ChatBoost $boost
     *
     * @return $this
     */
    public function setBoost($boost)
    {
        $this->boost = $boost;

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
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('boost_id');
        $this->checkVarAndSet('remove_date');
        $this->checkVarAndSet('source', false, ChatBoostSource::class);
    }
}
