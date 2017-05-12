<?php
/*
 * MIT License
 *
 * Copyright (c) 2017 Vitaly Khatlamadzhiyan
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

/**
 * This object represents a chat.
 *
 * @package Telegram
 */
class Chat extends Generic
{
    const TYPE_PRIVATE    = 'private';
    const TYPE_GROUP      = 'group';
    const TYPE_SUPERGROUP = 'supergroup';
    const TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this chat. This number may be greater than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But it smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    public $id;

    /**
     * Type of chat, can be either “private”, “group”, “supergroup” or “channel”
     *
     * @var string
     */
    public $type;

    /**
     * Optional. Title, for supergroups, channels and group chats
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Username, for private chats, supergroups and channels if available
     *
     * @var string
     */
    public $username;

    /**
     * Optional. First name of the other party in a private chat
     *
     * @var string
     */
    public $first_name;

    /**
     * Optional. Last name of the other party in a private chat
     *
     * @var string
     */
    public $last_name;

    /**
     * Optional. True if a group has ‘All Members Are Admins’ enabled.
     *
     * @var boolean
     */
    public $all_members_are_administrators;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('type');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('first_name', true);
        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('all_members_are_administrators', true);
    }
}
