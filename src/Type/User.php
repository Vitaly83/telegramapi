<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
 * This object represents a Telegram user or bot.
 *
 * @see     https://core.telegram.org/bots/api#user
 *
 * @package Telegram\Type
 */
class User extends Generic
{
    /**
     * Unique identifier for this user or bot
     *
     * @var integer
     */
    protected $id;

    /**
     * True, if this user is a bot
     *
     * @var boolean
     */
    protected $is_bot;

    /**
     * User‘s or bot’s first name
     *
     * @var string
     */
    protected $first_name;

    /**
     * Optional. User‘s or bot’s last name
     *
     * @var string
     */
    protected $last_name;

    /**
     * Optional. User‘s or bot’s username
     *
     * @var string
     */
    protected $username;

    /**
     * Optional. IETF language tag of the user's language
     *
     * @see https://en.wikipedia.org/wiki/IETF_language_tag
     *
     * @var string
     */
    protected $language_code;

    /**
     * Optional. True, if the bot can be invited to groups. Returned only in getMe.
     *
     * @var boolean
     */
    protected $can_join_groups;

    /**
     * Optional. True, if privacy mode is disabled for the bot. Returned only in getMe.
     *
     * @var boolean
     */
    protected $can_read_all_group_messages;

    /**
     * Optional. True, if the bot supports inline queries. Returned only in getMe.
     *
     * @var boolean
     */
    protected $supports_inline_queries;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return bool
     */
    public function isIsBot()
    {
        return $this->is_bot;
    }

    /**
     * @return string
     */
    public function getFirstName()
    {
        return $this->first_name;
    }

    /**
     * @return string
     */
    public function getLastName()
    {
        return $this->last_name;
    }

    /**
     * @return string
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * @return string
     */
    public function getLanguageCode()
    {
        return $this->language_code;
    }

    /**
     * @return bool
     */
    public function isCanJoinGroups()
    {
        return $this->can_join_groups;
    }

    /**
     * @return bool
     */
    public function isCanReadAllGroupMessages()
    {
        return $this->can_read_all_group_messages;
    }

    /**
     * @return bool
     */
    public function isSupportsInlineQueries()
    {
        return $this->supports_inline_queries;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    public function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('is_bot');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('language_code', true);
        $this->checkVarAndSet('can_join_groups', true);
        $this->checkVarAndSet('can_read_all_group_messages', true);
        $this->checkVarAndSet('supports_inline_queries', true);
    }
}
