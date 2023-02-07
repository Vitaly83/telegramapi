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
 * This object represents an answer of a user in a non-anonymous poll.
 *
 * @see     https://core.telegram.org/bots/api#pollanswer
 *
 * @package Telegram\Type
 */
class PollAnswer extends Generic
{
    /**
     * Unique poll identifier
     *
     * @var string
     */
    protected $poll_id;

    /**
     * The user, who changed the answer to the poll
     *
     * @var User
     */
    protected $user;

    /**
     * 0-based identifiers of answer options, chosen by the user. May be empty if the user retracted their vote.
     *
     * @var integer[]
     */
    protected $option_ids;

    /**
     * @return string
     */
    public function getPollId()
    {
        return $this->poll_id;
    }

    /**
     * @param string $poll_id
     *
     * @return $this
     */
    public function setPollId($poll_id)
    {
        $this->poll_id = $poll_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getOptionIds()
    {
        return $this->option_ids;
    }

    /**
     * @param integer[] $option_ids
     *
     * @return $this
     */
    public function setOptionIds($option_ids)
    {
        $this->option_ids = $option_ids;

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
        $this->checkVarAndSet('poll_id');
        $this->checkVarAndSet('user');
        $this->checkVarArrayAndSet('option_ids');
    }
}
