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
 * Describes the connection of the bot with a business account.
 *
 * @see     https://core.telegram.org/bots/api#businessconnection
 *
 * @package Telegram\Type
 */
class BusinessConnection extends Generic
{
    /**
     * Unique identifier of the business connection
     *
     * @var string
     */
    protected $id;

    /**
     * Business account user that created the business connection
     *
     * @var User
     */
    protected $user;

    /**
     * Identifier of a private chat with the user who created the business connection. This number may have more than 32
     * significant bits and some programming languages may have difficulty/silent defects in interpreting it. But it has
     * at most 52 significant bits, so a 64-bit integer or double-precision float type are safe for storing this
     * identifier.
     *
     * @var integer
     */
    protected $user_chat_id;

    /**
     * Date the connection was established in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Optional. Rights of the business bot
     *
     * @var BusinessBotRights
     */
    protected $rights;

    /**
     * True, if the connection is active
     *
     * @var boolean
     */
    protected $is_enabled;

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
    public function getUserChatId()
    {
        return $this->user_chat_id;
    }

    /**
     * @param integer $user_chat_id
     *
     * @return $this
     */
    public function setUserChatId($user_chat_id)
    {
        $this->user_chat_id = $user_chat_id;

        return $this;
    }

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
     * @return BusinessBotRights
     */
    public function getRights()
    {
        return $this->rights;
    }

    /**
     * @param BusinessBotRights $rights
     *
     * @return $this
     */
    public function setRights($rights)
    {
        $this->rights = $rights;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsEnabled()
    {
        return $this->is_enabled;
    }

    /**
     * @param boolean $is_enabled
     *
     * @return $this
     */
    public function setIsEnabled($is_enabled)
    {
        $this->is_enabled = $is_enabled;

        return $this;
    }

    /**
     * Alias of isIsEnabled()
     *
     * @return boolean
     */
    public function isEnabled()
    {
        return $this->is_enabled;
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
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('user_chat_id');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('is_enabled');

        $this->checkVarAndSet('rights', true, BusinessBotRights::class);
    }
}
