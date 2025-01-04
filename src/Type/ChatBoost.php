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
 * This object contains information about a chat boost.
 *
 * @see     https://core.telegram.org/bots/api#chatboost
 *
 * @package Telegram\Type
 */
class ChatBoost extends Generic
{
    /**
     * Unique identifier of the boost
     *
     * @var string
     */
    protected $boost_id;

    /**
     * Point in time (Unix timestamp) when the chat was boosted
     *
     * @var integer
     */
    protected $add_date;

    /**
     * Point in time (Unix timestamp) when the boost will automatically expire, unless the booster's Telegram Premium
     * subscription is prolonged
     *
     * @var integer
     */
    protected $expiration_date;

    /**
     * Source of the added boost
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
    public function getAddDate()
    {
        return $this->add_date;
    }

    /**
     * @param integer $add_date
     *
     * @return $this
     */
    public function setAddDate($add_date)
    {
        $this->add_date = $add_date;

        return $this;
    }

    /**
     * @return integer
     */
    public function getExpirationDate()
    {
        return $this->expiration_date;
    }

    /**
     * @param integer $expiration_date
     *
     * @return $this
     */
    public function setExpirationDate($expiration_date)
    {
        $this->expiration_date = $expiration_date;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('boost_id');
        $this->checkVarAndSet('add_date');
        $this->checkVarAndSet('expiration_date');
        $this->checkVarAndSet('source', false, ChatBoostSource::class);
    }
}
