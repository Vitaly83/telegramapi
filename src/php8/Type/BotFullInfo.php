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
    protected ?int $id = null;

    /**
     * Always True
     *
     * @var boolean
     */
    protected ?bool $is_bot = null;

    /**
     * Bot's first name
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Bot's username
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. If non-empty, the list of all active usernames of the bot
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#collectible-usernames
     *
     * @var string[]
     */
    protected ?array $active_usernames = null;

    /**
     * True, if the bot can be added to groups
     *
     * @var boolean
     */
    protected ?bool $can_join_groups = null;

    /**
     * True, if privacy mode is disabled for the bot
     *
     * @see https://core.telegram.org/bots/features#privacy-mode
     *
     * @var boolean
     */
    protected ?bool $can_read_all_group_messages = null;

    /**
     * True, if the bot supports guest queries from chats it is not a member of
     *
     * @var boolean
     */
    protected ?bool $supports_guest_queries = null;

    /**
     * True, if the bot supports inline queries
     *
     * @var boolean
     */
    protected ?bool $supports_inline_queries = null;

    /**
     * Optional. Placeholder for inline queries, which is shown in the input field after the bot's username; omitted if
     * the default placeholder is used
     *
     * @var string
     */
    protected ?string $inline_query_placeholder = null;

    /**
     * True, if the bot requests the location of the user with every inline query
     *
     * @var boolean
     */
    protected ?bool $needs_inline_query_location = null;

    /**
     * True, if the bot can be connected to a user account to manage it
     *
     * @var boolean
     */
    protected ?bool $can_connect_to_business = null;

    /**
     * True, if the bot has a main Web App
     *
     * @var boolean
     */
    protected ?bool $has_main_web_app = null;

    /**
     * True, if the bot has forum topic mode enabled in private chats
     *
     * @var boolean
     */
    protected ?bool $has_topics_enabled = null;

    /**
     * True, if the bot allows users to create and delete topics in private chats
     *
     * @var boolean
     */
    protected ?bool $allows_users_to_create_topics = null;

    /**
     * True, if topics in private chats with the bot are shown in a sidebar
     *
     * @var boolean
     */
    protected ?bool $has_topic_sidebar = null;

    /**
     * True, if other bots can be created to be controlled by the bot
     *
     * @var boolean
     */
    protected ?bool $can_manage_bots = null;

    /**
     * True, if the bot supports join request queries and can be assigned to process them
     *
     * @var boolean
     */
    protected ?bool $supports_join_request_queries = null;

    /**
     * @return integer
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBot(): ?bool
    {
        return $this->is_bot;
    }

    /**
     * @param boolean $is_bot
     *
     * @return $this
     */
    public function setIsBot(?bool $is_bot): static
    {
        $this->is_bot = $is_bot;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName(?string $first_name): static
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getActiveUsernames(): ?array
    {
        return $this->active_usernames;
    }

    /**
     * @param string[] $active_usernames
     *
     * @return $this
     */
    public function setActiveUsernames(?array $active_usernames): static
    {
        $this->active_usernames = $active_usernames;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanJoinGroups(): ?bool
    {
        return $this->can_join_groups;
    }

    /**
     * @param boolean $can_join_groups
     *
     * @return $this
     */
    public function setCanJoinGroups(?bool $can_join_groups): static
    {
        $this->can_join_groups = $can_join_groups;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanReadAllGroupMessages(): ?bool
    {
        return $this->can_read_all_group_messages;
    }

    /**
     * @param boolean $can_read_all_group_messages
     *
     * @return $this
     */
    public function setCanReadAllGroupMessages(?bool $can_read_all_group_messages): static
    {
        $this->can_read_all_group_messages = $can_read_all_group_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsGuestQueries(): ?bool
    {
        return $this->supports_guest_queries;
    }

    /**
     * @param boolean $supports_guest_queries
     *
     * @return $this
     */
    public function setSupportsGuestQueries(?bool $supports_guest_queries): static
    {
        $this->supports_guest_queries = $supports_guest_queries;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsInlineQueries(): ?bool
    {
        return $this->supports_inline_queries;
    }

    /**
     * @param boolean $supports_inline_queries
     *
     * @return $this
     */
    public function setSupportsInlineQueries(?bool $supports_inline_queries): static
    {
        $this->supports_inline_queries = $supports_inline_queries;

        return $this;
    }

    /**
     * @return string
     */
    public function getInlineQueryPlaceholder(): ?string
    {
        return $this->inline_query_placeholder;
    }

    /**
     * @param string $inline_query_placeholder
     *
     * @return $this
     */
    public function setInlineQueryPlaceholder(?string $inline_query_placeholder): static
    {
        $this->inline_query_placeholder = $inline_query_placeholder;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedsInlineQueryLocation(): ?bool
    {
        return $this->needs_inline_query_location;
    }

    /**
     * @param boolean $needs_inline_query_location
     *
     * @return $this
     */
    public function setNeedsInlineQueryLocation(?bool $needs_inline_query_location): static
    {
        $this->needs_inline_query_location = $needs_inline_query_location;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanConnectToBusiness(): ?bool
    {
        return $this->can_connect_to_business;
    }

    /**
     * @param boolean $can_connect_to_business
     *
     * @return $this
     */
    public function setCanConnectToBusiness(?bool $can_connect_to_business): static
    {
        $this->can_connect_to_business = $can_connect_to_business;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMainWebApp(): ?bool
    {
        return $this->has_main_web_app;
    }

    /**
     * @param boolean $has_main_web_app
     *
     * @return $this
     */
    public function setHasMainWebApp(?bool $has_main_web_app): static
    {
        $this->has_main_web_app = $has_main_web_app;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasTopicsEnabled(): ?bool
    {
        return $this->has_topics_enabled;
    }

    /**
     * @param boolean $has_topics_enabled
     *
     * @return $this
     */
    public function setHasTopicsEnabled(?bool $has_topics_enabled): static
    {
        $this->has_topics_enabled = $has_topics_enabled;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowsUsersToCreateTopics(): ?bool
    {
        return $this->allows_users_to_create_topics;
    }

    /**
     * @param boolean $allows_users_to_create_topics
     *
     * @return $this
     */
    public function setAllowsUsersToCreateTopics(?bool $allows_users_to_create_topics): static
    {
        $this->allows_users_to_create_topics = $allows_users_to_create_topics;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasTopicSidebar(): ?bool
    {
        return $this->has_topic_sidebar;
    }

    /**
     * @param boolean $has_topic_sidebar
     *
     * @return $this
     */
    public function setHasTopicSidebar(?bool $has_topic_sidebar): static
    {
        $this->has_topic_sidebar = $has_topic_sidebar;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageBots(): ?bool
    {
        return $this->can_manage_bots;
    }

    /**
     * @param boolean $can_manage_bots
     *
     * @return $this
     */
    public function setCanManageBots(?bool $can_manage_bots): static
    {
        $this->can_manage_bots = $can_manage_bots;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsJoinRequestQueries(): ?bool
    {
        return $this->supports_join_request_queries;
    }

    /**
     * @param boolean $supports_join_request_queries
     *
     * @return $this
     */
    public function setSupportsJoinRequestQueries(?bool $supports_join_request_queries): static
    {
        $this->supports_join_request_queries = $supports_join_request_queries;

        return $this;
    }

    /**
     * Alias of isIsBot()
     *
     * @return boolean
     */
    public function isBot(): ?bool
    {
        return $this->is_bot;
    }

    /**
     * Alias of isCanJoinGroups()
     *
     * @return boolean
     */
    public function canJoinGroups(): ?bool
    {
        return $this->can_join_groups;
    }

    /**
     * Alias of isCanReadAllGroupMessages()
     *
     * @return boolean
     */
    public function canReadAllGroupMessages(): ?bool
    {
        return $this->can_read_all_group_messages;
    }

    /**
     * Alias of isCanConnectToBusiness()
     *
     * @return boolean
     */
    public function canConnectToBusiness(): ?bool
    {
        return $this->can_connect_to_business;
    }

    /**
     * Alias of isHasMainWebApp()
     *
     * @return boolean
     */
    public function hasMainWebApp(): ?bool
    {
        return $this->has_main_web_app;
    }

    /**
     * Alias of isHasTopicsEnabled()
     *
     * @return boolean
     */
    public function hasTopicsEnabled(): ?bool
    {
        return $this->has_topics_enabled;
    }

    /**
     * Alias of isHasTopicSidebar()
     *
     * @return boolean
     */
    public function hasTopicSidebar(): ?bool
    {
        return $this->has_topic_sidebar;
    }

    /**
     * Alias of isCanManageBots()
     *
     * @return boolean
     */
    public function canManageBots(): ?bool
    {
        return $this->can_manage_bots;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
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
