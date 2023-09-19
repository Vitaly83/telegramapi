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
 * Represents a chat member that was banned in the chat and can't return to the chat or view chat messages.
 *
 * @see     https://core.telegram.org/bots/api#chatmemberbanned
 *
 * @package Telegram\Type
 */
class ChatMemberBanned extends ChatMember
{
    /**
     * The member's status in the chat, always “kicked”
     *
     * @var string
     */
    protected $status = self::STATUS_KICKED;

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * Date when restrictions will be lifted for this user; unix time. If 0, then the user is banned forever
     *
     * @var integer
     */
    protected $until_date;

    /**
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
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
     * @return integer
     */
    public function getUntilDate()
    {
        return $this->until_date;
    }

    /**
     * @param integer $until_date
     *
     * @return $this
     */
    public function setUntilDate($until_date)
    {
        $this->until_date = $until_date;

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
        //$this->checkVarAndSet('status');
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('until_date');
    }
}
