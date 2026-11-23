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
 * This object contains full information about the bot itself.
 *
 * @see     https://core.telegram.org/bots/api#botfullinfo
 *
 * @package Telegram\Type
 */
class BotFullInfo extends Generic
{
    /**
     * Unique identifier for this bot. This number may have more than 32 significant bits and some programming languages
     * may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a 64-bit
     * integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected $id;

    /**
     * Always True
     *
     * @var boolean
     */
    protected $is_bot;

    /**
     * Bot's first name
     *
     * @var string
     */
    protected $first_name;

    /**
     * Optional. Bot's username
     *
     * @var string
     */
    protected $username;

    /**
     * Optional. If non-empty, the list of all active usernames of the bot
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#collectible-usernames
     *
     * @var string[]
     */
    protected $active_usernames;

    /**
     * True, if the bot can be added to groups
     *
     * @var boolean
     */
    protected $can_join_groups;

    /**
     * True, if privacy mode is disabled for the bot
     *
     * @see https://core.telegram.org/bots/features#privacy-mode
     *
     * @var boolean
     */
    protected $can_read_all_group_messages;

    /**
     * True, if the bot supports guest queries from chats it is not a member of
     *
     * @var boolean
     */
    protected $supports_guest_queries;

    /**
     * True, if the bot supports inline queries
     *
     * @var boolean
     */
    protected $supports_inline_queries;

    /**
     * Optional. Placeholder for inline queries, which is shown in the input field after the bot's username; omitted if
     * the default placeholder is used
     *
     * @var string
     */
    protected $inline_query_placeholder;

    /**
     * True, if the bot requests the location of the user with every inline query
     *
     * @var boolean
     */
    protected $needs_inline_query_location;

    /**
     * True, if the bot can be connected to a user account to manage it
     *
     * @var boolean
     */
    protected $can_connect_to_business;

    /**
     * True, if the bot has a main Web App
     *
     * @var boolean
     */
    protected $has_main_web_app;

    /**
     * True, if the bot has forum topic mode enabled in private chats
     *
     * @var boolean
     */
    protected $has_topics_enabled;

    /**
     * True, if the bot allows users to create and delete topics in private chats
     *
     * @var boolean
     */
    protected $allows_users_to_create_topics;

    /**
     * True, if topics in private chats with the bot are shown in a sidebar
     *
     * @var boolean
     */
    protected $has_topic_sidebar;

    /**
     * True, if other bots can be created to be controlled by the bot
     *
     * @var boolean
     */
    protected $can_manage_bots;

    /**
     * True, if the bot supports join request queries and can be assigned to process them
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
     * @return string[]
     */
    public function getActiveUsernames()
    {
        return $this->active_usernames;
    }

    /**
     * @param string[] $active_usernames
     *
     * @return $this
     */
    public function setActiveUsernames($active_usernames)
    {
        $this->active_usernames = $active_usernames;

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
     * @return string
     */
    public function getInlineQueryPlaceholder()
    {
        return $this->inline_query_placeholder;
    }

    /**
     * @param string $inline_query_placeholder
     *
     * @return $this
     */
    public function setInlineQueryPlaceholder($inline_query_placeholder)
    {
        $this->inline_query_placeholder = $inline_query_placeholder;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedsInlineQueryLocation()
    {
        return $this->needs_inline_query_location;
    }

    /**
     * @param boolean $needs_inline_query_location
     *
     * @return $this
     */
    public function setNeedsInlineQueryLocation($needs_inline_query_location)
    {
        $this->needs_inline_query_location = $needs_inline_query_location;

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
    public function isHasTopicSidebar()
    {
        return $this->has_topic_sidebar;
    }

    /**
     * @param boolean $has_topic_sidebar
     *
     * @return $this
     */
    public function setHasTopicSidebar($has_topic_sidebar)
    {
        $this->has_topic_sidebar = $has_topic_sidebar;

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
     * Alias of isHasTopicSidebar()
     *
     * @return boolean
     */
    public function hasTopicSidebar()
    {
        return $this->has_topic_sidebar;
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
        $this->checkVarAndSet('can_join_groups');
        $this->checkVarAndSet('can_read_all_group_messages');
        $this->checkVarAndSet('supports_guest_queries');
        $this->checkVarAndSet('supports_inline_queries');
        $this->checkVarAndSet('needs_inline_query_location');
        $this->checkVarAndSet('can_connect_to_business');
        $this->checkVarAndSet('has_main_web_app');
        $this->checkVarAndSet('has_topics_enabled');
        $this->checkVarAndSet('allows_users_to_create_topics');
        $this->checkVarAndSet('has_topic_sidebar');
        $this->checkVarAndSet('can_manage_bots');
        $this->checkVarAndSet('supports_join_request_queries');

        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('active_usernames', true);
        $this->checkVarAndSet('inline_query_placeholder', true);
    }
}
