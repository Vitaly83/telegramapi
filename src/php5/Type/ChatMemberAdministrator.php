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
 * Represents a chat member that has some additional privileges.
 *
 * @see     https://core.telegram.org/bots/api#chatmemberadministrator
 *
 * @package Telegram\Type
 */
class ChatMemberAdministrator extends ChatMember
{
    /**
     * The member's status in the chat, always “administrator”
     *
     * @var string
     */
    protected $status = self::STATUS_ADMINISTRATOR;

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * True, if the bot is allowed to edit administrator privileges of that user
     *
     * @var boolean
     */
    protected $can_be_edited;

    /**
     * True, if the user's presence in the chat is hidden
     *
     * @var boolean
     */
    protected $is_anonymous;

    /**
     * True, if the administrator can access the chat event log, get boost list, see hidden supergroup and channel
     * members, report spam messages, ignore slow mode, and send messages to the chat without paying Telegram Stars.
     * Implied by any other administrator privilege.
     *
     * @var boolean
     */
    protected $can_manage_chat;

    /**
     * True, if the administrator can delete messages of other users
     *
     * @var boolean
     */
    protected $can_delete_messages;

    /**
     * True, if the administrator can manage video chats
     *
     * @var boolean
     */
    protected $can_manage_video_chats;

    /**
     * True, if the administrator can restrict, ban or unban chat members, or access supergroup statistics
     *
     * @var boolean
     */
    protected $can_restrict_members;

    /**
     * True, if the administrator can add new administrators with a subset of their own privileges or demote
     * administrators that they have promoted, directly or indirectly (promoted by administrators that were appointed by
     * the user)
     *
     * @var boolean
     */
    protected $can_promote_members;

    /**
     * True, if the user is allowed to change the chat title, photo and other settings
     *
     * @var boolean
     */
    protected $can_change_info;

    /**
     * True, if the user is allowed to invite new users to the chat
     *
     * @var boolean
     */
    protected $can_invite_users;

    /**
     * True, if the administrator can post stories to the chat
     *
     * @var boolean
     */
    protected $can_post_stories;

    /**
     * True, if the administrator can edit stories posted by other users, post stories to the chat page, pin chat
     * stories, and access the chat's story archive
     *
     * @var boolean
     */
    protected $can_edit_stories;

    /**
     * True, if the administrator can delete stories posted by other users
     *
     * @var boolean
     */
    protected $can_delete_stories;

    /**
     * Optional. True, if the administrator can post messages in the channel, approve suggested posts, or access channel
     * statistics; for channels only
     *
     * @var boolean
     */
    protected $can_post_messages;

    /**
     * Optional. True, if the administrator can edit messages of other users and can pin messages; for channels only
     *
     * @var boolean
     */
    protected $can_edit_messages;

    /**
     * Optional. True, if the user is allowed to pin messages; for groups and supergroups only
     *
     * @var boolean
     */
    protected $can_pin_messages;

    /**
     * Optional. True, if the user is allowed to create, rename, close, and reopen forum topics; for supergroups only
     *
     * @var boolean
     */
    protected $can_manage_topics;

    /**
     * Optional. True, if the administrator can manage direct messages of the channel and decline suggested posts; for
     * channels only
     *
     * @var boolean
     */
    protected $can_manage_direct_messages;

    /**
     * Optional. True, if the administrator can edit the tags of regular members; for groups and supergroups only
     *
     * @var boolean
     */
    protected $can_manage_tags;

    /**
     * True, if the administrator can manage chat welcome messages or directly send them in the case of bots
     *
     * @var boolean
     */
    protected $can_send_welcome_messages;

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
    public function isCanBeEdited()
    {
        return $this->can_be_edited;
    }

    /**
     * @param boolean $can_be_edited
     *
     * @return $this
     */
    public function setCanBeEdited($can_be_edited)
    {
        $this->can_be_edited = $can_be_edited;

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
     * @return boolean
     */
    public function isCanManageChat()
    {
        return $this->can_manage_chat;
    }

    /**
     * @param boolean $can_manage_chat
     *
     * @return $this
     */
    public function setCanManageChat($can_manage_chat)
    {
        $this->can_manage_chat = $can_manage_chat;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteMessages()
    {
        return $this->can_delete_messages;
    }

    /**
     * @param boolean $can_delete_messages
     *
     * @return $this
     */
    public function setCanDeleteMessages($can_delete_messages)
    {
        $this->can_delete_messages = $can_delete_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageVideoChats()
    {
        return $this->can_manage_video_chats;
    }

    /**
     * @param boolean $can_manage_video_chats
     *
     * @return $this
     */
    public function setCanManageVideoChats($can_manage_video_chats)
    {
        $this->can_manage_video_chats = $can_manage_video_chats;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanRestrictMembers()
    {
        return $this->can_restrict_members;
    }

    /**
     * @param boolean $can_restrict_members
     *
     * @return $this
     */
    public function setCanRestrictMembers($can_restrict_members)
    {
        $this->can_restrict_members = $can_restrict_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPromoteMembers()
    {
        return $this->can_promote_members;
    }

    /**
     * @param boolean $can_promote_members
     *
     * @return $this
     */
    public function setCanPromoteMembers($can_promote_members)
    {
        $this->can_promote_members = $can_promote_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanChangeInfo()
    {
        return $this->can_change_info;
    }

    /**
     * @param boolean $can_change_info
     *
     * @return $this
     */
    public function setCanChangeInfo($can_change_info)
    {
        $this->can_change_info = $can_change_info;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanInviteUsers()
    {
        return $this->can_invite_users;
    }

    /**
     * @param boolean $can_invite_users
     *
     * @return $this
     */
    public function setCanInviteUsers($can_invite_users)
    {
        $this->can_invite_users = $can_invite_users;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPostStories()
    {
        return $this->can_post_stories;
    }

    /**
     * @param boolean $can_post_stories
     *
     * @return $this
     */
    public function setCanPostStories($can_post_stories)
    {
        $this->can_post_stories = $can_post_stories;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditStories()
    {
        return $this->can_edit_stories;
    }

    /**
     * @param boolean $can_edit_stories
     *
     * @return $this
     */
    public function setCanEditStories($can_edit_stories)
    {
        $this->can_edit_stories = $can_edit_stories;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteStories()
    {
        return $this->can_delete_stories;
    }

    /**
     * @param boolean $can_delete_stories
     *
     * @return $this
     */
    public function setCanDeleteStories($can_delete_stories)
    {
        $this->can_delete_stories = $can_delete_stories;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPostMessages()
    {
        return $this->can_post_messages;
    }

    /**
     * @param boolean $can_post_messages
     *
     * @return $this
     */
    public function setCanPostMessages($can_post_messages)
    {
        $this->can_post_messages = $can_post_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditMessages()
    {
        return $this->can_edit_messages;
    }

    /**
     * @param boolean $can_edit_messages
     *
     * @return $this
     */
    public function setCanEditMessages($can_edit_messages)
    {
        $this->can_edit_messages = $can_edit_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPinMessages()
    {
        return $this->can_pin_messages;
    }

    /**
     * @param boolean $can_pin_messages
     *
     * @return $this
     */
    public function setCanPinMessages($can_pin_messages)
    {
        $this->can_pin_messages = $can_pin_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageTopics()
    {
        return $this->can_manage_topics;
    }

    /**
     * @param boolean $can_manage_topics
     *
     * @return $this
     */
    public function setCanManageTopics($can_manage_topics)
    {
        $this->can_manage_topics = $can_manage_topics;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageDirectMessages()
    {
        return $this->can_manage_direct_messages;
    }

    /**
     * @param boolean $can_manage_direct_messages
     *
     * @return $this
     */
    public function setCanManageDirectMessages($can_manage_direct_messages)
    {
        $this->can_manage_direct_messages = $can_manage_direct_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageTags()
    {
        return $this->can_manage_tags;
    }

    /**
     * @param boolean $can_manage_tags
     *
     * @return $this
     */
    public function setCanManageTags($can_manage_tags)
    {
        $this->can_manage_tags = $can_manage_tags;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendWelcomeMessages()
    {
        return $this->can_send_welcome_messages;
    }

    /**
     * @param boolean $can_send_welcome_messages
     *
     * @return $this
     */
    public function setCanSendWelcomeMessages($can_send_welcome_messages)
    {
        $this->can_send_welcome_messages = $can_send_welcome_messages;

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
     * Alias of isCanBeEdited()
     *
     * @return boolean
     */
    public function canBeEdited()
    {
        return $this->can_be_edited;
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
     * Alias of isCanManageChat()
     *
     * @return boolean
     */
    public function canManageChat()
    {
        return $this->can_manage_chat;
    }

    /**
     * Alias of isCanDeleteMessages()
     *
     * @return boolean
     */
    public function canDeleteMessages()
    {
        return $this->can_delete_messages;
    }

    /**
     * Alias of isCanManageVideoChats()
     *
     * @return boolean
     */
    public function canManageVideoChats()
    {
        return $this->can_manage_video_chats;
    }

    /**
     * Alias of isCanRestrictMembers()
     *
     * @return boolean
     */
    public function canRestrictMembers()
    {
        return $this->can_restrict_members;
    }

    /**
     * Alias of isCanPromoteMembers()
     *
     * @return boolean
     */
    public function canPromoteMembers()
    {
        return $this->can_promote_members;
    }

    /**
     * Alias of isCanChangeInfo()
     *
     * @return boolean
     */
    public function canChangeInfo()
    {
        return $this->can_change_info;
    }

    /**
     * Alias of isCanInviteUsers()
     *
     * @return boolean
     */
    public function canInviteUsers()
    {
        return $this->can_invite_users;
    }

    /**
     * Alias of isCanPostStories()
     *
     * @return boolean
     */
    public function canPostStories()
    {
        return $this->can_post_stories;
    }

    /**
     * Alias of isCanEditStories()
     *
     * @return boolean
     */
    public function canEditStories()
    {
        return $this->can_edit_stories;
    }

    /**
     * Alias of isCanDeleteStories()
     *
     * @return boolean
     */
    public function canDeleteStories()
    {
        return $this->can_delete_stories;
    }

    /**
     * Alias of isCanPostMessages()
     *
     * @return boolean
     */
    public function canPostMessages()
    {
        return $this->can_post_messages;
    }

    /**
     * Alias of isCanEditMessages()
     *
     * @return boolean
     */
    public function canEditMessages()
    {
        return $this->can_edit_messages;
    }

    /**
     * Alias of isCanPinMessages()
     *
     * @return boolean
     */
    public function canPinMessages()
    {
        return $this->can_pin_messages;
    }

    /**
     * Alias of isCanManageTopics()
     *
     * @return boolean
     */
    public function canManageTopics()
    {
        return $this->can_manage_topics;
    }

    /**
     * Alias of isCanManageDirectMessages()
     *
     * @return boolean
     */
    public function canManageDirectMessages()
    {
        return $this->can_manage_direct_messages;
    }

    /**
     * Alias of isCanManageTags()
     *
     * @return boolean
     */
    public function canManageTags()
    {
        return $this->can_manage_tags;
    }

    /**
     * Alias of isCanSendWelcomeMessages()
     *
     * @return boolean
     */
    public function canSendWelcomeMessages()
    {
        return $this->can_send_welcome_messages;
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
        $this->checkVarAndSet('can_be_edited');
        $this->checkVarAndSet('is_anonymous');
        $this->checkVarAndSet('can_manage_chat');
        $this->checkVarAndSet('can_delete_messages');
        $this->checkVarAndSet('can_manage_video_chats');
        $this->checkVarAndSet('can_restrict_members');
        $this->checkVarAndSet('can_promote_members');
        $this->checkVarAndSet('can_change_info');
        $this->checkVarAndSet('can_invite_users');
        $this->checkVarAndSet('can_post_stories');
        $this->checkVarAndSet('can_edit_stories');
        $this->checkVarAndSet('can_delete_stories');
        $this->checkVarAndSet('can_send_welcome_messages');

        $this->checkVarAndSet('can_post_messages', true);
        $this->checkVarAndSet('can_edit_messages', true);
        $this->checkVarAndSet('can_pin_messages', true);
        $this->checkVarAndSet('can_manage_topics', true);
        $this->checkVarAndSet('can_manage_direct_messages', true);
        $this->checkVarAndSet('can_manage_tags', true);
        $this->checkVarAndSet('custom_title', true);
    }
}
