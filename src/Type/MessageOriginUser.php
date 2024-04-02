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
 * The message was originally sent by a known user.
 *
 * @see     https://core.telegram.org/bots/api#messageoriginuser
 *
 * @package Telegram\Type
 */
class MessageOriginUser extends MessageOrigin
{
    /**
     * Type of the message origin, always “user”
     *
     * @var string
     */
    protected $type = self::TYPE_USER;

    /**
     * Date the message was sent originally in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * User that sent the message originally
     *
     * @var User
     */
    protected $sender_user;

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
     * @return User
     */
    public function getSenderUser()
    {
        return $this->sender_user;
    }

    /**
     * @param User $sender_user
     *
     * @return $this
     */
    public function setSenderUser($sender_user)
    {
        $this->sender_user = $sender_user;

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
        $this->checkVarAndSet('sender_user', false, User::class);
    }
}
