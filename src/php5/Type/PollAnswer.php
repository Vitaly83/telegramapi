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
     * Optional. The chat that changed the answer to the poll, if the voter is anonymous
     *
     * @var Chat
     */
    protected $voter_chat;

    /**
     * Optional. The user that changed the answer to the poll, if the voter isn't anonymous
     *
     * @var User
     */
    protected $user;

    /**
     * 0-based identifiers of chosen answer options. May be empty if the vote was retracted.
     *
     * @var integer[]
     */
    protected $option_ids;

    /**
     * Persistent identifiers of the chosen answer options. May be empty if the vote was retracted.
     *
     * @var string[]
     */
    protected $option_persistent_ids;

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
     * @return Chat
     */
    public function getVoterChat()
    {
        return $this->voter_chat;
    }

    /**
     * @param Chat $voter_chat
     *
     * @return $this
     */
    public function setVoterChat($voter_chat)
    {
        $this->voter_chat = $voter_chat;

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
     * @return string[]
     */
    public function getOptionPersistentIds()
    {
        return $this->option_persistent_ids;
    }

    /**
     * @param string[] $option_persistent_ids
     *
     * @return $this
     */
    public function setOptionPersistentIds($option_persistent_ids)
    {
        $this->option_persistent_ids = $option_persistent_ids;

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
        $this->checkVarAndSet('option_ids');
        $this->checkVarAndSet('option_persistent_ids');

        $this->checkVarAndSet('voter_chat', true, Chat::class);
        $this->checkVarAndSet('user', true, User::class);
    }
}
