<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2021 Vitaly Khatlamadzhiyan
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
 * This object contains information about one member of a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatmember
 *
 * @package Telegram\Type
 */
class ChatMember extends Generic
{
    const STATUS_CREATOR       = 'creator';
    const STATUS_ADMINISTRATOR = 'administrator';
    const STATUS_MEMBER        = 'member';
    const STATUS_RESTRICTED    = 'restricted';
    const STATUS_LEFT          = 'left';
    const STATUS_KICKED        = 'kicked';

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * The member's status in the chat. Can be “creator”, “administrator”, “member”, “restricted”, “left” or “kicked”
     *
     * @var string
     */
    protected $status;

    /**
     * Optional. Owner and administrators only. Custom title for this user
     *
     * @var string
     */
    protected $custom_title;

    /**
     * Optional. Owner and administrators only. True, if the user's presence in the chat is hidden
     *
     * @var boolean
     */
    protected $is_anonymous;

    /**
     * Optional. Administrators only. True, if the bot is allowed to edit administrator privileges of that user
     *
     * @var boolean
     */
    protected $can_be_edited;

    /**
     * Optional. Administrators only. True, if the administrator can access the chat event log, chat statistics,
     * message statistics in channels, see channel members, see anonymous administrators in supergoups and ignore slow
     * mode. Implied by any other administrator privilege
     *
     * @var boolean
     */
    protected $can_manage_chat;

    /**
     * Optional. Administrators only. True, if the administrator can post in the channel; channels only
     *
     * @var boolean
     */
    protected $can_post_messages;

    /**
     * Optional. Administrators only. True, if the administrator can edit messages of other users and can pin messages;
     * channels only
     *
     * @var boolean
     */
    protected $can_edit_messages;

    /**
     * Optional. Administrators only. True, if the administrator can delete messages of other users
     *
     * @var boolean
     */
    protected $can_delete_messages;

    /**
     * Optional. Administrators only. True, if the administrator can manage voice chats
     *
     * @var boolean
     */
    protected $can_manage_voice_chats;

    /**
     * Optional. Administrators only. True, if the administrator can restrict, ban or unban chat members
     *
     * @var boolean
     */
    protected $can_restrict_members;

    /**
     * Optional. Administrators only. True, if the administrator can add new administrators with a subset of his own
     * privileges or demote administrators that he has promoted, directly or indirectly (promoted by administrators
     * that were appointed by the user)
     *
     * @var boolean
     */
    protected $can_promote_members;

    /**
     * Optional. Administrators and restricted only. True, if the user is allowed to change the chat title, photo and
     * other settings
     *
     * @var boolean
     */
    protected $can_change_info;

    /**
     * Optional. Administrators and restricted only. True, if the user is allowed to invite new users to the chat
     *
     * @var boolean
     */
    protected $can_invite_users;

    /**
     * Optional. Administrators and restricted only. True, if the user is allowed to pin messages; groups and
     * supergroups only
     *
     * @var boolean
     */
    protected $can_pin_messages;

    /**
     * Optional. Restricted only. True, if the user is a member of the chat at the moment of the request
     *
     * @var boolean
     */
    protected $is_member;

    /**
     * Optional. Restricted only. True, if the user is allowed to send text messages, contacts, locations and venues
     *
     * @var boolean
     */
    protected $can_send_messages;

    /**
     * Optional. Restricted only. True, if the user is allowed to send audios, documents, photos, videos, video notes
     * and voice notes
     *
     * @var boolean
     */
    protected $can_send_media_messages;

    /**
     * Optional. Restricted only. True, if the user is allowed to send polls
     *
     * @var boolean
     */
    protected $can_send_polls;

    /**
     * Optional. Restricted only. True, if the user is allowed to send animations, games, stickers and use inline bots
     *
     * @var boolean
     */
    protected $can_send_other_messages;

    /**
     * Optional. Restricted only. True, if the user is allowed to add web page previews to their messages
     *
     * @var boolean
     */
    protected $can_add_web_page_previews;

    /**
     * Optional. Restricted and kicked only. Date when restrictions will be lifted for this user; unix time
     *
     * @var integer
     */
    protected $until_date;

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
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param string $status
     *
     * @return $this
     */
    public function setStatus($status)
    {
        $this->status = $status;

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
    public function isCanManageVoiceChats()
    {
        return $this->can_manage_voice_chats;
    }

    /**
     * @param boolean $can_manage_voice_chats
     *
     * @return $this
     */
    public function setCanManageVoiceChats($can_manage_voice_chats)
    {
        $this->can_manage_voice_chats = $can_manage_voice_chats;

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
    public function isIsMember()
    {
        return $this->is_member;
    }

    /**
     * @param boolean $is_member
     *
     * @return $this
     */
    public function setIsMember($is_member)
    {
        $this->is_member = $is_member;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendMessages()
    {
        return $this->can_send_messages;
    }

    /**
     * @param boolean $can_send_messages
     *
     * @return $this
     */
    public function setCanSendMessages($can_send_messages)
    {
        $this->can_send_messages = $can_send_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendMediaMessages()
    {
        return $this->can_send_media_messages;
    }

    /**
     * @param boolean $can_send_media_messages
     *
     * @return $this
     */
    public function setCanSendMediaMessages($can_send_media_messages)
    {
        $this->can_send_media_messages = $can_send_media_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPolls()
    {
        return $this->can_send_polls;
    }

    /**
     * @param boolean $can_send_polls
     *
     * @return $this
     */
    public function setCanSendPolls($can_send_polls)
    {
        $this->can_send_polls = $can_send_polls;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendOtherMessages()
    {
        return $this->can_send_other_messages;
    }

    /**
     * @param boolean $can_send_other_messages
     *
     * @return $this
     */
    public function setCanSendOtherMessages($can_send_other_messages)
    {
        $this->can_send_other_messages = $can_send_other_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanAddWebPagePreviews()
    {
        return $this->can_add_web_page_previews;
    }

    /**
     * @param boolean $can_add_web_page_previews
     *
     * @return $this
     */
    public function setCanAddWebPagePreviews($can_add_web_page_previews)
    {
        $this->can_add_web_page_previews = $can_add_web_page_previews;

        return $this;
    }

    /**
     * @return int
     */
    public function getUntilDate()
    {
        return $this->until_date;
    }

    /**
     * @param int $until_date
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
    public function _check()
    {
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('status');

        $this->checkVarAndSet('custom_title', true);
        $this->checkVarAndSet('is_anonymous', true);
        $this->checkVarAndSet('can_be_edited', true);
        $this->checkVarAndSet('can_manage_chat', true);
        $this->checkVarAndSet('can_post_messages', true);
        $this->checkVarAndSet('can_edit_messages', true);
        $this->checkVarAndSet('can_delete_messages', true);
        $this->checkVarAndSet('can_manage_voice_chats', true);
        $this->checkVarAndSet('can_restrict_members', true);
        $this->checkVarAndSet('can_promote_members', true);
        $this->checkVarAndSet('can_change_info', true);
        $this->checkVarAndSet('can_invite_users', true);
        $this->checkVarAndSet('can_pin_messages', true);
        $this->checkVarAndSet('is_member', true);
        $this->checkVarAndSet('can_send_messages', true);
        $this->checkVarAndSet('can_send_media_messages', true);
        $this->checkVarAndSet('can_send_polls', true);
        $this->checkVarAndSet('can_send_other_messages', true);
        $this->checkVarAndSet('can_add_web_page_previews', true);
        $this->checkVarAndSet('until_date', true);
    }
}
