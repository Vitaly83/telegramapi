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
 * This object represents a Telegram user or bot.
 *
 * @see     https://core.telegram.org/bots/api#user
 *
 * @package Telegram\Type
 */
class User extends Generic
{
    /**
     * Unique identifier for this user or bot. This number may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a
     * 64-bit integer or double-precision float type are safe for storing this identifier.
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
     * User's or bot's first name
     *
     * @var string
     */
    protected $first_name;

    /**
     * Optional. User's or bot's last name
     *
     * @var string
     */
    protected $last_name;

    /**
     * Optional. User's or bot's username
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
     * Optional. True, if this user is a Telegram Premium user
     *
     * @var boolean
     */
    protected $is_premium;

    /**
     * Optional. True, if this user added the bot to the attachment menu
     *
     * @var boolean
     */
    protected $added_to_attachment_menu;

    /**
     * Optional. True, if the bot can be invited to groups. Returned only in getMe.
     *
     * @var boolean
     */
    protected $can_join_groups;

    /**
     * Optional. True, if privacy mode is disabled for the bot. Returned only in getMe.
     *
     * @see https://core.telegram.org/bots/features#privacy-mode
     *
     * @var boolean
     */
    protected $can_read_all_group_messages;

    /**
     * Optional. True, if the bot supports guest queries from chats it is not a member of. Returned only in getMe.
     *
     * @var boolean
     */
    protected $supports_guest_queries;

    /**
     * Optional. True, if the bot supports inline queries. Returned only in getMe.
     *
     * @var boolean
     */
    protected $supports_inline_queries;

    /**
     * Optional. True, if the bot can be connected to a user account to manage it. Returned only in getMe.
     *
     * @var boolean
     */
    protected $can_connect_to_business;

    /**
     * Optional. True, if the bot has a main Web App. Returned only in getMe.
     *
     * @var boolean
     */
    protected $has_main_web_app;

    /**
     * Optional. True, if the bot has forum topic mode enabled in private chats. Returned only in getMe.
     *
     * @var boolean
     */
    protected $has_topics_enabled;

    /**
     * Optional. True, if the bot allows users to create and delete topics in private chats. Returned only in getMe.
     *
     * @var boolean
     */
    protected $allows_users_to_create_topics;

    /**
     * Optional. True, if other bots can be created to be controlled by the bot. Returned only in getMe.
     *
     * @var boolean
     */
    protected $can_manage_bots;

    /**
     * Optional. True, if the bot supports join request queries and can be assigned to process them. Returned only in
     * getMe.
     *
     * @var boolean
     */
    protected $supports_join_request_queries;

    /**
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBot()
    {
        return $this->is_bot;
    }

    /**
     * @param boolean $is_bot
     *
     * @return $this
     */
    public function setIsBot($is_bot)
    {
        $this->is_bot = $is_bot;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName()
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName($first_name)
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName()
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName($last_name)
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername($username)
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return string
     */
    public function getLanguageCode()
    {
        return $this->language_code;
    }

    /**
     * @param string $language_code
     *
     * @return $this
     */
    public function setLanguageCode($language_code)
    {
        $this->language_code = $language_code;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPremium()
    {
        return $this->is_premium;
    }

    /**
     * @param boolean $is_premium
     *
     * @return $this
     */
    public function setIsPremium($is_premium)
    {
        $this->is_premium = $is_premium;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAddedToAttachmentMenu()
    {
        return $this->added_to_attachment_menu;
    }

    /**
     * @param boolean $added_to_attachment_menu
     *
     * @return $this
     */
    public function setAddedToAttachmentMenu($added_to_attachment_menu)
    {
        $this->added_to_attachment_menu = $added_to_attachment_menu;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanJoinGroups()
    {
        return $this->can_join_groups;
    }

    /**
     * @param boolean $can_join_groups
     *
     * @return $this
     */
    public function setCanJoinGroups($can_join_groups)
    {
        $this->can_join_groups = $can_join_groups;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanReadAllGroupMessages()
    {
        return $this->can_read_all_group_messages;
    }

    /**
     * @param boolean $can_read_all_group_messages
     *
     * @return $this
     */
    public function setCanReadAllGroupMessages($can_read_all_group_messages)
    {
        $this->can_read_all_group_messages = $can_read_all_group_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsGuestQueries()
    {
        return $this->supports_guest_queries;
    }

    /**
     * @param boolean $supports_guest_queries
     *
     * @return $this
     */
    public function setSupportsGuestQueries($supports_guest_queries)
    {
        $this->supports_guest_queries = $supports_guest_queries;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsInlineQueries()
    {
        return $this->supports_inline_queries;
    }

    /**
     * @param boolean $supports_inline_queries
     *
     * @return $this
     */
    public function setSupportsInlineQueries($supports_inline_queries)
    {
        $this->supports_inline_queries = $supports_inline_queries;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanConnectToBusiness()
    {
        return $this->can_connect_to_business;
    }

    /**
     * @param boolean $can_connect_to_business
     *
     * @return $this
     */
    public function setCanConnectToBusiness($can_connect_to_business)
    {
        $this->can_connect_to_business = $can_connect_to_business;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMainWebApp()
    {
        return $this->has_main_web_app;
    }

    /**
     * @param boolean $has_main_web_app
     *
     * @return $this
     */
    public function setHasMainWebApp($has_main_web_app)
    {
        $this->has_main_web_app = $has_main_web_app;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasTopicsEnabled()
    {
        return $this->has_topics_enabled;
    }

    /**
     * @param boolean $has_topics_enabled
     *
     * @return $this
     */
    public function setHasTopicsEnabled($has_topics_enabled)
    {
        $this->has_topics_enabled = $has_topics_enabled;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowsUsersToCreateTopics()
    {
        return $this->allows_users_to_create_topics;
    }

    /**
     * @param boolean $allows_users_to_create_topics
     *
     * @return $this
     */
    public function setAllowsUsersToCreateTopics($allows_users_to_create_topics)
    {
        $this->allows_users_to_create_topics = $allows_users_to_create_topics;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageBots()
    {
        return $this->can_manage_bots;
    }

    /**
     * @param boolean $can_manage_bots
     *
     * @return $this
     */
    public function setCanManageBots($can_manage_bots)
    {
        $this->can_manage_bots = $can_manage_bots;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsJoinRequestQueries()
    {
        return $this->supports_join_request_queries;
    }

    /**
     * @param boolean $supports_join_request_queries
     *
     * @return $this
     */
    public function setSupportsJoinRequestQueries($supports_join_request_queries)
    {
        $this->supports_join_request_queries = $supports_join_request_queries;

        return $this;
    }

    /**
     * Alias of isIsBot()
     *
     * @return boolean
     */
    public function isBot()
    {
        return $this->is_bot;
    }

    /**
     * Alias of isIsPremium()
     *
     * @return boolean
     */
    public function isPremium()
    {
        return $this->is_premium;
    }

    /**
     * Alias of isCanJoinGroups()
     *
     * @return boolean
     */
    public function canJoinGroups()
    {
        return $this->can_join_groups;
    }

    /**
     * Alias of isCanReadAllGroupMessages()
     *
     * @return boolean
     */
    public function canReadAllGroupMessages()
    {
        return $this->can_read_all_group_messages;
    }

    /**
     * Alias of isCanConnectToBusiness()
     *
     * @return boolean
     */
    public function canConnectToBusiness()
    {
        return $this->can_connect_to_business;
    }

    /**
     * Alias of isHasMainWebApp()
     *
     * @return boolean
     */
    public function hasMainWebApp()
    {
        return $this->has_main_web_app;
    }

    /**
     * Alias of isHasTopicsEnabled()
     *
     * @return boolean
     */
    public function hasTopicsEnabled()
    {
        return $this->has_topics_enabled;
    }

    /**
     * Alias of isCanManageBots()
     *
     * @return boolean
     */
    public function canManageBots()
    {
        return $this->can_manage_bots;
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
        $this->checkVarAndSet('is_bot');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('language_code', true);
        $this->checkVarAndSet('is_premium', true);
        $this->checkVarAndSet('added_to_attachment_menu', true);
        $this->checkVarAndSet('can_join_groups', true);
        $this->checkVarAndSet('can_read_all_group_messages', true);
        $this->checkVarAndSet('supports_guest_queries', true);
        $this->checkVarAndSet('supports_inline_queries', true);
        $this->checkVarAndSet('can_connect_to_business', true);
        $this->checkVarAndSet('has_main_web_app', true);
        $this->checkVarAndSet('has_topics_enabled', true);
        $this->checkVarAndSet('allows_users_to_create_topics', true);
        $this->checkVarAndSet('can_manage_bots', true);
        $this->checkVarAndSet('supports_join_request_queries', true);
    }
}
