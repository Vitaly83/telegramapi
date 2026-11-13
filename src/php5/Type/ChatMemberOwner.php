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
 * Represents a chat member that owns the chat and has all administrator privileges.
 *
 * @see     https://core.telegram.org/bots/api#chatmemberowner
 *
 * @package Telegram\Type
 */
class ChatMemberOwner extends ChatMember
{
    /**
     * The member's status in the chat, always “creator”
     *
     * @var string
     */
    protected $status = self::STATUS_CREATOR;

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * True, if the user's presence in the chat is hidden
     *
     * @var boolean
     */
    protected $is_anonymous;

    /**
     * Optional. Custom title for this user
     *
     * @var string
     */
    protected $custom_title;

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
     * @return boolean
     */
    public function isIsAnonymous()
    {
        return $this->is_anonymous;
    }

    /**
     * @param boolean $is_anonymous
     *
     * @return $this
     */
    public function setIsAnonymous($is_anonymous)
    {
        $this->is_anonymous = $is_anonymous;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomTitle()
    {
        return $this->custom_title;
    }

    /**
     * @param string $custom_title
     *
     * @return $this
     */
    public function setCustomTitle($custom_title)
    {
        $this->custom_title = $custom_title;

        return $this;
    }

    /**
     * Alias of isIsAnonymous()
     *
     * @return boolean
     */
    public function isAnonymous()
    {
        return $this->is_anonymous;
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
        $this->checkVarAndSet('is_anonymous');

        $this->checkVarAndSet('custom_title', true);
    }
}
