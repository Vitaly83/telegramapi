<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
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
 * This object represents a chat.
 *
 * @see     https://core.telegram.org/bots/api#chat
 *
 * @package Telegram\Type
 */
class Chat extends Generic
{
    const TYPE_PRIVATE    = 'private';
    const TYPE_GROUP      = 'group';
    const TYPE_SUPERGROUP = 'supergroup';
    const TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this chat. This number may be greater than 32 bits and some programming languages may have
     * difficulty/silent defects in interpreting it. But it is smaller than 52 bits, so a signed 64 bit integer or
     * double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected $id;

    /**
     * Type of chat, can be either “private”, “group”, “supergroup” or “channel”
     *
     * @var string
     */
    protected $type;

    /**
     * Optional. Title, for supergroups, channels and group chats
     *
     * @var string
     */
    protected $title;

    /**
     * Optional. Username, for private chats, supergroups and channels if available
     *
     * @var string
     */
    protected $username;

    /**
     * Optional. First name of the other party in a private chat
     *
     * @var string
     */
    protected $first_name;

    /**
     * Optional. Last name of the other party in a private chat
     *
     * @var string
     */
    protected $last_name;

    /**
     * Optional. True, if the supergroup chat is a forum (has topics enabled)
     *
     * @var boolean
     */
    protected $is_forum;

    /**
     * Optional. Chat photo. Returned only in getChat.
     *
     * @var ChatPhoto
     */
    protected $photo;

    /**
     * Optional. If non-empty, the list of all active chat usernames; for private chats, supergroups and channels.
     * Returned only in getChat.
     *
     * @var array
     */
    protected $active_usernames;

    /**
     * Optional. For private chats, the date of birth of the user. Returned only in getChat.
     *
     * @var Birthdate
     */
    protected $birthdate;

    /**
     * Optional. For private chats with business accounts, the intro of the business. Returned only in getChat.
     *
     * @var BusinessIntro
     */
    protected $business_intro;

    /**
     * Optional. For private chats with business accounts, the location of the business. Returned only in getChat.
     *
     * @var BusinessLocation
     */
    protected $business_location;

    /**
     * Optional. For private chats with business accounts, the opening hours of the business. Returned only in getChat.
     *
     * @var BusinessOpeningHours
     */
    protected $business_opening_hours;

    /**
     * Optional. For private chats, the personal channel of the user. Returned only in getChat.
     *
     * @var Chat
     */
    protected $personal_chat;

    /**
     * Optional. List of available reactions allowed in the chat. If omitted, then all emoji reactions are allowed.
     * Returned only in getChat.
     *
     * @var ReactionType[]
     */
    protected $available_reactions;

    /**
     * Optional. Identifier of the accent color for the chat name and backgrounds of the chat photo, reply header, and
     * link preview. See accent colors for more details. Returned only in getChat. Always returned in getChat.
     *
     * @var integer
     */
    protected $accent_color_id;

    /**
     * Optional. Custom emoji identifier of emoji chosen by the chat for the reply header and link preview background.
     * Returned only in getChat.
     *
     * @var string
     */
    protected $background_custom_emoji_id;

    /**
     * Optional. Identifier of the accent color for the chat's profile background. See profile accent colors for more
     * details. Returned only in getChat.
     *
     * @var integer
     */
    protected $profile_accent_color_id;

    /**
     * Optional. Custom emoji identifier of the emoji chosen by the chat for its profile background. Returned only in
     * getChat.
     *
     * @var string
     */
    protected $profile_background_custom_emoji_id;

    /**
     * Optional. Custom emoji identifier of emoji status of the other party in a private chat. Returned only in getChat.
     *
     * @var string
     */
    protected $emoji_status_custom_emoji_id;

    /**
     * Optional. Expiration date of the emoji status of the other party in a private chat in Unix time, if any.
     * Returned only in getChat.
     *
     * @var integer
     */
    protected $emoji_status_expiration_date;

    /**
     * Optional. Bio of the other party in a private chat. Returned only in getChat.
     *
     * @var string
     */
    protected $bio;

    /**
     * Optional. True, if privacy settings of the other party in the private chat allows to use tg://user?id=<user_id>
     * links only in chats with the user. Returned only in getChat.
     *
     * @var boolean
     */
    protected $has_private_forwards;

    /**
     * Optional. True, if the privacy settings of the other party restrict sending voice and video note messages in the
     * private chat. Returned only in getChat.
     *
     * @see https://core.telegram.org/bots/api#getchat
     *
     * @var boolean
     */
    protected $has_restricted_voice_and_video_messages;

    /**
     * Optional. True, if users need to join the supergroup before they can send messages. Returned only in getChat.
     *
     * @var boolean
     */
    protected $join_to_send_messages;

    /**
     * Optional. True, if all users directly joining the supergroup need to be approved by supergroup administrators.
     * Returned only in getChat.
     *
     * @var boolean
     */
    protected $join_by_request;

    /**
     * Optional. Description, for groups, supergroups and channel chats. Returned only in getChat.
     *
     * @var string
     */
    protected $description;

    /**
     * Optional. Chat invite link, for groups, supergroups and channel chats. Each administrator in a chat generates
     * their own invite links, so the bot must first generate the link using exportChatInviteLink. Returned only in
     * getChat.
     *
     * @var string
     */
    protected $invite_link;

    /**
     * Optional. Pinned message, for groups, supergroups and channels. Returned only in getChat.
     *
     * @var Message
     */
    protected $pinned_message;

    /**
     * Optional. Default chat member permissions, for groups and supergroups. Returned only in getChat.
     *
     * @var ChatPermissions
     */
    protected $permissions;

    /**
     * Optional. For supergroups, the minimum allowed delay between consecutive messages sent by each unpriviledged
     * user. Returned only in getChat.
     *
     * @var integer
     */
    protected $slow_mode_delay;

    /**
     * Optional. For supergroups, the minimum number of boosts that a non-administrator user needs to add in order to
     * ignore slow mode and chat permissions. Returned only in getChat.
     *
     * @var integer
     */
    protected $unrestrict_boost_count;

    /**
     * Optional. The time after which all messages sent to the chat will be automatically deleted; in seconds. Returned
     * only in getChat.
     *
     * @var integer
     */
    protected $message_auto_delete_time;

    /**
     * Optional. True, if aggressive anti-spam checks are enabled in the supergroup. The field is only available to
     * chat administrators. Returned only in getChat.
     *
     * @var boolean
     */
    protected $has_aggressive_anti_spam_enabled = true;

    /**
     * Optional. True, if non-administrators can only get the list of bots and administrators in the chat. Returned
     * only in getChat.
     *
     * @var boolean
     */
    protected $has_hidden_members = true;

    /**
     * Optional. True, if messages from the chat can't be forwarded to other chats. Returned only in getChat.
     *
     * @var boolean
     */
    protected $has_protected_content = true;

    /**
     * Optional. True, if new chat members will have access to old messages; available only to chat administrators.
     * Returned only in getChat.
     *
     * @var boolean
     */
    protected $has_visible_history = true;

    /**
     * Optional. For supergroups, name of group sticker set. Returned only in getChat.
     *
     * @var string
     */
    protected $sticker_set_name;

    /**
     * Optional. True, if the bot can change the group sticker set. Returned only in getChat.
     *
     * @var boolean
     */
    protected $can_set_sticker_set;

    /**
     * Optional. For supergroups, the name of the group's custom emoji sticker set. Custom emoji from this set can be
     * used by all users and bots in the group. Returned only in getChat.
     *
     * @var string
     */
    protected $custom_emoji_sticker_set_name;

    /**
     * Optional. Unique identifier for the linked chat, i.e. the discussion group identifier for a channel and vice
     * versa; for supergroups and channel chats. This identifier may be greater than 32 bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it is smaller than 52 bits, so a signed 64
     * bit integer or double-precision float type are safe for storing this identifier. Returned only in getChat.
     *
     * @var integer
     */
    protected $linked_chat_id;

    /**
     * Optional. For supergroups, the location to which the supergroup is connected. Returned only in getChat.
     *
     * @var ChatLocation
     */
    protected $location;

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
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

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
     * @return boolean
     */
    public function isIsForum()
    {
        return $this->is_forum;
    }

    /**
     * @param boolean $is_forum
     *
     * @return $this
     */
    public function setIsForum($is_forum)
    {
        $this->is_forum = $is_forum;

        return $this;
    }

    /**
     * @return $thisPhoto
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param ChatPhoto $photo
     *
     * @return $this
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return array
     */
    public function getActiveUsernames()
    {
        return $this->active_usernames;
    }

    /**
     * @param array $active_usernames
     *
     * @return $this
     */
    public function setActiveUsernames($active_usernames)
    {
        $this->active_usernames = $active_usernames;

        return $this;
    }

    /**
     * @return Birthdate
     */
    public function getBirthdate()
    {
        return $this->birthdate;
    }

    /**
     * @param Birthdate $birthdate
     *
     * @return $this
     */
    public function setBirthdate($birthdate)
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    /**
     * @return BusinessIntro
     */
    public function getBusinessIntro()
    {
        return $this->business_intro;
    }

    /**
     * @param BusinessIntro $business_intro
     *
     * @return $this
     */
    public function setBusinessIntro($business_intro)
    {
        $this->business_intro = $business_intro;

        return $this;
    }

    /**
     * @return BusinessLocation
     */
    public function getBusinessLocation()
    {
        return $this->business_location;
    }

    /**
     * @param BusinessLocation $business_location
     *
     * @return $this
     */
    public function setBusinessLocation($business_location)
    {
        $this->business_location = $business_location;

        return $this;
    }

    /**
     * @return BusinessOpeningHours
     */
    public function getBusinessOpeningHours()
    {
        return $this->business_opening_hours;
    }

    /**
     * @param BusinessOpeningHours $business_opening_hours
     *
     * @return $this
     */
    public function setBusinessOpeningHours($business_opening_hours)
    {
        $this->business_opening_hours = $business_opening_hours;

        return $this;
    }

    /**
     * @return $this
     */
    public function getPersonalChat()
    {
        return $this->personal_chat;
    }

    /**
     * @param Chat $personal_chat
     *
     * @return $this
     */
    public function setPersonalChat($personal_chat)
    {
        $this->personal_chat = $personal_chat;

        return $this;
    }

    /**
     * @return ReactionType[]
     */
    public function getAvailableReactions()
    {
        return $this->available_reactions;
    }

    /**
     * @param ReactionType[] $available_reactions
     *
     * @return $this
     */
    public function setAvailableReactions($available_reactions)
    {
        $this->available_reactions = $available_reactions;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAccentColorId()
    {
        return $this->accent_color_id;
    }

    /**
     * @param integer $accent_color_id
     *
     * @return $this
     */
    public function setAccentColorId($accent_color_id)
    {
        $this->accent_color_id = $accent_color_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBackgroundCustomEmojiId()
    {
        return $this->background_custom_emoji_id;
    }

    /**
     * @param string $background_custom_emoji_id
     *
     * @return $this
     */
    public function setBackgroundCustomEmojiId($background_custom_emoji_id)
    {
        $this->background_custom_emoji_id = $background_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getProfileAccentColorId()
    {
        return $this->profile_accent_color_id;
    }

    /**
     * @param integer $profile_accent_color_id
     *
     * @return $this
     */
    public function setProfileAccentColorId($profile_accent_color_id)
    {
        $this->profile_accent_color_id = $profile_accent_color_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getProfileBackgroundCustomEmojiId()
    {
        return $this->profile_background_custom_emoji_id;
    }

    /**
     * @param string $profile_background_custom_emoji_id
     *
     * @return $this
     */
    public function setProfileBackgroundCustomEmojiId($profile_background_custom_emoji_id)
    {
        $this->profile_background_custom_emoji_id = $profile_background_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmojiStatusCustomEmojiId()
    {
        return $this->emoji_status_custom_emoji_id;
    }

    /**
     * @param string $emoji_status_custom_emoji_id
     *
     * @return $this
     */
    public function setEmojiStatusCustomEmojiId($emoji_status_custom_emoji_id)
    {
        $this->emoji_status_custom_emoji_id = $emoji_status_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEmojiStatusExpirationDate()
    {
        return $this->emoji_status_expiration_date;
    }

    /**
     * @param integer $emoji_status_expiration_date
     *
     * @return $this
     */
    public function setEmojiStatusExpirationDate($emoji_status_expiration_date)
    {
        $this->emoji_status_expiration_date = $emoji_status_expiration_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getBio()
    {
        return $this->bio;
    }

    /**
     * @param string $bio
     *
     * @return $this
     */
    public function setBio($bio)
    {
        $this->bio = $bio;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasPrivateForwards()
    {
        return $this->has_private_forwards;
    }

    /**
     * @param boolean $has_private_forwards
     *
     * @return $this
     */
    public function setHasPrivateForwards($has_private_forwards)
    {
        $this->has_private_forwards = $has_private_forwards;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasRestrictedVoiceAndVideoMessages()
    {
        return $this->has_restricted_voice_and_video_messages;
    }

    /**
     * @param boolean $has_restricted_voice_and_video_messages
     *
     * @return $this
     */
    public function setHasRestrictedVoiceAndVideoMessages($has_restricted_voice_and_video_messages)
    {
        $this->has_restricted_voice_and_video_messages = $has_restricted_voice_and_video_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isJoinToSendMessages()
    {
        return $this->join_to_send_messages;
    }

    /**
     * @param boolean $join_to_send_messages
     *
     * @return $this
     */
    public function setJoinToSendMessages($join_to_send_messages)
    {
        $this->join_to_send_messages = $join_to_send_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isJoinByRequest()
    {
        return $this->join_by_request;
    }

    /**
     * @param boolean $join_by_request
     *
     * @return $this
     */
    public function setJoinByRequest($join_by_request)
    {
        $this->join_by_request = $join_by_request;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string
     */
    public function getInviteLink()
    {
        return $this->invite_link;
    }

    /**
     * @param string $invite_link
     *
     * @return $this
     */
    public function setInviteLink($invite_link)
    {
        $this->invite_link = $invite_link;

        return $this;
    }

    /**
     * @return Message
     */
    public function getPinnedMessage()
    {
        return $this->pinned_message;
    }

    /**
     * @param Message $pinned_message
     *
     * @return $this
     */
    public function setPinnedMessage($pinned_message)
    {
        $this->pinned_message = $pinned_message;

        return $this;
    }

    /**
     * @return $thisPermissions
     */
    public function getPermissions()
    {
        return $this->permissions;
    }

    /**
     * @param ChatPermissions $permissions
     *
     * @return $this
     */
    public function setPermissions($permissions)
    {
        $this->permissions = $permissions;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSlowModeDelay()
    {
        return $this->slow_mode_delay;
    }

    /**
     * @param integer $slow_mode_delay
     *
     * @return $this
     */
    public function setSlowModeDelay($slow_mode_delay)
    {
        $this->slow_mode_delay = $slow_mode_delay;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnrestrictBoostCount()
    {
        return $this->unrestrict_boost_count;
    }

    /**
     * @param integer $unrestrict_boost_count
     *
     * @return $this
     */
    public function setUnrestrictBoostCount($unrestrict_boost_count)
    {
        $this->unrestrict_boost_count = $unrestrict_boost_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageAutoDeleteTime()
    {
        return $this->message_auto_delete_time;
    }

    /**
     * @param integer $message_auto_delete_time
     *
     * @return $this
     */
    public function setMessageAutoDeleteTime($message_auto_delete_time)
    {
        $this->message_auto_delete_time = $message_auto_delete_time;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasAggressiveAntiSpamEnabled()
    {
        return $this->has_aggressive_anti_spam_enabled;
    }

    /**
     * @param boolean $has_aggressive_anti_spam_enabled
     *
     * @return $this
     */
    public function setHasAggressiveAntiSpamEnabled($has_aggressive_anti_spam_enabled)
    {
        $this->has_aggressive_anti_spam_enabled = $has_aggressive_anti_spam_enabled;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasHiddenMembers()
    {
        return $this->has_hidden_members;
    }

    /**
     * @param boolean $has_hidden_members
     *
     * @return $this
     */
    public function setHasHiddenMembers($has_hidden_members)
    {
        $this->has_hidden_members = $has_hidden_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasProtectedContent()
    {
        return $this->has_protected_content;
    }

    /**
     * @param boolean $has_protected_content
     *
     * @return $this
     */
    public function setHasProtectedContent($has_protected_content)
    {
        $this->has_protected_content = $has_protected_content;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasVisibleHistory()
    {
        return $this->has_visible_history;
    }

    /**
     * @param boolean $has_visible_history
     *
     * @return $this
     */
    public function setHasVisibleHistory($has_visible_history)
    {
        $this->has_visible_history = $has_visible_history;

        return $this;
    }

    /**
     * @return string
     */
    public function getStickerSetName()
    {
        return $this->sticker_set_name;
    }

    /**
     * @param string $sticker_set_name
     *
     * @return $this
     */
    public function setStickerSetName($sticker_set_name)
    {
        $this->sticker_set_name = $sticker_set_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSetStickerSet()
    {
        return $this->can_set_sticker_set;
    }

    /**
     * @param boolean $can_set_sticker_set
     *
     * @return $this
     */
    public function setCanSetStickerSet($can_set_sticker_set)
    {
        $this->can_set_sticker_set = $can_set_sticker_set;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomEmojiStickerSetName()
    {
        return $this->custom_emoji_sticker_set_name;
    }

    /**
     * @param string $custom_emoji_sticker_set_name
     *
     * @return $this
     */
    public function setCustomEmojiStickerSetName($custom_emoji_sticker_set_name)
    {
        $this->custom_emoji_sticker_set_name = $custom_emoji_sticker_set_name;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLinkedChatId()
    {
        return $this->linked_chat_id;
    }

    /**
     * @param integer $linked_chat_id
     *
     * @return $this
     */
    public function setLinkedChatId($linked_chat_id)
    {
        $this->linked_chat_id = $linked_chat_id;

        return $this;
    }

    /**
     * @return $thisLocation
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * @param ChatLocation $location
     *
     * @return $this
     */
    public function setLocation($location)
    {
        $this->location = $location;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('type');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('first_name', true);
        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('is_forum', true);
        $this->checkVarAndSet('photo', true, ChatPhoto::class);
        $this->checkVarAndSet('birthdate', true, Birthdate::class);
        $this->checkVarAndSet('business_intro', true, BusinessIntro::class);
        $this->checkVarAndSet('business_location', true, BusinessLocation::class);
        $this->checkVarAndSet('business_opening_hours', true, BusinessOpeningHours::class);
        $this->checkVarAndSet('personal_chat', true, Chat::class);
        $this->checkVarArrayAndSet('active_usernames', true);
        $this->checkVarArrayAndSet('available_reactions', true, ReactionType::class);
        $this->checkVarAndSet('available_reactions', true, ReactionType::class);
        $this->checkVarAndSet('accent_color_id', true);
        $this->checkVarAndSet('background_custom_emoji_id', true);
        $this->checkVarAndSet('profile_accent_color_id', true);
        $this->checkVarAndSet('profile_background_custom_emoji_id', true);
        $this->checkVarAndSet('emoji_status_custom_emoji_id', true);
        $this->checkVarAndSet('emoji_status_expiration_date', true);
        $this->checkVarAndSet('bio', true);
        $this->checkVarAndSet('has_private_forwards', true);
        $this->checkVarAndSet('has_restricted_voice_and_video_messages', true);
        $this->checkVarAndSet('join_to_send_messages', true);
        $this->checkVarAndSet('join_by_request', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('invite_link 	String', true);
        $this->checkVarAndSet('pinned_message', true, Message::class);
        $this->checkVarAndSet('permissions', true, ChatPermissions::class);
        $this->checkVarAndSet('slow_mode_delay', true);
        $this->checkVarAndSet('unrestrict_boost_count', true);
        $this->checkVarAndSet('message_auto_delete_time', true);
        $this->checkVarAndSet('has_aggressive_anti_spam_enabled', true);
        $this->checkVarAndSet('has_hidden_members', true);
        $this->checkVarAndSet('has_protected_content', true);
        $this->checkVarAndSet('has_visible_history', true);
        $this->checkVarAndSet('sticker_set_name', true);
        $this->checkVarAndSet('can_set_sticker_set', true);
        $this->checkVarAndSet('custom_emoji_sticker_set_name', true);
        $this->checkVarAndSet('linked_chat_id', true);
        $this->checkVarAndSet('location', true, ChatLocation::class);
    }
}
