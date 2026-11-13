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

use stdClass;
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
    const string TYPE_PRIVATE    = 'private';
    const string TYPE_GROUP      = 'group';
    const string TYPE_SUPERGROUP = 'supergroup';
    const string TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this chat. This number may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a
     * signed 64-bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected ?int $id = null;

    /**
     * Type of the chat, can be either “private”, “group”, “supergroup” or “channel”
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Optional. Title, for supergroups, channels and group chats
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. Username, for private chats, supergroups and channels if available
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. First name of the other party in a private chat
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Last name of the other party in a private chat
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. True, if the supergroup chat is a forum (has topics enabled)
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#topics-in-groups
     *
     * @var boolean
     */
    protected ?bool $is_forum = null;

    /**
     * Optional. True, if the chat is the direct messages chat of a channel
     *
     * @var boolean
     */
    protected ?bool $is_direct_messages = null;

    /**
     * Identifier of the accent color for the chat name and backgrounds of the chat photo, reply header, and link
     * preview. See accent colors for more details.
     *
     * @see https://core.telegram.org/bots/api#accent-colors
     *
     * @var integer
     */
    protected ?int $accent_color_id = null;

    /**
     * The maximum number of reactions that can be set on a message in the chat
     *
     * @var integer
     */
    protected ?int $max_reaction_count = null;

    /**
     * Optional. Chat photo
     *
     * @var ChatPhoto
     */
    protected ?ChatPhoto $photo = null;

    /**
     * Optional. If non-empty, the list of all active chat usernames; for private chats, supergroups and channels
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#collectible-usernames
     *
     * @var string[]
     */
    protected ?array $active_usernames = null;

    /**
     * Optional. For private chats, the date of birth of the user
     *
     * @var Birthdate
     */
    protected ?Birthdate $birthdate = null;

    /**
     * Optional. For private chats with business accounts, the intro of the business
     *
     * @var BusinessIntro
     */
    protected ?BusinessIntro $business_intro = null;

    /**
     * Optional. For private chats with business accounts, the location of the business
     *
     * @var BusinessLocation
     */
    protected ?BusinessLocation $business_location = null;

    /**
     * Optional. For private chats with business accounts, the opening hours of the business
     *
     * @var BusinessOpeningHours
     */
    protected ?BusinessOpeningHours $business_opening_hours = null;

    /**
     * Optional. For private chats, the personal channel of the user
     *
     * @var Chat
     */
    protected ?Chat $personal_chat = null;

    /**
     * Optional. Information about the corresponding channel chat; for direct messages chats only
     *
     * @var Chat
     */
    protected ?Chat $parent_chat = null;

    /**
     * Optional. List of available reactions allowed in the chat. If omitted, then all emoji reactions are allowed.
     *
     * @var ReactionType[]
     */
    protected ?array $available_reactions = null;

    /**
     * Optional. Custom emoji identifier of the emoji chosen by the chat for the reply header and link preview
     * background
     *
     * @var string
     */
    protected ?string $background_custom_emoji_id = null;

    /**
     * Optional. Identifier of the accent color for the chat's profile background. See profile accent colors for more
     * details.
     *
     * @see https://core.telegram.org/bots/api#profile-accent-colors
     *
     * @var integer
     */
    protected ?int $profile_accent_color_id = null;

    /**
     * Optional. Custom emoji identifier of the emoji chosen by the chat for its profile background
     *
     * @var string
     */
    protected ?string $profile_background_custom_emoji_id = null;

    /**
     * Optional. Custom emoji identifier of the emoji status of the chat or the other party in a private chat
     *
     * @var string
     */
    protected ?string $emoji_status_custom_emoji_id = null;

    /**
     * Optional. Expiration date of the emoji status of the chat or the other party in a private chat, in Unix time, if
     * any
     *
     * @var integer
     */
    protected ?int $emoji_status_expiration_date = null;

    /**
     * Optional. Bio of the other party in a private chat
     *
     * @var string
     */
    protected ?string $bio = null;

    /**
     * Optional. True, if privacy settings of the other party in the private chat allows to use tg://user?id=<user_id>
     * links only in chats with the user
     *
     * @var boolean
     */
    protected ?bool $has_private_forwards = null;

    /**
     * Optional. True, if the privacy settings of the other party restrict sending voice and video note messages in the
     * private chat
     *
     * @var boolean
     */
    protected ?bool $has_restricted_voice_and_video_messages = null;

    /**
     * Optional. True, if users need to join the supergroup before they can send messages
     *
     * @var boolean
     */
    protected ?bool $join_to_send_messages = null;

    /**
     * Optional. True, if all users directly joining the supergroup without using an invite link need to be approved by
     * supergroup administrators
     *
     * @var boolean
     */
    protected ?bool $join_by_request = null;

    /**
     * Optional. Description, for groups, supergroups and channel chats
     *
     * @var string
     */
    protected ?string $description = null;

    /**
     * Optional. Primary invite link, for groups, supergroups and channel chats
     *
     * @var string
     */
    protected ?string $invite_link = null;

    /**
     * Optional. The most recent pinned message (by sending date)
     *
     * @var Message
     */
    protected ?Message $pinned_message = null;

    /**
     * Optional. Default chat member permissions, for groups and supergroups
     *
     * @var ChatPermissions
     */
    protected ?ChatPermissions $permissions = null;

    /**
     * Information about types of gifts that are accepted by the chat or by the corresponding user for private chats
     *
     * @var AcceptedGiftTypes
     */
    protected ?AcceptedGiftTypes $accepted_gift_types = null;

    /**
     * Optional. True, if paid media messages can be sent or forwarded to the channel chat. The field is available only
     * for channel chats.
     *
     * @var boolean
     */
    protected ?bool $can_send_paid_media = null;

    /**
     * Optional. For supergroups, the minimum allowed delay between consecutive messages sent by each unprivileged user;
     * in seconds
     *
     * @var integer
     */
    protected ?int $slow_mode_delay = null;

    /**
     * Optional. For supergroups, the minimum number of boosts that a non-administrator user needs to add in order to
     * ignore slow mode and chat permissions
     *
     * @var integer
     */
    protected ?int $unrestrict_boost_count = null;

    /**
     * Optional. The time after which all messages sent to the chat will be automatically deleted; in seconds
     *
     * @var integer
     */
    protected ?int $message_auto_delete_time = null;

    /**
     * Optional. True, if aggressive anti-spam checks are enabled in the supergroup. The field is only available to chat
     * administrators.
     *
     * @var boolean
     */
    protected ?bool $has_aggressive_anti_spam_enabled = null;

    /**
     * Optional. True, if non-administrators can only get the list of bots and administrators in the chat
     *
     * @var boolean
     */
    protected ?bool $has_hidden_members = null;

    /**
     * Optional. True, if messages from the chat can't be forwarded to other chats
     *
     * @var boolean
     */
    protected ?bool $has_protected_content = null;

    /**
     * Optional. True, if new chat members will have access to old messages; available only to chat administrators
     *
     * @var boolean
     */
    protected ?bool $has_visible_history = null;

    /**
     * Optional. For supergroups, name of the group sticker set
     *
     * @var string
     */
    protected ?string $sticker_set_name = null;

    /**
     * Optional. True, if the bot can change the group sticker set
     *
     * @var boolean
     */
    protected ?bool $can_set_sticker_set = null;

    /**
     * Optional. For supergroups, the name of the group's custom emoji sticker set. Custom emoji from this set can be
     * used by all users and bots in the group.
     *
     * @var string
     */
    protected ?string $custom_emoji_sticker_set_name = null;

    /**
     * Optional. Unique identifier for the linked chat, i.e. the discussion group identifier for a channel and vice
     * versa; for supergroups and channel chats. This identifier may be greater than 32 bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it is smaller than 52 bits, so a signed 64
     * bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected ?int $linked_chat_id = null;

    /**
     * Optional. For supergroups, the location to which the supergroup is connected
     *
     * @var ChatLocation
     */
    protected ?ChatLocation $location = null;

    /**
     * Optional. For private chats, the rating of the user if any
     *
     * @var UserRating
     */
    protected ?UserRating $rating = null;

    /**
     * Optional. For private chats, the first audio added to the profile of the user
     *
     * @var Audio
     */
    protected ?Audio $first_profile_audio = null;

    /**
     * Optional. The color scheme based on a unique gift that must be used for the chat's name, message replies and link
     * previews
     *
     * @var UniqueGiftColors
     */
    protected ?UniqueGiftColors $unique_gift_colors = null;

    /**
     * Optional. The number of Telegram Stars a general user has to pay to send a message to the chat
     *
     * @var integer
     */
    protected ?int $paid_message_star_count = null;

    /**
     * Optional. The bot that processes join request queries in the chat. The field is only available to chat
     * administrators.
     *
     * @var User
     */
    protected ?User $guard_bot = null;

    /**
     * Optional. The Community to which the chat belongs
     *
     * @var Community
     */
    protected ?Community $community = null;

    /**
     * Optional. For private chats, the TON wallet card of the user, which is shown on their profile page
     *
     * @var TonWalletCard
     */
    protected ?TonWalletCard $ton_wallet_card = null;

    /**
     * Optional. For private chats, supergroups and channels, the theme of the screen for sharing a link to the user or
     * the chat; omitted if the default theme is used
     *
     * @var ChatShareTheme
     */
    protected ChatShareTheme|stdClass|null $share_theme = null;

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
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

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
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName(?string $last_name): static
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsForum(): ?bool
    {
        return $this->is_forum;
    }

    /**
     * @param boolean $is_forum
     *
     * @return $this
     */
    public function setIsForum(?bool $is_forum): static
    {
        $this->is_forum = $is_forum;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsDirectMessages(): ?bool
    {
        return $this->is_direct_messages;
    }

    /**
     * @param boolean $is_direct_messages
     *
     * @return $this
     */
    public function setIsDirectMessages(?bool $is_direct_messages): static
    {
        $this->is_direct_messages = $is_direct_messages;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAccentColorId(): ?int
    {
        return $this->accent_color_id;
    }

    /**
     * @param integer $accent_color_id
     *
     * @return $this
     */
    public function setAccentColorId(?int $accent_color_id): static
    {
        $this->accent_color_id = $accent_color_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxReactionCount(): ?int
    {
        return $this->max_reaction_count;
    }

    /**
     * @param integer $max_reaction_count
     *
     * @return $this
     */
    public function setMaxReactionCount(?int $max_reaction_count): static
    {
        $this->max_reaction_count = $max_reaction_count;

        return $this;
    }

    /**
     * @return ChatPhoto
     */
    public function getPhoto(): ?ChatPhoto
    {
        return $this->photo;
    }

    /**
     * @param ChatPhoto $photo
     *
     * @return $this
     */
    public function setPhoto(?ChatPhoto $photo): static
    {
        $this->photo = $photo;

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
     * @return Birthdate
     */
    public function getBirthdate(): ?Birthdate
    {
        return $this->birthdate;
    }

    /**
     * @param Birthdate $birthdate
     *
     * @return $this
     */
    public function setBirthdate(?Birthdate $birthdate): static
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    /**
     * @return BusinessIntro
     */
    public function getBusinessIntro(): ?BusinessIntro
    {
        return $this->business_intro;
    }

    /**
     * @param BusinessIntro $business_intro
     *
     * @return $this
     */
    public function setBusinessIntro(?BusinessIntro $business_intro): static
    {
        $this->business_intro = $business_intro;

        return $this;
    }

    /**
     * @return BusinessLocation
     */
    public function getBusinessLocation(): ?BusinessLocation
    {
        return $this->business_location;
    }

    /**
     * @param BusinessLocation $business_location
     *
     * @return $this
     */
    public function setBusinessLocation(?BusinessLocation $business_location): static
    {
        $this->business_location = $business_location;

        return $this;
    }

    /**
     * @return BusinessOpeningHours
     */
    public function getBusinessOpeningHours(): ?BusinessOpeningHours
    {
        return $this->business_opening_hours;
    }

    /**
     * @param BusinessOpeningHours $business_opening_hours
     *
     * @return $this
     */
    public function setBusinessOpeningHours(?BusinessOpeningHours $business_opening_hours): static
    {
        $this->business_opening_hours = $business_opening_hours;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getPersonalChat(): ?Chat
    {
        return $this->personal_chat;
    }

    /**
     * @param Chat $personal_chat
     *
     * @return $this
     */
    public function setPersonalChat(?Chat $personal_chat): static
    {
        $this->personal_chat = $personal_chat;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getParentChat(): ?Chat
    {
        return $this->parent_chat;
    }

    /**
     * @param Chat $parent_chat
     *
     * @return $this
     */
    public function setParentChat(?Chat $parent_chat): static
    {
        $this->parent_chat = $parent_chat;

        return $this;
    }

    /**
     * @return ReactionType[]
     */
    public function getAvailableReactions(): ?array
    {
        return $this->available_reactions;
    }

    /**
     * @param ReactionType[] $available_reactions
     *
     * @return $this
     */
    public function setAvailableReactions(?array $available_reactions): static
    {
        $this->available_reactions = $available_reactions;

        return $this;
    }

    /**
     * @return string
     */
    public function getBackgroundCustomEmojiId(): ?string
    {
        return $this->background_custom_emoji_id;
    }

    /**
     * @param string $background_custom_emoji_id
     *
     * @return $this
     */
    public function setBackgroundCustomEmojiId(?string $background_custom_emoji_id): static
    {
        $this->background_custom_emoji_id = $background_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getProfileAccentColorId(): ?int
    {
        return $this->profile_accent_color_id;
    }

    /**
     * @param integer $profile_accent_color_id
     *
     * @return $this
     */
    public function setProfileAccentColorId(?int $profile_accent_color_id): static
    {
        $this->profile_accent_color_id = $profile_accent_color_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getProfileBackgroundCustomEmojiId(): ?string
    {
        return $this->profile_background_custom_emoji_id;
    }

    /**
     * @param string $profile_background_custom_emoji_id
     *
     * @return $this
     */
    public function setProfileBackgroundCustomEmojiId(?string $profile_background_custom_emoji_id): static
    {
        $this->profile_background_custom_emoji_id = $profile_background_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmojiStatusCustomEmojiId(): ?string
    {
        return $this->emoji_status_custom_emoji_id;
    }

    /**
     * @param string $emoji_status_custom_emoji_id
     *
     * @return $this
     */
    public function setEmojiStatusCustomEmojiId(?string $emoji_status_custom_emoji_id): static
    {
        $this->emoji_status_custom_emoji_id = $emoji_status_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEmojiStatusExpirationDate(): ?int
    {
        return $this->emoji_status_expiration_date;
    }

    /**
     * @param integer $emoji_status_expiration_date
     *
     * @return $this
     */
    public function setEmojiStatusExpirationDate(?int $emoji_status_expiration_date): static
    {
        $this->emoji_status_expiration_date = $emoji_status_expiration_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getBio(): ?string
    {
        return $this->bio;
    }

    /**
     * @param string $bio
     *
     * @return $this
     */
    public function setBio(?string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasPrivateForwards(): ?bool
    {
        return $this->has_private_forwards;
    }

    /**
     * @param boolean $has_private_forwards
     *
     * @return $this
     */
    public function setHasPrivateForwards(?bool $has_private_forwards): static
    {
        $this->has_private_forwards = $has_private_forwards;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasRestrictedVoiceAndVideoMessages(): ?bool
    {
        return $this->has_restricted_voice_and_video_messages;
    }

    /**
     * @param boolean $has_restricted_voice_and_video_messages
     *
     * @return $this
     */
    public function setHasRestrictedVoiceAndVideoMessages(?bool $has_restricted_voice_and_video_messages): static
    {
        $this->has_restricted_voice_and_video_messages = $has_restricted_voice_and_video_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isJoinToSendMessages(): ?bool
    {
        return $this->join_to_send_messages;
    }

    /**
     * @param boolean $join_to_send_messages
     *
     * @return $this
     */
    public function setJoinToSendMessages(?bool $join_to_send_messages): static
    {
        $this->join_to_send_messages = $join_to_send_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isJoinByRequest(): ?bool
    {
        return $this->join_by_request;
    }

    /**
     * @param boolean $join_by_request
     *
     * @return $this
     */
    public function setJoinByRequest(?bool $join_by_request): static
    {
        $this->join_by_request = $join_by_request;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string
     */
    public function getInviteLink(): ?string
    {
        return $this->invite_link;
    }

    /**
     * @param string $invite_link
     *
     * @return $this
     */
    public function setInviteLink(?string $invite_link): static
    {
        $this->invite_link = $invite_link;

        return $this;
    }

    /**
     * @return Message
     */
    public function getPinnedMessage(): ?Message
    {
        return $this->pinned_message;
    }

    /**
     * @param Message $pinned_message
     *
     * @return $this
     */
    public function setPinnedMessage(?Message $pinned_message): static
    {
        $this->pinned_message = $pinned_message;

        return $this;
    }

    /**
     * @return ChatPermissions
     */
    public function getPermissions(): ?ChatPermissions
    {
        return $this->permissions;
    }

    /**
     * @param ChatPermissions $permissions
     *
     * @return $this
     */
    public function setPermissions(?ChatPermissions $permissions): static
    {
        $this->permissions = $permissions;

        return $this;
    }

    /**
     * @return AcceptedGiftTypes
     */
    public function getAcceptedGiftTypes(): ?AcceptedGiftTypes
    {
        return $this->accepted_gift_types;
    }

    /**
     * @param AcceptedGiftTypes $accepted_gift_types
     *
     * @return $this
     */
    public function setAcceptedGiftTypes(?AcceptedGiftTypes $accepted_gift_types): static
    {
        $this->accepted_gift_types = $accepted_gift_types;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPaidMedia(): ?bool
    {
        return $this->can_send_paid_media;
    }

    /**
     * @param boolean $can_send_paid_media
     *
     * @return $this
     */
    public function setCanSendPaidMedia(?bool $can_send_paid_media): static
    {
        $this->can_send_paid_media = $can_send_paid_media;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSlowModeDelay(): ?int
    {
        return $this->slow_mode_delay;
    }

    /**
     * @param integer $slow_mode_delay
     *
     * @return $this
     */
    public function setSlowModeDelay(?int $slow_mode_delay): static
    {
        $this->slow_mode_delay = $slow_mode_delay;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnrestrictBoostCount(): ?int
    {
        return $this->unrestrict_boost_count;
    }

    /**
     * @param integer $unrestrict_boost_count
     *
     * @return $this
     */
    public function setUnrestrictBoostCount(?int $unrestrict_boost_count): static
    {
        $this->unrestrict_boost_count = $unrestrict_boost_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageAutoDeleteTime(): ?int
    {
        return $this->message_auto_delete_time;
    }

    /**
     * @param integer $message_auto_delete_time
     *
     * @return $this
     */
    public function setMessageAutoDeleteTime(?int $message_auto_delete_time): static
    {
        $this->message_auto_delete_time = $message_auto_delete_time;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasAggressiveAntiSpamEnabled(): ?bool
    {
        return $this->has_aggressive_anti_spam_enabled;
    }

    /**
     * @param boolean $has_aggressive_anti_spam_enabled
     *
     * @return $this
     */
    public function setHasAggressiveAntiSpamEnabled(?bool $has_aggressive_anti_spam_enabled): static
    {
        $this->has_aggressive_anti_spam_enabled = $has_aggressive_anti_spam_enabled;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasHiddenMembers(): ?bool
    {
        return $this->has_hidden_members;
    }

    /**
     * @param boolean $has_hidden_members
     *
     * @return $this
     */
    public function setHasHiddenMembers(?bool $has_hidden_members): static
    {
        $this->has_hidden_members = $has_hidden_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasProtectedContent(): ?bool
    {
        return $this->has_protected_content;
    }

    /**
     * @param boolean $has_protected_content
     *
     * @return $this
     */
    public function setHasProtectedContent(?bool $has_protected_content): static
    {
        $this->has_protected_content = $has_protected_content;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasVisibleHistory(): ?bool
    {
        return $this->has_visible_history;
    }

    /**
     * @param boolean $has_visible_history
     *
     * @return $this
     */
    public function setHasVisibleHistory(?bool $has_visible_history): static
    {
        $this->has_visible_history = $has_visible_history;

        return $this;
    }

    /**
     * @return string
     */
    public function getStickerSetName(): ?string
    {
        return $this->sticker_set_name;
    }

    /**
     * @param string $sticker_set_name
     *
     * @return $this
     */
    public function setStickerSetName(?string $sticker_set_name): static
    {
        $this->sticker_set_name = $sticker_set_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSetStickerSet(): ?bool
    {
        return $this->can_set_sticker_set;
    }

    /**
     * @param boolean $can_set_sticker_set
     *
     * @return $this
     */
    public function setCanSetStickerSet(?bool $can_set_sticker_set): static
    {
        $this->can_set_sticker_set = $can_set_sticker_set;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomEmojiStickerSetName(): ?string
    {
        return $this->custom_emoji_sticker_set_name;
    }

    /**
     * @param string $custom_emoji_sticker_set_name
     *
     * @return $this
     */
    public function setCustomEmojiStickerSetName(?string $custom_emoji_sticker_set_name): static
    {
        $this->custom_emoji_sticker_set_name = $custom_emoji_sticker_set_name;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLinkedChatId(): ?int
    {
        return $this->linked_chat_id;
    }

    /**
     * @param integer $linked_chat_id
     *
     * @return $this
     */
    public function setLinkedChatId(?int $linked_chat_id): static
    {
        $this->linked_chat_id = $linked_chat_id;

        return $this;
    }

    /**
     * @return ChatLocation
     */
    public function getLocation(): ?ChatLocation
    {
        return $this->location;
    }

    /**
     * @param ChatLocation $location
     *
     * @return $this
     */
    public function setLocation(?ChatLocation $location): static
    {
        $this->location = $location;

        return $this;
    }

    /**
     * @return UserRating
     */
    public function getRating(): ?UserRating
    {
        return $this->rating;
    }

    /**
     * @param UserRating $rating
     *
     * @return $this
     */
    public function setRating(?UserRating $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getFirstProfileAudio(): ?Audio
    {
        return $this->first_profile_audio;
    }

    /**
     * @param Audio $first_profile_audio
     *
     * @return $this
     */
    public function setFirstProfileAudio(?Audio $first_profile_audio): static
    {
        $this->first_profile_audio = $first_profile_audio;

        return $this;
    }

    /**
     * @return UniqueGiftColors
     */
    public function getUniqueGiftColors(): ?UniqueGiftColors
    {
        return $this->unique_gift_colors;
    }

    /**
     * @param UniqueGiftColors $unique_gift_colors
     *
     * @return $this
     */
    public function setUniqueGiftColors(?UniqueGiftColors $unique_gift_colors): static
    {
        $this->unique_gift_colors = $unique_gift_colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPaidMessageStarCount(): ?int
    {
        return $this->paid_message_star_count;
    }

    /**
     * @param integer $paid_message_star_count
     *
     * @return $this
     */
    public function setPaidMessageStarCount(?int $paid_message_star_count): static
    {
        $this->paid_message_star_count = $paid_message_star_count;

        return $this;
    }

    /**
     * @return User
     */
    public function getGuardBot(): ?User
    {
        return $this->guard_bot;
    }

    /**
     * @param User $guard_bot
     *
     * @return $this
     */
    public function setGuardBot(?User $guard_bot): static
    {
        $this->guard_bot = $guard_bot;

        return $this;
    }

    /**
     * @return Community
     */
    public function getCommunity(): ?Community
    {
        return $this->community;
    }

    /**
     * @param Community $community
     *
     * @return $this
     */
    public function setCommunity(?Community $community): static
    {
        $this->community = $community;

        return $this;
    }

    /**
     * @return TonWalletCard
     */
    public function getTonWalletCard(): ?TonWalletCard
    {
        return $this->ton_wallet_card;
    }

    /**
     * @param TonWalletCard $ton_wallet_card
     *
     * @return $this
     */
    public function setTonWalletCard(?TonWalletCard $ton_wallet_card): static
    {
        $this->ton_wallet_card = $ton_wallet_card;

        return $this;
    }

    /**
     * @return ChatShareTheme
     */
    public function getShareTheme(): ChatShareTheme|stdClass|null
    {
        return $this->share_theme;
    }

    /**
     * @param ChatShareTheme $share_theme
     *
     * @return $this
     */
    public function setShareTheme(ChatShareTheme|stdClass|null $share_theme): static
    {
        $this->share_theme = $share_theme;

        return $this;
    }

    /**
     * Alias of isIsForum()
     *
     * @return boolean
     */
    public function isForum(): ?bool
    {
        return $this->is_forum;
    }

    /**
     * Alias of isIsDirectMessages()
     *
     * @return boolean
     */
    public function isDirectMessages(): ?bool
    {
        return $this->is_direct_messages;
    }

    /**
     * Alias of isHasPrivateForwards()
     *
     * @return boolean
     */
    public function hasPrivateForwards(): ?bool
    {
        return $this->has_private_forwards;
    }

    /**
     * Alias of isHasRestrictedVoiceAndVideoMessages()
     *
     * @return boolean
     */
    public function hasRestrictedVoiceAndVideoMessages(): ?bool
    {
        return $this->has_restricted_voice_and_video_messages;
    }

    /**
     * Alias of isCanSendPaidMedia()
     *
     * @return boolean
     */
    public function canSendPaidMedia(): ?bool
    {
        return $this->can_send_paid_media;
    }

    /**
     * Alias of isHasAggressiveAntiSpamEnabled()
     *
     * @return boolean
     */
    public function hasAggressiveAntiSpamEnabled(): ?bool
    {
        return $this->has_aggressive_anti_spam_enabled;
    }

    /**
     * Alias of isHasHiddenMembers()
     *
     * @return boolean
     */
    public function hasHiddenMembers(): ?bool
    {
        return $this->has_hidden_members;
    }

    /**
     * Alias of isHasProtectedContent()
     *
     * @return boolean
     */
    public function hasProtectedContent(): ?bool
    {
        return $this->has_protected_content;
    }

    /**
     * Alias of isHasVisibleHistory()
     *
     * @return boolean
     */
    public function hasVisibleHistory(): ?bool
    {
        return $this->has_visible_history;
    }

    /**
     * Alias of isCanSetStickerSet()
     *
     * @return boolean
     */
    public function canSetStickerSet(): ?bool
    {
        return $this->can_set_sticker_set;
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
