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
 * This object contains full information about a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatfullinfo
 *
 * @package Telegram\Type
 */
class ChatFullInfo extends Generic
{
    const TYPE_PRIVATE    = 'private';
    const TYPE_GROUP      = 'group';
    const TYPE_SUPERGROUP = 'supergroup';
    const TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this chat. This number may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a
     * signed 64-bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected $id;

    /**
     * Type of the chat, can be either “private”, “group”, “supergroup” or “channel”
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
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#topics-in-groups
     *
     * @var boolean
     */
    protected $is_forum;

    /**
     * Optional. True, if the chat is the direct messages chat of a channel
     *
     * @var boolean
     */
    protected $is_direct_messages;

    /**
     * Identifier of the accent color for the chat name and backgrounds of the chat photo, reply header, and link
     * preview. See accent colors for more details.
     *
     * @see https://core.telegram.org/bots/api#accent-colors
     *
     * @var integer
     */
    protected $accent_color_id;

    /**
     * The maximum number of reactions that can be set on a message in the chat
     *
     * @var integer
     */
    protected $max_reaction_count;

    /**
     * Optional. Chat photo
     *
     * @var ChatPhoto
     */
    protected $photo;

    /**
     * Optional. If non-empty, the list of all active chat usernames; for private chats, supergroups and channels
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#collectible-usernames
     *
     * @var string[]
     */
    protected $active_usernames;

    /**
     * Optional. For private chats, the date of birth of the user
     *
     * @var Birthdate
     */
    protected $birthdate;

    /**
     * Optional. For private chats with business accounts, the intro of the business
     *
     * @var BusinessIntro
     */
    protected $business_intro;

    /**
     * Optional. For private chats with business accounts, the location of the business
     *
     * @var BusinessLocation
     */
    protected $business_location;

    /**
     * Optional. For private chats with business accounts, the opening hours of the business
     *
     * @var BusinessOpeningHours
     */
    protected $business_opening_hours;

    /**
     * Optional. For private chats, the personal channel of the user
     *
     * @var Chat
     */
    protected $personal_chat;

    /**
     * Optional. Information about the corresponding channel chat; for direct messages chats only
     *
     * @var Chat
     */
    protected $parent_chat;

    /**
     * Optional. List of available reactions allowed in the chat. If omitted, then all emoji reactions are allowed.
     *
     * @var ReactionType[]
     */
    protected $available_reactions;

    /**
     * Optional. Custom emoji identifier of the emoji chosen by the chat for the reply header and link preview
     * background
     *
     * @var string
     */
    protected $background_custom_emoji_id;

    /**
     * Optional. Identifier of the accent color for the chat's profile background. See profile accent colors for more
     * details.
     *
     * @see https://core.telegram.org/bots/api#profile-accent-colors
     *
     * @var integer
     */
    protected $profile_accent_color_id;

    /**
     * Optional. Custom emoji identifier of the emoji chosen by the chat for its profile background
     *
     * @var string
     */
    protected $profile_background_custom_emoji_id;

    /**
     * Optional. Custom emoji identifier of the emoji status of the chat or the other party in a private chat
     *
     * @var string
     */
    protected $emoji_status_custom_emoji_id;

    /**
     * Optional. Expiration date of the emoji status of the chat or the other party in a private chat, in Unix time, if
     * any
     *
     * @var integer
     */
    protected $emoji_status_expiration_date;

    /**
     * Optional. Bio of the other party in a private chat
     *
     * @var string
     */
    protected $bio;

    /**
     * Optional. True, if privacy settings of the other party in the private chat allows to use tg://user?id=<user_id>
     * links only in chats with the user
     *
     * @var boolean
     */
    protected $has_private_forwards;

    /**
     * Optional. True, if the privacy settings of the other party restrict sending voice and video note messages in the
     * private chat
     *
     * @var boolean
     */
    protected $has_restricted_voice_and_video_messages;

    /**
     * Optional. True, if users need to join the supergroup before they can send messages
     *
     * @var boolean
     */
    protected $join_to_send_messages;

    /**
     * Optional. True, if all users directly joining the supergroup without using an invite link need to be approved by
     * supergroup administrators
     *
     * @var boolean
     */
    protected $join_by_request;

    /**
     * Optional. Description, for groups, supergroups and channel chats
     *
     * @var string
     */
    protected $description;

    /**
     * Optional. Primary invite link, for groups, supergroups and channel chats
     *
     * @var string
     */
    protected $invite_link;

    /**
     * Optional. The most recent pinned message (by sending date)
     *
     * @var Message
     */
    protected $pinned_message;

    /**
     * Optional. Default chat member permissions, for groups and supergroups
     *
     * @var ChatPermissions
     */
    protected $permissions;

    /**
     * Information about types of gifts that are accepted by the chat or by the corresponding user for private chats
     *
     * @var AcceptedGiftTypes
     */
    protected $accepted_gift_types;

    /**
     * Optional. True, if paid media messages can be sent or forwarded to the channel chat. The field is available only
     * for channel chats.
     *
     * @var boolean
     */
    protected $can_send_paid_media;

    /**
     * Optional. For supergroups, the minimum allowed delay between consecutive messages sent by each unprivileged user;
     * in seconds
     *
     * @var integer
     */
    protected $slow_mode_delay;

    /**
     * Optional. For supergroups, the minimum number of boosts that a non-administrator user needs to add in order to
     * ignore slow mode and chat permissions
     *
     * @var integer
     */
    protected $unrestrict_boost_count;

    /**
     * Optional. The time after which all messages sent to the chat will be automatically deleted; in seconds
     *
     * @var integer
     */
    protected $message_auto_delete_time;

    /**
     * Optional. True, if aggressive anti-spam checks are enabled in the supergroup. The field is only available to chat
     * administrators.
     *
     * @var boolean
     */
    protected $has_aggressive_anti_spam_enabled;

    /**
     * Optional. True, if non-administrators can only get the list of bots and administrators in the chat
     *
     * @var boolean
     */
    protected $has_hidden_members;

    /**
     * Optional. True, if messages from the chat can't be forwarded to other chats
     *
     * @var boolean
     */
    protected $has_protected_content;

    /**
     * Optional. True, if new chat members will have access to old messages; available only to chat administrators
     *
     * @var boolean
     */
    protected $has_visible_history;

    /**
     * Optional. For supergroups, name of the group sticker set
     *
     * @var string
     */
    protected $sticker_set_name;

    /**
     * Optional. True, if the bot can change the group sticker set
     *
     * @var boolean
     */
    protected $can_set_sticker_set;

    /**
     * Optional. For supergroups, the name of the group's custom emoji sticker set. Custom emoji from this set can be
     * used by all users and bots in the group.
     *
     * @var string
     */
    protected $custom_emoji_sticker_set_name;

    /**
     * Optional. Unique identifier for the linked chat, i.e. the discussion group identifier for a channel and vice
     * versa; for supergroups and channel chats. This identifier may be greater than 32 bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it is smaller than 52 bits, so a signed 64
     * bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected $linked_chat_id;

    /**
     * Optional. For supergroups, the location to which the supergroup is connected
     *
     * @var ChatLocation
     */
    protected $location;

    /**
     * Optional. For private chats, the rating of the user if any
     *
     * @var UserRating
     */
    protected $rating;

    /**
     * Optional. For private chats, the first audio added to the profile of the user
     *
     * @var Audio
     */
    protected $first_profile_audio;

    /**
     * Optional. The color scheme based on a unique gift that must be used for the chat's name, message replies and link
     * previews
     *
     * @var UniqueGiftColors
     */
    protected $unique_gift_colors;

    /**
     * Optional. The number of Telegram Stars a general user has to pay to send a message to the chat
     *
     * @var integer
     */
    protected $paid_message_star_count;

    /**
     * Optional. The bot that processes join request queries in the chat. The field is only available to chat
     * administrators.
     *
     * @var User
     */
    protected $guard_bot;

    /**
     * Optional. The Community to which the chat belongs
     *
     * @var Community
     */
    protected $community;

    /**
     * Optional. For private chats, the TON wallet card of the user, which is shown on their profile page
     *
     * @var TonWalletCard
     */
    protected $ton_wallet_card;

    /**
     * Optional. For private chats, supergroups and channels, the theme of the screen for sharing a link to the user or
     * the chat; omitted if the default theme is used
     *
     * @var ChatShareTheme
     */
    protected $share_theme;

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
     * @return boolean
     */
    public function isIsDirectMessages()
    {
        return $this->is_direct_messages;
    }

    /**
     * @param boolean $is_direct_messages
     *
     * @return $this
     */
    public function setIsDirectMessages($is_direct_messages)
    {
        $this->is_direct_messages = $is_direct_messages;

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
     * @return integer
     */
    public function getMaxReactionCount()
    {
        return $this->max_reaction_count;
    }

    /**
     * @param integer $max_reaction_count
     *
     * @return $this
     */
    public function setMaxReactionCount($max_reaction_count)
    {
        $this->max_reaction_count = $max_reaction_count;

        return $this;
    }

    /**
     * @return ChatPhoto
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
     * @return Chat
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
     * @return Chat
     */
    public function getParentChat()
    {
        return $this->parent_chat;
    }

    /**
     * @param Chat $parent_chat
     *
     * @return $this
     */
    public function setParentChat($parent_chat)
    {
        $this->parent_chat = $parent_chat;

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
     * @return ChatPermissions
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
     * @return AcceptedGiftTypes
     */
    public function getAcceptedGiftTypes()
    {
        return $this->accepted_gift_types;
    }

    /**
     * @param AcceptedGiftTypes $accepted_gift_types
     *
     * @return $this
     */
    public function setAcceptedGiftTypes($accepted_gift_types)
    {
        $this->accepted_gift_types = $accepted_gift_types;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPaidMedia()
    {
        return $this->can_send_paid_media;
    }

    /**
     * @param boolean $can_send_paid_media
     *
     * @return $this
     */
    public function setCanSendPaidMedia($can_send_paid_media)
    {
        $this->can_send_paid_media = $can_send_paid_media;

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
     * @return ChatLocation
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
     * @return UserRating
     */
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * @param UserRating $rating
     *
     * @return $this
     */
    public function setRating($rating)
    {
        $this->rating = $rating;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getFirstProfileAudio()
    {
        return $this->first_profile_audio;
    }

    /**
     * @param Audio $first_profile_audio
     *
     * @return $this
     */
    public function setFirstProfileAudio($first_profile_audio)
    {
        $this->first_profile_audio = $first_profile_audio;

        return $this;
    }

    /**
     * @return UniqueGiftColors
     */
    public function getUniqueGiftColors()
    {
        return $this->unique_gift_colors;
    }

    /**
     * @param UniqueGiftColors $unique_gift_colors
     *
     * @return $this
     */
    public function setUniqueGiftColors($unique_gift_colors)
    {
        $this->unique_gift_colors = $unique_gift_colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPaidMessageStarCount()
    {
        return $this->paid_message_star_count;
    }

    /**
     * @param integer $paid_message_star_count
     *
     * @return $this
     */
    public function setPaidMessageStarCount($paid_message_star_count)
    {
        $this->paid_message_star_count = $paid_message_star_count;

        return $this;
    }

    /**
     * @return User
     */
    public function getGuardBot()
    {
        return $this->guard_bot;
    }

    /**
     * @param User $guard_bot
     *
     * @return $this
     */
    public function setGuardBot($guard_bot)
    {
        $this->guard_bot = $guard_bot;

        return $this;
    }

    /**
     * @return Community
     */
    public function getCommunity()
    {
        return $this->community;
    }

    /**
     * @param Community $community
     *
     * @return $this
     */
    public function setCommunity($community)
    {
        $this->community = $community;

        return $this;
    }

    /**
     * @return TonWalletCard
     */
    public function getTonWalletCard()
    {
        return $this->ton_wallet_card;
    }

    /**
     * @param TonWalletCard $ton_wallet_card
     *
     * @return $this
     */
    public function setTonWalletCard($ton_wallet_card)
    {
        $this->ton_wallet_card = $ton_wallet_card;

        return $this;
    }

    /**
     * @return ChatShareTheme
     */
    public function getShareTheme()
    {
        return $this->share_theme;
    }

    /**
     * @param ChatShareTheme $share_theme
     *
     * @return $this
     */
    public function setShareTheme($share_theme)
    {
        $this->share_theme = $share_theme;

        return $this;
    }

    /**
     * Alias of isIsForum()
     *
     * @return boolean
     */
    public function isForum()
    {
        return $this->is_forum;
    }

    /**
     * Alias of isIsDirectMessages()
     *
     * @return boolean
     */
    public function isDirectMessages()
    {
        return $this->is_direct_messages;
    }

    /**
     * Alias of isHasPrivateForwards()
     *
     * @return boolean
     */
    public function hasPrivateForwards()
    {
        return $this->has_private_forwards;
    }

    /**
     * Alias of isHasRestrictedVoiceAndVideoMessages()
     *
     * @return boolean
     */
    public function hasRestrictedVoiceAndVideoMessages()
    {
        return $this->has_restricted_voice_and_video_messages;
    }

    /**
     * Alias of isCanSendPaidMedia()
     *
     * @return boolean
     */
    public function canSendPaidMedia()
    {
        return $this->can_send_paid_media;
    }

    /**
     * Alias of isHasAggressiveAntiSpamEnabled()
     *
     * @return boolean
     */
    public function hasAggressiveAntiSpamEnabled()
    {
        return $this->has_aggressive_anti_spam_enabled;
    }

    /**
     * Alias of isHasHiddenMembers()
     *
     * @return boolean
     */
    public function hasHiddenMembers()
    {
        return $this->has_hidden_members;
    }

    /**
     * Alias of isHasProtectedContent()
     *
     * @return boolean
     */
    public function hasProtectedContent()
    {
        return $this->has_protected_content;
    }

    /**
     * Alias of isHasVisibleHistory()
     *
     * @return boolean
     */
    public function hasVisibleHistory()
    {
        return $this->has_visible_history;
    }

    /**
     * Alias of isCanSetStickerSet()
     *
     * @return boolean
     */
    public function canSetStickerSet()
    {
        return $this->can_set_sticker_set;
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
        $this->checkVarAndSet('accent_color_id');
        $this->checkVarAndSet('max_reaction_count');
        $this->checkVarAndSet('accepted_gift_types', false, AcceptedGiftTypes::class);

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('first_name', true);
        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('is_forum', true);
        $this->checkVarAndSet('is_direct_messages', true);
        $this->checkVarAndSet('photo', true, ChatPhoto::class);
        $this->checkVarAndSet('active_usernames', true);
        $this->checkVarAndSet('birthdate', true, Birthdate::class);
        $this->checkVarAndSet('business_intro', true, BusinessIntro::class);
        $this->checkVarAndSet('business_location', true, BusinessLocation::class);
        $this->checkVarAndSet('business_opening_hours', true, BusinessOpeningHours::class);
        $this->checkVarAndSet('personal_chat', true, Chat::class);
        $this->checkVarAndSet('parent_chat', true, Chat::class);
        $this->checkVarArrayAndSet('available_reactions', true, ReactionType::class);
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
        $this->checkVarAndSet('invite_link', true);
        $this->checkVarAndSet('pinned_message', true, Message::class);
        $this->checkVarAndSet('permissions', true, ChatPermissions::class);
        $this->checkVarAndSet('can_send_paid_media', true);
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
        $this->checkVarAndSet('rating', true, UserRating::class);
        $this->checkVarAndSet('first_profile_audio', true, Audio::class);
        $this->checkVarAndSet('unique_gift_colors', true, UniqueGiftColors::class);
        $this->checkVarAndSet('paid_message_star_count', true);
        $this->checkVarAndSet('guard_bot', true, User::class);
        $this->checkVarAndSet('community', true, Community::class);
        $this->checkVarAndSet('ton_wallet_card', true, TonWalletCard::class);
        $this->checkVarAndSet('share_theme', true, ChatShareTheme::class);
    }
}
