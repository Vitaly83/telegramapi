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
 * This object represents a message.
 *
 * @see     https://core.telegram.org/bots/api#message
 *
 * @package Telegram\Type
 */
class Message extends MaybeInaccessibleMessage
{
    /**
     * Unique message identifier inside this chat; 0 for ephemeral messages. In specific instances (e.g., a message
     * containing a video sent to a big chat), the server might automatically schedule a message instead of sending it
     * immediately. In such cases, this field will be 0 and the relevant message will be unusable until it is actually
     * sent.
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * Optional. Unique identifier of a message thread or forum topic to which the message belongs; for supergroups and
     * private chats only
     *
     * @var integer
     */
    protected ?int $message_thread_id = null;

    /**
     * Optional. Information about the direct messages chat topic that contains the message
     *
     * @var DirectMessagesTopic
     */
    protected ?DirectMessagesTopic $direct_messages_topic = null;

    /**
     * Optional. Sender of the message; may be empty for messages sent to channels. For backward compatibility, if the
     * message was sent on behalf of a chat, the field contains a fake sender user in non-channel chats.
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Optional. Sender of the message when sent on behalf of a chat. For example, the supergroup itself for messages
     * sent by its anonymous administrators or a linked channel for messages automatically forwarded to the channel's
     * discussion group. For backward compatibility, if the message was sent on behalf of a chat, the field from
     * contains a fake sender user in non-channel chats.
     *
     * @var Chat
     */
    protected ?Chat $sender_chat = null;

    /**
     * Optional. If the sender of the message boosted the chat, the number of boosts added by the user
     *
     * @var integer
     */
    protected ?int $sender_boost_count = null;

    /**
     * Optional. The bot that actually sent the message on behalf of the business account. Available only for outgoing
     * messages sent on behalf of the connected business account.
     *
     * @var User
     */
    protected ?User $sender_business_bot = null;

    /**
     * Optional. Tag or custom title of the sender of the message; for supergroups only
     *
     * @var string
     */
    protected ?string $sender_tag = null;

    /**
     * Optional. For ephemeral messages, the user who received the message
     *
     * @var User
     */
    protected ?User $receiver_user = null;

    /**
     * Optional. For ephemeral messages, identifier of the ephemeral message inside this chat. The identifier may be
     * reused for another ephemeral message after the message is deleted or expires.
     *
     * @var integer
     */
    protected ?int $ephemeral_message_id = null;

    /**
     * Date the message was sent in Unix time. It is always a positive number, representing a valid date.
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Optional. The unique identifier for the guest query. Use this identifier with the method answerGuestQuery to send
     * a response message. If non-empty, the message belongs to the chat where the guest bot was summoned, which may not
     * coincide with other existing bot chats sharing the same identifier.
     *
     * @var string
     */
    protected ?string $guest_query_id = null;

    /**
     * Optional. Unique identifier of the business connection from which the message was received. If non-empty, the
     * message belongs to a chat of the corresponding business account that is independent from any potential bot chat
     * which might share the same identifier.
     *
     * @var string
     */
    protected ?string $business_connection_id = null;

    /**
     * Chat the message belongs to
     *
     * @var Chat
     */
    protected ?Chat $chat = null;

    /**
     * Optional. Information about the original message for forwarded messages
     *
     * @var MessageOrigin
     */
    protected MessageOrigin|stdClass|null $forward_origin = null;

    /**
     * Optional. True, if the message is sent to a topic in a forum supergroup or a private chat with the bot
     *
     * @var boolean
     */
    protected ?bool $is_topic_message = null;

    /**
     * Optional. True, if the message is a channel post that was automatically forwarded to the connected discussion
     * group
     *
     * @var boolean
     */
    protected ?bool $is_automatic_forward = null;

    /**
     * Optional. For replies in the same chat and message thread, the original message. Note that the Message object in
     * this field will not contain further reply_to_message fields even if it itself is a reply. If the message is a
     * reply to an ephemeral message, then this field may be omitted.
     *
     * @var Message
     */
    protected ?Message $reply_to_message = null;

    /**
     * Optional. Information about the message that is being replied to, which may come from another chat or forum topic
     *
     * @var ExternalReplyInfo
     */
    protected ?ExternalReplyInfo $external_reply = null;

    /**
     * Optional. For replies that quote part of the original message, the quoted part of the message
     *
     * @var TextQuote
     */
    protected ?TextQuote $quote = null;

    /**
     * Optional. For replies to a story, the original story
     *
     * @var Story
     */
    protected ?Story $reply_to_story = null;

    /**
     * Optional. Identifier of the specific checklist task that is being replied to
     *
     * @var integer
     */
    protected ?int $reply_to_checklist_task_id = null;

    /**
     * Optional. Persistent identifier of the specific poll option that is being replied to
     *
     * @var string
     */
    protected ?string $reply_to_poll_option_id = null;

    /**
     * Optional. Bot through which the message was sent
     *
     * @var User
     */
    protected ?User $via_bot = null;

    /**
     * Optional. For a message sent by a guest bot, this is the user whose original message triggered the bot's response
     *
     * @var User
     */
    protected ?User $guest_bot_caller_user = null;

    /**
     * Optional. For a message sent by a guest bot, this is the chat whose original message triggered the bot's response
     *
     * @var Chat
     */
    protected ?Chat $guest_bot_caller_chat = null;

    /**
     * Optional. Date the message was last edited in Unix time
     *
     * @var integer
     */
    protected ?int $edit_date = null;

    /**
     * Optional. True, if the message can't be forwarded
     *
     * @var boolean
     */
    protected ?bool $has_protected_content = null;

    /**
     * Optional. True, if the message was sent by an implicit action, for example, as an away or a greeting business
     * message, or as a scheduled message
     *
     * @var boolean
     */
    protected ?bool $is_from_offline = null;

    /**
     * Optional. True, if the message is a paid post. Note that such posts must not be deleted for 24 hours to receive
     * the payment and can't be edited.
     *
     * @var boolean
     */
    protected ?bool $is_paid_post = null;

    /**
     * Optional. The unique identifier inside this chat of a media message group this message belongs to
     *
     * @var string
     */
    protected ?string $media_group_id = null;

    /**
     * Optional. Signature of the post author for messages in channels, or the custom title of an anonymous group
     * administrator
     *
     * @var string
     */
    protected ?string $author_signature = null;

    /**
     * Optional. The number of Telegram Stars that were paid by the sender of the message to send it
     *
     * @var integer
     */
    protected ?int $paid_star_count = null;

    /**
     * Optional. For text messages, the actual UTF-8 text of the message
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. For text messages, special entities like usernames, URLs, bot commands, etc. that appear in the text
     *
     * @var MessageEntity[]
     */
    protected ?array $entities = null;

    /**
     * Optional. Options used for link preview generation for the message, if it is a text message and link preview
     * options were changed
     *
     * @var LinkPreviewOptions
     */
    protected ?LinkPreviewOptions $link_preview_options = null;

    /**
     * Optional. Information about suggested post parameters if the message is a suggested post in a channel direct
     * messages chat. If the message is an approved or declined suggested post, then it can't be edited.
     *
     * @var SuggestedPostInfo
     */
    protected ?SuggestedPostInfo $suggested_post_info = null;

    /**
     * Optional. Unique identifier of the message effect added to the message
     *
     * @var string
     */
    protected ?string $effect_id = null;

    /**
     * Optional. Message is a rich formatted message
     *
     * @var RichMessage
     */
    protected ?RichMessage $rich_message = null;

    /**
     * Optional. Message is an animation, information about the animation. For backward compatibility, when this field
     * is set, the document field will also be set.
     *
     * @var Animation
     */
    protected ?Animation $animation = null;

    /**
     * Optional. Message is an audio file, information about the file
     *
     * @var Audio
     */
    protected ?Audio $audio = null;

    /**
     * Optional. Message is a general file, information about the file
     *
     * @var Document
     */
    protected ?Document $document = null;

    /**
     * Optional. Message is a live photo, information about the live photo. For backward compatibility, when this field
     * is set, the photo field will also be set.
     *
     * @var LivePhoto
     */
    protected ?LivePhoto $live_photo = null;

    /**
     * Optional. Message contains paid media; information about the paid media
     *
     * @var PaidMediaInfo
     */
    protected ?PaidMediaInfo $paid_media = null;

    /**
     * Optional. Message is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected ?array $photo = null;

    /**
     * Optional. Message is a sticker, information about the sticker
     *
     * @var Sticker
     */
    protected ?Sticker $sticker = null;

    /**
     * Optional. Message is a forwarded story
     *
     * @var Story
     */
    protected ?Story $story = null;

    /**
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    protected ?Video $video = null;

    /**
     * Optional. Message is a video note, information about the video message
     *
     * @see https://telegram.org/blog/video-messages-and-telescope
     *
     * @var VideoNote
     */
    protected ?VideoNote $video_note = null;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    protected ?Voice $voice = null;

    /**
     * Optional. Message is an HTML widget, information about the widget
     *
     * @var Widget
     */
    protected ?Widget $widget = null;

    /**
     * Optional. Caption for the animation, audio, document, live photo, paid media, photo, video, voice, or widget
     *
     * @var string
     */
    protected ?string $caption = null;

    /**
     * Optional. For messages with a caption, special entities like usernames, URLs, bot commands, etc. that appear in
     * the caption
     *
     * @var MessageEntity[]
     */
    protected ?array $caption_entities = null;

    /**
     * Optional. True, if the caption must be shown above the message media or the widget
     *
     * @var boolean
     */
    protected ?bool $show_caption_above_media = null;

    /**
     * Optional. True, if the message media is covered by a spoiler animation
     *
     * @var boolean
     */
    protected ?bool $has_media_spoiler = null;

    /**
     * Optional. Message is a checklist
     *
     * @var Checklist
     */
    protected ?Checklist $checklist = null;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected ?Contact $contact = null;

    /**
     * Optional. Message is a dice with random value
     *
     * @var Dice
     */
    protected ?Dice $dice = null;

    /**
     * Optional. Message is a game, information about the game. More about games »
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    protected ?Game $game = null;

    /**
     * Optional. Message is a native poll, information about the poll
     *
     * @var Poll
     */
    protected ?Poll $poll = null;

    /**
     * Optional. Message is a venue, information about the venue. For backward compatibility, when this field is set,
     * the location field will also be set.
     *
     * @var Venue
     */
    protected ?Venue $venue = null;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    protected ?Location $location = null;

    /**
     * Optional. New members that were added to the group or supergroup and information about them (the bot itself may
     * be one of these members)
     *
     * @var User[]
     */
    protected ?array $new_chat_members = null;

    /**
     * Optional. A member was removed from the group, information about them (this member may be the bot itself)
     *
     * @var User
     */
    protected ?User $left_chat_member = null;

    /**
     * Optional. Service message: chat owner has left
     *
     * @var ChatOwnerLeft
     */
    protected ?ChatOwnerLeft $chat_owner_left = null;

    /**
     * Optional. Service message: chat owner has changed
     *
     * @var ChatOwnerChanged
     */
    protected ?ChatOwnerChanged $chat_owner_changed = null;

    /**
     * Optional. A chat title was changed to this value
     *
     * @var string
     */
    protected ?string $new_chat_title = null;

    /**
     * Optional. A chat photo was change to this value
     *
     * @var PhotoSize[]
     */
    protected ?array $new_chat_photo = null;

    /**
     * Optional. Service message: the chat photo was deleted
     *
     * @var boolean
     */
    protected ?bool $delete_chat_photo = null;

    /**
     * Optional. Service message: the group has been created
     *
     * @var boolean
     */
    protected ?bool $group_chat_created = null;

    /**
     * Optional. Service message: the supergroup has been created. This field can't be received in a message coming
     * through updates, because bot can't be a member of a supergroup when it is created. It can only be found in
     * reply_to_message if someone replies to a very first message in a directly created supergroup.
     *
     * @var boolean
     */
    protected ?bool $supergroup_chat_created = null;

    /**
     * Optional. Service message: the channel has been created. This field can't be received in a message coming through
     * updates, because bot can't be a member of a channel when it is created. It can only be found in reply_to_message
     * if someone replies to a very first message in a channel.
     *
     * @var boolean
     */
    protected ?bool $channel_chat_created = null;

    /**
     * Optional. Service message: auto-delete timer settings changed in the chat
     *
     * @var MessageAutoDeleteTimerChanged
     */
    protected ?MessageAutoDeleteTimerChanged $message_auto_delete_timer_changed = null;

    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may have more
     * than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it.
     * But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type are safe for
     * storing this identifier.
     *
     * @var integer
     */
    protected ?int $migrate_to_chat_id = null;

    /**
     * Optional. The supergroup has been migrated from a group with the specified identifier. This number may have more
     * than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it.
     * But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type are safe for
     * storing this identifier.
     *
     * @var integer
     */
    protected ?int $migrate_from_chat_id = null;

    /**
     * Optional. Specified message was pinned. Note that the Message object in this field will not contain further
     * reply_to_message fields even if it itself is a reply.
     *
     * @var MaybeInaccessibleMessage
     */
    protected MaybeInaccessibleMessage|stdClass|null $pinned_message = null;

    /**
     * Optional. Message is an invoice for a payment, information about the invoice. More about payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var Invoice
     */
    protected ?Invoice $invoice = null;

    /**
     * Optional. Message is a service message about a successful payment, information about the payment. More about
     * payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var SuccessfulPayment
     */
    protected ?SuccessfulPayment $successful_payment = null;

    /**
     * Optional. Message is a service message about a refunded payment, information about the payment. More about
     * payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var RefundedPayment
     */
    protected ?RefundedPayment $refunded_payment = null;

    /**
     * Optional. Service message: users were shared with the bot
     *
     * @var UsersShared
     */
    protected ?UsersShared $users_shared = null;

    /**
     * Optional. Service message: a chat was shared with the bot
     *
     * @var ChatShared
     */
    protected ?ChatShared $chat_shared = null;

    /**
     * Optional. Service message: a regular gift was sent or received
     *
     * @var GiftInfo
     */
    protected ?GiftInfo $gift = null;

    /**
     * Optional. Service message: a unique gift was sent or received
     *
     * @var UniqueGiftInfo
     */
    protected ?UniqueGiftInfo $unique_gift = null;

    /**
     * Optional. Service message: upgrade of a gift was purchased after the gift was sent
     *
     * @var GiftInfo
     */
    protected ?GiftInfo $gift_upgrade_sent = null;

    /**
     * Optional. The domain name of the website on which the user has logged in. More about Telegram Login »
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var string
     */
    protected ?string $connected_website = null;

    /**
     * Optional. Service message: the user allowed the bot to write messages after adding it to the attachment or side
     * menu, launching a Web App from a link, or accepting an explicit request from a Web App sent by the method
     * requestWriteAccess, or the user was invited to the private chat with the bot by the owner of the bot
     *
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @var WriteAccessAllowed
     */
    protected ?WriteAccessAllowed $write_access_allowed = null;

    /**
     * Optional. Telegram Passport data
     *
     * @var PassportData
     */
    protected ?PassportData $passport_data = null;

    /**
     * Optional. Service message: a user in the chat triggered another user's proximity alert while sharing Live
     * Location
     *
     * @var ProximityAlertTriggered
     */
    protected ?ProximityAlertTriggered $proximity_alert_triggered = null;

    /**
     * Optional. Service message: user boosted the chat
     *
     * @var ChatBoostAdded
     */
    protected ?ChatBoostAdded $boost_added = null;

    /**
     * Optional. Service message: chat background set
     *
     * @var ChatBackground
     */
    protected ?ChatBackground $chat_background_set = null;

    /**
     * Optional. Service message: some tasks in a checklist were marked as done or not done
     *
     * @var ChecklistTasksDone
     */
    protected ?ChecklistTasksDone $checklist_tasks_done = null;

    /**
     * Optional. Service message: tasks were added to a checklist
     *
     * @var ChecklistTasksAdded
     */
    protected ?ChecklistTasksAdded $checklist_tasks_added = null;

    /**
     * Optional. Service message: chat or bot added to a Community
     *
     * @var CommunityChatAdded
     */
    protected ?CommunityChatAdded $community_chat_added = null;

    /**
     * Optional. Service message: chat was joined by a user from a Community
     *
     * @var CommunityChatJoined
     */
    protected ?CommunityChatJoined $community_chat_joined = null;

    /**
     * Optional. Service message: chat or bot removed from a Community
     *
     * @var CommunityChatRemoved
     */
    protected ?CommunityChatRemoved $community_chat_removed = null;

    /**
     * Optional. Service message: the price for paid messages in the corresponding direct messages chat of a channel has
     * changed
     *
     * @var DirectMessagePriceChanged
     */
    protected ?DirectMessagePriceChanged $direct_message_price_changed = null;

    /**
     * Optional. Service message: forum topic created
     *
     * @var ForumTopicCreated
     */
    protected ?ForumTopicCreated $forum_topic_created = null;

    /**
     * Optional. Service message: forum topic edited
     *
     * @var ForumTopicEdited
     */
    protected ?ForumTopicEdited $forum_topic_edited = null;

    /**
     * Optional. Service message: forum topic closed
     *
     * @var ForumTopicClosed
     */
    protected ?ForumTopicClosed $forum_topic_closed = null;

    /**
     * Optional. Service message: forum topic reopened
     *
     * @var ForumTopicReopened
     */
    protected ?ForumTopicReopened $forum_topic_reopened = null;

    /**
     * Optional. Service message: the 'General' forum topic hidden
     *
     * @var GeneralForumTopicHidden
     */
    protected ?GeneralForumTopicHidden $general_forum_topic_hidden = null;

    /**
     * Optional. Service message: the 'General' forum topic unhidden
     *
     * @var GeneralForumTopicUnhidden
     */
    protected ?GeneralForumTopicUnhidden $general_forum_topic_unhidden = null;

    /**
     * Optional. Service message: a scheduled giveaway was created
     *
     * @var GiveawayCreated
     */
    protected ?GiveawayCreated $giveaway_created = null;

    /**
     * Optional. The message is a scheduled giveaway message
     *
     * @var Giveaway
     */
    protected ?Giveaway $giveaway = null;

    /**
     * Optional. A giveaway with public winners was completed
     *
     * @var GiveawayWinners
     */
    protected ?GiveawayWinners $giveaway_winners = null;

    /**
     * Optional. Service message: a giveaway without public winners was completed
     *
     * @var GiveawayCompleted
     */
    protected ?GiveawayCompleted $giveaway_completed = null;

    /**
     * Optional. Service message: user created a bot that will be managed by the current bot
     *
     * @var ManagedBotCreated
     */
    protected ?ManagedBotCreated $managed_bot_created = null;

    /**
     * Optional. Service message: the price for paid messages has changed in the chat
     *
     * @var PaidMessagePriceChanged
     */
    protected ?PaidMessagePriceChanged $paid_message_price_changed = null;

    /**
     * Optional. Service message: the sender of the message used a link of the other user, which allows sending messages
     * to the user without paying Telegram Stars
     *
     * @var PaidMessagesWaived
     */
    protected ?PaidMessagesWaived $paid_messages_waived = null;

    /**
     * Optional. Service message: answer option was added to a poll
     *
     * @var PollOptionAdded
     */
    protected ?PollOptionAdded $poll_option_added = null;

    /**
     * Optional. Service message: answer option was deleted from a poll
     *
     * @var PollOptionDeleted
     */
    protected ?PollOptionDeleted $poll_option_deleted = null;

    /**
     * Optional. Service message: a suggested post was approved
     *
     * @var SuggestedPostApproved
     */
    protected ?SuggestedPostApproved $suggested_post_approved = null;

    /**
     * Optional. Service message: approval of a suggested post has failed
     *
     * @var SuggestedPostApprovalFailed
     */
    protected ?SuggestedPostApprovalFailed $suggested_post_approval_failed = null;

    /**
     * Optional. Service message: a suggested post was declined
     *
     * @var SuggestedPostDeclined
     */
    protected ?SuggestedPostDeclined $suggested_post_declined = null;

    /**
     * Optional. Service message: payment for a suggested post was received
     *
     * @var SuggestedPostPaid
     */
    protected ?SuggestedPostPaid $suggested_post_paid = null;

    /**
     * Optional. Service message: payment for a suggested post was refunded
     *
     * @var SuggestedPostRefunded
     */
    protected ?SuggestedPostRefunded $suggested_post_refunded = null;

    /**
     * Optional. Service message: a transfer with a TON wallet
     *
     * @var TonWalletTransfer
     */
    protected ?TonWalletTransfer $ton_wallet_transfer = null;

    /**
     * Optional. Service message: video chat scheduled
     *
     * @var VideoChatScheduled
     */
    protected ?VideoChatScheduled $video_chat_scheduled = null;

    /**
     * Optional. Service message: video chat started
     *
     * @var VideoChatStarted
     */
    protected ?VideoChatStarted $video_chat_started = null;

    /**
     * Optional. Service message: video chat ended
     *
     * @var VideoChatEnded
     */
    protected ?VideoChatEnded $video_chat_ended = null;

    /**
     * Optional. Service message: new participants invited to a video chat
     *
     * @var VideoChatParticipantsInvited
     */
    protected ?VideoChatParticipantsInvited $video_chat_participants_invited = null;

    /**
     * Optional. Service message: data sent by a Web App
     *
     * @var WebAppData
     */
    protected ?WebAppData $web_app_data = null;

    /**
     * Optional. Inline keyboard attached to the message. login_url buttons are represented as ordinary url buttons.
     *
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @var InlineKeyboardMarkup
     */
    protected ?InlineKeyboardMarkup $reply_markup = null;

    /**
     * @return integer
     */
    public function getMessageId(): ?int
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId(?int $message_id): static
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageThreadId(): ?int
    {
        return $this->message_thread_id;
    }

    /**
     * @param integer $message_thread_id
     *
     * @return $this
     */
    public function setMessageThreadId(?int $message_thread_id): static
    {
        $this->message_thread_id = $message_thread_id;

        return $this;
    }

    /**
     * @return DirectMessagesTopic
     */
    public function getDirectMessagesTopic(): ?DirectMessagesTopic
    {
        return $this->direct_messages_topic;
    }

    /**
     * @param DirectMessagesTopic $direct_messages_topic
     *
     * @return $this
     */
    public function setDirectMessagesTopic(?DirectMessagesTopic $direct_messages_topic): static
    {
        $this->direct_messages_topic = $direct_messages_topic;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom(): ?User
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom(?User $from): static
    {
        $this->from = $from;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getSenderChat(): ?Chat
    {
        return $this->sender_chat;
    }

    /**
     * @param Chat $sender_chat
     *
     * @return $this
     */
    public function setSenderChat(?Chat $sender_chat): static
    {
        $this->sender_chat = $sender_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSenderBoostCount(): ?int
    {
        return $this->sender_boost_count;
    }

    /**
     * @param integer $sender_boost_count
     *
     * @return $this
     */
    public function setSenderBoostCount(?int $sender_boost_count): static
    {
        $this->sender_boost_count = $sender_boost_count;

        return $this;
    }

    /**
     * @return User
     */
    public function getSenderBusinessBot(): ?User
    {
        return $this->sender_business_bot;
    }

    /**
     * @param User $sender_business_bot
     *
     * @return $this
     */
    public function setSenderBusinessBot(?User $sender_business_bot): static
    {
        $this->sender_business_bot = $sender_business_bot;

        return $this;
    }

    /**
     * @return string
     */
    public function getSenderTag(): ?string
    {
        return $this->sender_tag;
    }

    /**
     * @param string $sender_tag
     *
     * @return $this
     */
    public function setSenderTag(?string $sender_tag): static
    {
        $this->sender_tag = $sender_tag;

        return $this;
    }

    /**
     * @return User
     */
    public function getReceiverUser(): ?User
    {
        return $this->receiver_user;
    }

    /**
     * @param User $receiver_user
     *
     * @return $this
     */
    public function setReceiverUser(?User $receiver_user): static
    {
        $this->receiver_user = $receiver_user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEphemeralMessageId(): ?int
    {
        return $this->ephemeral_message_id;
    }

    /**
     * @param integer $ephemeral_message_id
     *
     * @return $this
     */
    public function setEphemeralMessageId(?int $ephemeral_message_id): static
    {
        $this->ephemeral_message_id = $ephemeral_message_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDate(): ?int
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate(?int $date): static
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return string
     */
    public function getGuestQueryId(): ?string
    {
        return $this->guest_query_id;
    }

    /**
     * @param string $guest_query_id
     *
     * @return $this
     */
    public function setGuestQueryId(?string $guest_query_id): static
    {
        $this->guest_query_id = $guest_query_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBusinessConnectionId(): ?string
    {
        return $this->business_connection_id;
    }

    /**
     * @param string $business_connection_id
     *
     * @return $this
     */
    public function setBusinessConnectionId(?string $business_connection_id): static
    {
        $this->business_connection_id = $business_connection_id;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getChat(): ?Chat
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat(?Chat $chat): static
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return MessageOrigin
     */
    public function getForwardOrigin(): MessageOrigin|stdClass|null
    {
        return $this->forward_origin;
    }

    /**
     * @param MessageOrigin $forward_origin
     *
     * @return $this
     */
    public function setForwardOrigin(MessageOrigin|stdClass|null $forward_origin): static
    {
        $this->forward_origin = $forward_origin;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsTopicMessage(): ?bool
    {
        return $this->is_topic_message;
    }

    /**
     * @param boolean $is_topic_message
     *
     * @return $this
     */
    public function setIsTopicMessage(?bool $is_topic_message): static
    {
        $this->is_topic_message = $is_topic_message;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAutomaticForward(): ?bool
    {
        return $this->is_automatic_forward;
    }

    /**
     * @param boolean $is_automatic_forward
     *
     * @return $this
     */
    public function setIsAutomaticForward(?bool $is_automatic_forward): static
    {
        $this->is_automatic_forward = $is_automatic_forward;

        return $this;
    }

    /**
     * @return Message
     */
    public function getReplyToMessage(): ?Message
    {
        return $this->reply_to_message;
    }

    /**
     * @param Message $reply_to_message
     *
     * @return $this
     */
    public function setReplyToMessage(?Message $reply_to_message): static
    {
        $this->reply_to_message = $reply_to_message;

        return $this;
    }

    /**
     * @return ExternalReplyInfo
     */
    public function getExternalReply(): ?ExternalReplyInfo
    {
        return $this->external_reply;
    }

    /**
     * @param ExternalReplyInfo $external_reply
     *
     * @return $this
     */
    public function setExternalReply(?ExternalReplyInfo $external_reply): static
    {
        $this->external_reply = $external_reply;

        return $this;
    }

    /**
     * @return TextQuote
     */
    public function getQuote(): ?TextQuote
    {
        return $this->quote;
    }

    /**
     * @param TextQuote $quote
     *
     * @return $this
     */
    public function setQuote(?TextQuote $quote): static
    {
        $this->quote = $quote;

        return $this;
    }

    /**
     * @return Story
     */
    public function getReplyToStory(): ?Story
    {
        return $this->reply_to_story;
    }

    /**
     * @param Story $reply_to_story
     *
     * @return $this
     */
    public function setReplyToStory(?Story $reply_to_story): static
    {
        $this->reply_to_story = $reply_to_story;

        return $this;
    }

    /**
     * @return integer
     */
    public function getReplyToChecklistTaskId(): ?int
    {
        return $this->reply_to_checklist_task_id;
    }

    /**
     * @param integer $reply_to_checklist_task_id
     *
     * @return $this
     */
    public function setReplyToChecklistTaskId(?int $reply_to_checklist_task_id): static
    {
        $this->reply_to_checklist_task_id = $reply_to_checklist_task_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getReplyToPollOptionId(): ?string
    {
        return $this->reply_to_poll_option_id;
    }

    /**
     * @param string $reply_to_poll_option_id
     *
     * @return $this
     */
    public function setReplyToPollOptionId(?string $reply_to_poll_option_id): static
    {
        $this->reply_to_poll_option_id = $reply_to_poll_option_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getViaBot(): ?User
    {
        return $this->via_bot;
    }

    /**
     * @param User $via_bot
     *
     * @return $this
     */
    public function setViaBot(?User $via_bot): static
    {
        $this->via_bot = $via_bot;

        return $this;
    }

    /**
     * @return User
     */
    public function getGuestBotCallerUser(): ?User
    {
        return $this->guest_bot_caller_user;
    }

    /**
     * @param User $guest_bot_caller_user
     *
     * @return $this
     */
    public function setGuestBotCallerUser(?User $guest_bot_caller_user): static
    {
        $this->guest_bot_caller_user = $guest_bot_caller_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getGuestBotCallerChat(): ?Chat
    {
        return $this->guest_bot_caller_chat;
    }

    /**
     * @param Chat $guest_bot_caller_chat
     *
     * @return $this
     */
    public function setGuestBotCallerChat(?Chat $guest_bot_caller_chat): static
    {
        $this->guest_bot_caller_chat = $guest_bot_caller_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEditDate(): ?int
    {
        return $this->edit_date;
    }

    /**
     * @param integer $edit_date
     *
     * @return $this
     */
    public function setEditDate(?int $edit_date): static
    {
        $this->edit_date = $edit_date;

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
    public function isIsFromOffline(): ?bool
    {
        return $this->is_from_offline;
    }

    /**
     * @param boolean $is_from_offline
     *
     * @return $this
     */
    public function setIsFromOffline(?bool $is_from_offline): static
    {
        $this->is_from_offline = $is_from_offline;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPaidPost(): ?bool
    {
        return $this->is_paid_post;
    }

    /**
     * @param boolean $is_paid_post
     *
     * @return $this
     */
    public function setIsPaidPost(?bool $is_paid_post): static
    {
        $this->is_paid_post = $is_paid_post;

        return $this;
    }

    /**
     * @return string
     */
    public function getMediaGroupId(): ?string
    {
        return $this->media_group_id;
    }

    /**
     * @param string $media_group_id
     *
     * @return $this
     */
    public function setMediaGroupId(?string $media_group_id): static
    {
        $this->media_group_id = $media_group_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getAuthorSignature(): ?string
    {
        return $this->author_signature;
    }

    /**
     * @param string $author_signature
     *
     * @return $this
     */
    public function setAuthorSignature(?string $author_signature): static
    {
        $this->author_signature = $author_signature;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPaidStarCount(): ?int
    {
        return $this->paid_star_count;
    }

    /**
     * @param integer $paid_star_count
     *
     * @return $this
     */
    public function setPaidStarCount(?int $paid_star_count): static
    {
        $this->paid_star_count = $paid_star_count;

        return $this;
    }

    /**
     * @return string
     */
    public function getText(): ?string
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getEntities(): ?array
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[] $entities
     *
     * @return $this
     */
    public function setEntities(?array $entities): static
    {
        $this->entities = $entities;

        return $this;
    }

    /**
     * @return LinkPreviewOptions
     */
    public function getLinkPreviewOptions(): ?LinkPreviewOptions
    {
        return $this->link_preview_options;
    }

    /**
     * @param LinkPreviewOptions $link_preview_options
     *
     * @return $this
     */
    public function setLinkPreviewOptions(?LinkPreviewOptions $link_preview_options): static
    {
        $this->link_preview_options = $link_preview_options;

        return $this;
    }

    /**
     * @return SuggestedPostInfo
     */
    public function getSuggestedPostInfo(): ?SuggestedPostInfo
    {
        return $this->suggested_post_info;
    }

    /**
     * @param SuggestedPostInfo $suggested_post_info
     *
     * @return $this
     */
    public function setSuggestedPostInfo(?SuggestedPostInfo $suggested_post_info): static
    {
        $this->suggested_post_info = $suggested_post_info;

        return $this;
    }

    /**
     * @return string
     */
    public function getEffectId(): ?string
    {
        return $this->effect_id;
    }

    /**
     * @param string $effect_id
     *
     * @return $this
     */
    public function setEffectId(?string $effect_id): static
    {
        $this->effect_id = $effect_id;

        return $this;
    }

    /**
     * @return RichMessage
     */
    public function getRichMessage(): ?RichMessage
    {
        return $this->rich_message;
    }

    /**
     * @param RichMessage $rich_message
     *
     * @return $this
     */
    public function setRichMessage(?RichMessage $rich_message): static
    {
        $this->rich_message = $rich_message;

        return $this;
    }

    /**
     * @return Animation
     */
    public function getAnimation(): ?Animation
    {
        return $this->animation;
    }

    /**
     * @param Animation $animation
     *
     * @return $this
     */
    public function setAnimation(?Animation $animation): static
    {
        $this->animation = $animation;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getAudio(): ?Audio
    {
        return $this->audio;
    }

    /**
     * @param Audio $audio
     *
     * @return $this
     */
    public function setAudio(?Audio $audio): static
    {
        $this->audio = $audio;

        return $this;
    }

    /**
     * @return Document
     */
    public function getDocument(): ?Document
    {
        return $this->document;
    }

    /**
     * @param Document $document
     *
     * @return $this
     */
    public function setDocument(?Document $document): static
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return LivePhoto
     */
    public function getLivePhoto(): ?LivePhoto
    {
        return $this->live_photo;
    }

    /**
     * @param LivePhoto $live_photo
     *
     * @return $this
     */
    public function setLivePhoto(?LivePhoto $live_photo): static
    {
        $this->live_photo = $live_photo;

        return $this;
    }

    /**
     * @return PaidMediaInfo
     */
    public function getPaidMedia(): ?PaidMediaInfo
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMediaInfo $paid_media
     *
     * @return $this
     */
    public function setPaidMedia(?PaidMediaInfo $paid_media): static
    {
        $this->paid_media = $paid_media;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto(): ?array
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto(?array $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return Sticker
     */
    public function getSticker(): ?Sticker
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker(?Sticker $sticker): static
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return Story
     */
    public function getStory(): ?Story
    {
        return $this->story;
    }

    /**
     * @param Story $story
     *
     * @return $this
     */
    public function setStory(?Story $story): static
    {
        $this->story = $story;

        return $this;
    }

    /**
     * @return Video
     */
    public function getVideo(): ?Video
    {
        return $this->video;
    }

    /**
     * @param Video $video
     *
     * @return $this
     */
    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
    }

    /**
     * @return VideoNote
     */
    public function getVideoNote(): ?VideoNote
    {
        return $this->video_note;
    }

    /**
     * @param VideoNote $video_note
     *
     * @return $this
     */
    public function setVideoNote(?VideoNote $video_note): static
    {
        $this->video_note = $video_note;

        return $this;
    }

    /**
     * @return Voice
     */
    public function getVoice(): ?Voice
    {
        return $this->voice;
    }

    /**
     * @param Voice $voice
     *
     * @return $this
     */
    public function setVoice(?Voice $voice): static
    {
        $this->voice = $voice;

        return $this;
    }

    /**
     * @return Widget
     */
    public function getWidget(): ?Widget
    {
        return $this->widget;
    }

    /**
     * @param Widget $widget
     *
     * @return $this
     */
    public function setWidget(?Widget $widget): static
    {
        $this->widget = $widget;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption(?string $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities(): ?array
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities(?array $caption_entities): static
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia(): ?bool
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia(?bool $show_caption_above_media): static
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMediaSpoiler(): ?bool
    {
        return $this->has_media_spoiler;
    }

    /**
     * @param boolean $has_media_spoiler
     *
     * @return $this
     */
    public function setHasMediaSpoiler(?bool $has_media_spoiler): static
    {
        $this->has_media_spoiler = $has_media_spoiler;

        return $this;
    }

    /**
     * @return Checklist
     */
    public function getChecklist(): ?Checklist
    {
        return $this->checklist;
    }

    /**
     * @param Checklist $checklist
     *
     * @return $this
     */
    public function setChecklist(?Checklist $checklist): static
    {
        $this->checklist = $checklist;

        return $this;
    }

    /**
     * @return Contact
     */
    public function getContact(): ?Contact
    {
        return $this->contact;
    }

    /**
     * @param Contact $contact
     *
     * @return $this
     */
    public function setContact(?Contact $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return Dice
     */
    public function getDice(): ?Dice
    {
        return $this->dice;
    }

    /**
     * @param Dice $dice
     *
     * @return $this
     */
    public function setDice(?Dice $dice): static
    {
        $this->dice = $dice;

        return $this;
    }

    /**
     * @return Game
     */
    public function getGame(): ?Game
    {
        return $this->game;
    }

    /**
     * @param Game $game
     *
     * @return $this
     */
    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }

    /**
     * @return Poll
     */
    public function getPoll(): ?Poll
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll(?Poll $poll): static
    {
        $this->poll = $poll;

        return $this;
    }

    /**
     * @return Venue
     */
    public function getVenue(): ?Venue
    {
        return $this->venue;
    }

    /**
     * @param Venue $venue
     *
     * @return $this
     */
    public function setVenue(?Venue $venue): static
    {
        $this->venue = $venue;

        return $this;
    }

    /**
     * @return Location
     */
    public function getLocation(): ?Location
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation(?Location $location): static
    {
        $this->location = $location;

        return $this;
    }

    /**
     * @return User[]
     */
    public function getNewChatMembers(): ?array
    {
        return $this->new_chat_members;
    }

    /**
     * @param User[] $new_chat_members
     *
     * @return $this
     */
    public function setNewChatMembers(?array $new_chat_members): static
    {
        $this->new_chat_members = $new_chat_members;

        return $this;
    }

    /**
     * @return User
     */
    public function getLeftChatMember(): ?User
    {
        return $this->left_chat_member;
    }

    /**
     * @param User $left_chat_member
     *
     * @return $this
     */
    public function setLeftChatMember(?User $left_chat_member): static
    {
        $this->left_chat_member = $left_chat_member;

        return $this;
    }

    /**
     * @return ChatOwnerLeft
     */
    public function getChatOwnerLeft(): ?ChatOwnerLeft
    {
        return $this->chat_owner_left;
    }

    /**
     * @param ChatOwnerLeft $chat_owner_left
     *
     * @return $this
     */
    public function setChatOwnerLeft(?ChatOwnerLeft $chat_owner_left): static
    {
        $this->chat_owner_left = $chat_owner_left;

        return $this;
    }

    /**
     * @return ChatOwnerChanged
     */
    public function getChatOwnerChanged(): ?ChatOwnerChanged
    {
        return $this->chat_owner_changed;
    }

    /**
     * @param ChatOwnerChanged $chat_owner_changed
     *
     * @return $this
     */
    public function setChatOwnerChanged(?ChatOwnerChanged $chat_owner_changed): static
    {
        $this->chat_owner_changed = $chat_owner_changed;

        return $this;
    }

    /**
     * @return string
     */
    public function getNewChatTitle(): ?string
    {
        return $this->new_chat_title;
    }

    /**
     * @param string $new_chat_title
     *
     * @return $this
     */
    public function setNewChatTitle(?string $new_chat_title): static
    {
        $this->new_chat_title = $new_chat_title;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getNewChatPhoto(): ?array
    {
        return $this->new_chat_photo;
    }

    /**
     * @param PhotoSize[] $new_chat_photo
     *
     * @return $this
     */
    public function setNewChatPhoto(?array $new_chat_photo): static
    {
        $this->new_chat_photo = $new_chat_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isDeleteChatPhoto(): ?bool
    {
        return $this->delete_chat_photo;
    }

    /**
     * @param boolean $delete_chat_photo
     *
     * @return $this
     */
    public function setDeleteChatPhoto(?bool $delete_chat_photo): static
    {
        $this->delete_chat_photo = $delete_chat_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isGroupChatCreated(): ?bool
    {
        return $this->group_chat_created;
    }

    /**
     * @param boolean $group_chat_created
     *
     * @return $this
     */
    public function setGroupChatCreated(?bool $group_chat_created): static
    {
        $this->group_chat_created = $group_chat_created;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupergroupChatCreated(): ?bool
    {
        return $this->supergroup_chat_created;
    }

    /**
     * @param boolean $supergroup_chat_created
     *
     * @return $this
     */
    public function setSupergroupChatCreated(?bool $supergroup_chat_created): static
    {
        $this->supergroup_chat_created = $supergroup_chat_created;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChannelChatCreated(): ?bool
    {
        return $this->channel_chat_created;
    }

    /**
     * @param boolean $channel_chat_created
     *
     * @return $this
     */
    public function setChannelChatCreated(?bool $channel_chat_created): static
    {
        $this->channel_chat_created = $channel_chat_created;

        return $this;
    }

    /**
     * @return MessageAutoDeleteTimerChanged
     */
    public function getMessageAutoDeleteTimerChanged(): ?MessageAutoDeleteTimerChanged
    {
        return $this->message_auto_delete_timer_changed;
    }

    /**
     * @param MessageAutoDeleteTimerChanged $message_auto_delete_timer_changed
     *
     * @return $this
     */
    public function setMessageAutoDeleteTimerChanged(
        ?MessageAutoDeleteTimerChanged $message_auto_delete_timer_changed
    ): static {
        $this->message_auto_delete_timer_changed = $message_auto_delete_timer_changed;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMigrateToChatId(): ?int
    {
        return $this->migrate_to_chat_id;
    }

    /**
     * @param integer $migrate_to_chat_id
     *
     * @return $this
     */
    public function setMigrateToChatId(?int $migrate_to_chat_id): static
    {
        $this->migrate_to_chat_id = $migrate_to_chat_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMigrateFromChatId(): ?int
    {
        return $this->migrate_from_chat_id;
    }

    /**
     * @param integer $migrate_from_chat_id
     *
     * @return $this
     */
    public function setMigrateFromChatId(?int $migrate_from_chat_id): static
    {
        $this->migrate_from_chat_id = $migrate_from_chat_id;

        return $this;
    }

    /**
     * @return MaybeInaccessibleMessage
     */
    public function getPinnedMessage(): MaybeInaccessibleMessage|stdClass|null
    {
        return $this->pinned_message;
    }

    /**
     * @param MaybeInaccessibleMessage $pinned_message
     *
     * @return $this
     */
    public function setPinnedMessage(MaybeInaccessibleMessage|stdClass|null $pinned_message): static
    {
        $this->pinned_message = $pinned_message;

        return $this;
    }

    /**
     * @return Invoice
     */
    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    /**
     * @param Invoice $invoice
     *
     * @return $this
     */
    public function setInvoice(?Invoice $invoice): static
    {
        $this->invoice = $invoice;

        return $this;
    }

    /**
     * @return SuccessfulPayment
     */
    public function getSuccessfulPayment(): ?SuccessfulPayment
    {
        return $this->successful_payment;
    }

    /**
     * @param SuccessfulPayment $successful_payment
     *
     * @return $this
     */
    public function setSuccessfulPayment(?SuccessfulPayment $successful_payment): static
    {
        $this->successful_payment = $successful_payment;

        return $this;
    }

    /**
     * @return RefundedPayment
     */
    public function getRefundedPayment(): ?RefundedPayment
    {
        return $this->refunded_payment;
    }

    /**
     * @param RefundedPayment $refunded_payment
     *
     * @return $this
     */
    public function setRefundedPayment(?RefundedPayment $refunded_payment): static
    {
        $this->refunded_payment = $refunded_payment;

        return $this;
    }

    /**
     * @return UsersShared
     */
    public function getUsersShared(): ?UsersShared
    {
        return $this->users_shared;
    }

    /**
     * @param UsersShared $users_shared
     *
     * @return $this
     */
    public function setUsersShared(?UsersShared $users_shared): static
    {
        $this->users_shared = $users_shared;

        return $this;
    }

    /**
     * @return ChatShared
     */
    public function getChatShared(): ?ChatShared
    {
        return $this->chat_shared;
    }

    /**
     * @param ChatShared $chat_shared
     *
     * @return $this
     */
    public function setChatShared(?ChatShared $chat_shared): static
    {
        $this->chat_shared = $chat_shared;

        return $this;
    }

    /**
     * @return GiftInfo
     */
    public function getGift(): ?GiftInfo
    {
        return $this->gift;
    }

    /**
     * @param GiftInfo $gift
     *
     * @return $this
     */
    public function setGift(?GiftInfo $gift): static
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return UniqueGiftInfo
     */
    public function getUniqueGift(): ?UniqueGiftInfo
    {
        return $this->unique_gift;
    }

    /**
     * @param UniqueGiftInfo $unique_gift
     *
     * @return $this
     */
    public function setUniqueGift(?UniqueGiftInfo $unique_gift): static
    {
        $this->unique_gift = $unique_gift;

        return $this;
    }

    /**
     * @return GiftInfo
     */
    public function getGiftUpgradeSent(): ?GiftInfo
    {
        return $this->gift_upgrade_sent;
    }

    /**
     * @param GiftInfo $gift_upgrade_sent
     *
     * @return $this
     */
    public function setGiftUpgradeSent(?GiftInfo $gift_upgrade_sent): static
    {
        $this->gift_upgrade_sent = $gift_upgrade_sent;

        return $this;
    }

    /**
     * @return string
     */
    public function getConnectedWebsite(): ?string
    {
        return $this->connected_website;
    }

    /**
     * @param string $connected_website
     *
     * @return $this
     */
    public function setConnectedWebsite(?string $connected_website): static
    {
        $this->connected_website = $connected_website;

        return $this;
    }

    /**
     * @return WriteAccessAllowed
     */
    public function getWriteAccessAllowed(): ?WriteAccessAllowed
    {
        return $this->write_access_allowed;
    }

    /**
     * @param WriteAccessAllowed $write_access_allowed
     *
     * @return $this
     */
    public function setWriteAccessAllowed(?WriteAccessAllowed $write_access_allowed): static
    {
        $this->write_access_allowed = $write_access_allowed;

        return $this;
    }

    /**
     * @return PassportData
     */
    public function getPassportData(): ?PassportData
    {
        return $this->passport_data;
    }

    /**
     * @param PassportData $passport_data
     *
     * @return $this
     */
    public function setPassportData(?PassportData $passport_data): static
    {
        $this->passport_data = $passport_data;

        return $this;
    }

    /**
     * @return ProximityAlertTriggered
     */
    public function getProximityAlertTriggered(): ?ProximityAlertTriggered
    {
        return $this->proximity_alert_triggered;
    }

    /**
     * @param ProximityAlertTriggered $proximity_alert_triggered
     *
     * @return $this
     */
    public function setProximityAlertTriggered(?ProximityAlertTriggered $proximity_alert_triggered): static
    {
        $this->proximity_alert_triggered = $proximity_alert_triggered;

        return $this;
    }

    /**
     * @return ChatBoostAdded
     */
    public function getBoostAdded(): ?ChatBoostAdded
    {
        return $this->boost_added;
    }

    /**
     * @param ChatBoostAdded $boost_added
     *
     * @return $this
     */
    public function setBoostAdded(?ChatBoostAdded $boost_added): static
    {
        $this->boost_added = $boost_added;

        return $this;
    }

    /**
     * @return ChatBackground
     */
    public function getChatBackgroundSet(): ?ChatBackground
    {
        return $this->chat_background_set;
    }

    /**
     * @param ChatBackground $chat_background_set
     *
     * @return $this
     */
    public function setChatBackgroundSet(?ChatBackground $chat_background_set): static
    {
        $this->chat_background_set = $chat_background_set;

        return $this;
    }

    /**
     * @return ChecklistTasksDone
     */
    public function getChecklistTasksDone(): ?ChecklistTasksDone
    {
        return $this->checklist_tasks_done;
    }

    /**
     * @param ChecklistTasksDone $checklist_tasks_done
     *
     * @return $this
     */
    public function setChecklistTasksDone(?ChecklistTasksDone $checklist_tasks_done): static
    {
        $this->checklist_tasks_done = $checklist_tasks_done;

        return $this;
    }

    /**
     * @return ChecklistTasksAdded
     */
    public function getChecklistTasksAdded(): ?ChecklistTasksAdded
    {
        return $this->checklist_tasks_added;
    }

    /**
     * @param ChecklistTasksAdded $checklist_tasks_added
     *
     * @return $this
     */
    public function setChecklistTasksAdded(?ChecklistTasksAdded $checklist_tasks_added): static
    {
        $this->checklist_tasks_added = $checklist_tasks_added;

        return $this;
    }

    /**
     * @return CommunityChatAdded
     */
    public function getCommunityChatAdded(): ?CommunityChatAdded
    {
        return $this->community_chat_added;
    }

    /**
     * @param CommunityChatAdded $community_chat_added
     *
     * @return $this
     */
    public function setCommunityChatAdded(?CommunityChatAdded $community_chat_added): static
    {
        $this->community_chat_added = $community_chat_added;

        return $this;
    }

    /**
     * @return CommunityChatJoined
     */
    public function getCommunityChatJoined(): ?CommunityChatJoined
    {
        return $this->community_chat_joined;
    }

    /**
     * @param CommunityChatJoined $community_chat_joined
     *
     * @return $this
     */
    public function setCommunityChatJoined(?CommunityChatJoined $community_chat_joined): static
    {
        $this->community_chat_joined = $community_chat_joined;

        return $this;
    }

    /**
     * @return CommunityChatRemoved
     */
    public function getCommunityChatRemoved(): ?CommunityChatRemoved
    {
        return $this->community_chat_removed;
    }

    /**
     * @param CommunityChatRemoved $community_chat_removed
     *
     * @return $this
     */
    public function setCommunityChatRemoved(?CommunityChatRemoved $community_chat_removed): static
    {
        $this->community_chat_removed = $community_chat_removed;

        return $this;
    }

    /**
     * @return DirectMessagePriceChanged
     */
    public function getDirectMessagePriceChanged(): ?DirectMessagePriceChanged
    {
        return $this->direct_message_price_changed;
    }

    /**
     * @param DirectMessagePriceChanged $direct_message_price_changed
     *
     * @return $this
     */
    public function setDirectMessagePriceChanged(?DirectMessagePriceChanged $direct_message_price_changed): static
    {
        $this->direct_message_price_changed = $direct_message_price_changed;

        return $this;
    }

    /**
     * @return ForumTopicCreated
     */
    public function getForumTopicCreated(): ?ForumTopicCreated
    {
        return $this->forum_topic_created;
    }

    /**
     * @param ForumTopicCreated $forum_topic_created
     *
     * @return $this
     */
    public function setForumTopicCreated(?ForumTopicCreated $forum_topic_created): static
    {
        $this->forum_topic_created = $forum_topic_created;

        return $this;
    }

    /**
     * @return ForumTopicEdited
     */
    public function getForumTopicEdited(): ?ForumTopicEdited
    {
        return $this->forum_topic_edited;
    }

    /**
     * @param ForumTopicEdited $forum_topic_edited
     *
     * @return $this
     */
    public function setForumTopicEdited(?ForumTopicEdited $forum_topic_edited): static
    {
        $this->forum_topic_edited = $forum_topic_edited;

        return $this;
    }

    /**
     * @return ForumTopicClosed
     */
    public function getForumTopicClosed(): ?ForumTopicClosed
    {
        return $this->forum_topic_closed;
    }

    /**
     * @param ForumTopicClosed $forum_topic_closed
     *
     * @return $this
     */
    public function setForumTopicClosed(?ForumTopicClosed $forum_topic_closed): static
    {
        $this->forum_topic_closed = $forum_topic_closed;

        return $this;
    }

    /**
     * @return ForumTopicReopened
     */
    public function getForumTopicReopened(): ?ForumTopicReopened
    {
        return $this->forum_topic_reopened;
    }

    /**
     * @param ForumTopicReopened $forum_topic_reopened
     *
     * @return $this
     */
    public function setForumTopicReopened(?ForumTopicReopened $forum_topic_reopened): static
    {
        $this->forum_topic_reopened = $forum_topic_reopened;

        return $this;
    }

    /**
     * @return GeneralForumTopicHidden
     */
    public function getGeneralForumTopicHidden(): ?GeneralForumTopicHidden
    {
        return $this->general_forum_topic_hidden;
    }

    /**
     * @param GeneralForumTopicHidden $general_forum_topic_hidden
     *
     * @return $this
     */
    public function setGeneralForumTopicHidden(?GeneralForumTopicHidden $general_forum_topic_hidden): static
    {
        $this->general_forum_topic_hidden = $general_forum_topic_hidden;

        return $this;
    }

    /**
     * @return GeneralForumTopicUnhidden
     */
    public function getGeneralForumTopicUnhidden(): ?GeneralForumTopicUnhidden
    {
        return $this->general_forum_topic_unhidden;
    }

    /**
     * @param GeneralForumTopicUnhidden $general_forum_topic_unhidden
     *
     * @return $this
     */
    public function setGeneralForumTopicUnhidden(?GeneralForumTopicUnhidden $general_forum_topic_unhidden): static
    {
        $this->general_forum_topic_unhidden = $general_forum_topic_unhidden;

        return $this;
    }

    /**
     * @return GiveawayCreated
     */
    public function getGiveawayCreated(): ?GiveawayCreated
    {
        return $this->giveaway_created;
    }

    /**
     * @param GiveawayCreated $giveaway_created
     *
     * @return $this
     */
    public function setGiveawayCreated(?GiveawayCreated $giveaway_created): static
    {
        $this->giveaway_created = $giveaway_created;

        return $this;
    }

    /**
     * @return Giveaway
     */
    public function getGiveaway(): ?Giveaway
    {
        return $this->giveaway;
    }

    /**
     * @param Giveaway $giveaway
     *
     * @return $this
     */
    public function setGiveaway(?Giveaway $giveaway): static
    {
        $this->giveaway = $giveaway;

        return $this;
    }

    /**
     * @return GiveawayWinners
     */
    public function getGiveawayWinners(): ?GiveawayWinners
    {
        return $this->giveaway_winners;
    }

    /**
     * @param GiveawayWinners $giveaway_winners
     *
     * @return $this
     */
    public function setGiveawayWinners(?GiveawayWinners $giveaway_winners): static
    {
        $this->giveaway_winners = $giveaway_winners;

        return $this;
    }

    /**
     * @return GiveawayCompleted
     */
    public function getGiveawayCompleted(): ?GiveawayCompleted
    {
        return $this->giveaway_completed;
    }

    /**
     * @param GiveawayCompleted $giveaway_completed
     *
     * @return $this
     */
    public function setGiveawayCompleted(?GiveawayCompleted $giveaway_completed): static
    {
        $this->giveaway_completed = $giveaway_completed;

        return $this;
    }

    /**
     * @return ManagedBotCreated
     */
    public function getManagedBotCreated(): ?ManagedBotCreated
    {
        return $this->managed_bot_created;
    }

    /**
     * @param ManagedBotCreated $managed_bot_created
     *
     * @return $this
     */
    public function setManagedBotCreated(?ManagedBotCreated $managed_bot_created): static
    {
        $this->managed_bot_created = $managed_bot_created;

        return $this;
    }

    /**
     * @return PaidMessagePriceChanged
     */
    public function getPaidMessagePriceChanged(): ?PaidMessagePriceChanged
    {
        return $this->paid_message_price_changed;
    }

    /**
     * @param PaidMessagePriceChanged $paid_message_price_changed
     *
     * @return $this
     */
    public function setPaidMessagePriceChanged(?PaidMessagePriceChanged $paid_message_price_changed): static
    {
        $this->paid_message_price_changed = $paid_message_price_changed;

        return $this;
    }

    /**
     * @return PaidMessagesWaived
     */
    public function getPaidMessagesWaived(): ?PaidMessagesWaived
    {
        return $this->paid_messages_waived;
    }

    /**
     * @param PaidMessagesWaived $paid_messages_waived
     *
     * @return $this
     */
    public function setPaidMessagesWaived(?PaidMessagesWaived $paid_messages_waived): static
    {
        $this->paid_messages_waived = $paid_messages_waived;

        return $this;
    }

    /**
     * @return PollOptionAdded
     */
    public function getPollOptionAdded(): ?PollOptionAdded
    {
        return $this->poll_option_added;
    }

    /**
     * @param PollOptionAdded $poll_option_added
     *
     * @return $this
     */
    public function setPollOptionAdded(?PollOptionAdded $poll_option_added): static
    {
        $this->poll_option_added = $poll_option_added;

        return $this;
    }

    /**
     * @return PollOptionDeleted
     */
    public function getPollOptionDeleted(): ?PollOptionDeleted
    {
        return $this->poll_option_deleted;
    }

    /**
     * @param PollOptionDeleted $poll_option_deleted
     *
     * @return $this
     */
    public function setPollOptionDeleted(?PollOptionDeleted $poll_option_deleted): static
    {
        $this->poll_option_deleted = $poll_option_deleted;

        return $this;
    }

    /**
     * @return SuggestedPostApproved
     */
    public function getSuggestedPostApproved(): ?SuggestedPostApproved
    {
        return $this->suggested_post_approved;
    }

    /**
     * @param SuggestedPostApproved $suggested_post_approved
     *
     * @return $this
     */
    public function setSuggestedPostApproved(?SuggestedPostApproved $suggested_post_approved): static
    {
        $this->suggested_post_approved = $suggested_post_approved;

        return $this;
    }

    /**
     * @return SuggestedPostApprovalFailed
     */
    public function getSuggestedPostApprovalFailed(): ?SuggestedPostApprovalFailed
    {
        return $this->suggested_post_approval_failed;
    }

    /**
     * @param SuggestedPostApprovalFailed $suggested_post_approval_failed
     *
     * @return $this
     */
    public function setSuggestedPostApprovalFailed(?SuggestedPostApprovalFailed $suggested_post_approval_failed): static
    {
        $this->suggested_post_approval_failed = $suggested_post_approval_failed;

        return $this;
    }

    /**
     * @return SuggestedPostDeclined
     */
    public function getSuggestedPostDeclined(): ?SuggestedPostDeclined
    {
        return $this->suggested_post_declined;
    }

    /**
     * @param SuggestedPostDeclined $suggested_post_declined
     *
     * @return $this
     */
    public function setSuggestedPostDeclined(?SuggestedPostDeclined $suggested_post_declined): static
    {
        $this->suggested_post_declined = $suggested_post_declined;

        return $this;
    }

    /**
     * @return SuggestedPostPaid
     */
    public function getSuggestedPostPaid(): ?SuggestedPostPaid
    {
        return $this->suggested_post_paid;
    }

    /**
     * @param SuggestedPostPaid $suggested_post_paid
     *
     * @return $this
     */
    public function setSuggestedPostPaid(?SuggestedPostPaid $suggested_post_paid): static
    {
        $this->suggested_post_paid = $suggested_post_paid;

        return $this;
    }

    /**
     * @return SuggestedPostRefunded
     */
    public function getSuggestedPostRefunded(): ?SuggestedPostRefunded
    {
        return $this->suggested_post_refunded;
    }

    /**
     * @param SuggestedPostRefunded $suggested_post_refunded
     *
     * @return $this
     */
    public function setSuggestedPostRefunded(?SuggestedPostRefunded $suggested_post_refunded): static
    {
        $this->suggested_post_refunded = $suggested_post_refunded;

        return $this;
    }

    /**
     * @return TonWalletTransfer
     */
    public function getTonWalletTransfer(): ?TonWalletTransfer
    {
        return $this->ton_wallet_transfer;
    }

    /**
     * @param TonWalletTransfer $ton_wallet_transfer
     *
     * @return $this
     */
    public function setTonWalletTransfer(?TonWalletTransfer $ton_wallet_transfer): static
    {
        $this->ton_wallet_transfer = $ton_wallet_transfer;

        return $this;
    }

    /**
     * @return VideoChatScheduled
     */
    public function getVideoChatScheduled(): ?VideoChatScheduled
    {
        return $this->video_chat_scheduled;
    }

    /**
     * @param VideoChatScheduled $video_chat_scheduled
     *
     * @return $this
     */
    public function setVideoChatScheduled(?VideoChatScheduled $video_chat_scheduled): static
    {
        $this->video_chat_scheduled = $video_chat_scheduled;

        return $this;
    }

    /**
     * @return VideoChatStarted
     */
    public function getVideoChatStarted(): ?VideoChatStarted
    {
        return $this->video_chat_started;
    }

    /**
     * @param VideoChatStarted $video_chat_started
     *
     * @return $this
     */
    public function setVideoChatStarted(?VideoChatStarted $video_chat_started): static
    {
        $this->video_chat_started = $video_chat_started;

        return $this;
    }

    /**
     * @return VideoChatEnded
     */
    public function getVideoChatEnded(): ?VideoChatEnded
    {
        return $this->video_chat_ended;
    }

    /**
     * @param VideoChatEnded $video_chat_ended
     *
     * @return $this
     */
    public function setVideoChatEnded(?VideoChatEnded $video_chat_ended): static
    {
        $this->video_chat_ended = $video_chat_ended;

        return $this;
    }

    /**
     * @return VideoChatParticipantsInvited
     */
    public function getVideoChatParticipantsInvited(): ?VideoChatParticipantsInvited
    {
        return $this->video_chat_participants_invited;
    }

    /**
     * @param VideoChatParticipantsInvited $video_chat_participants_invited
     *
     * @return $this
     */
    public function setVideoChatParticipantsInvited(
        ?VideoChatParticipantsInvited $video_chat_participants_invited
    ): static {
        $this->video_chat_participants_invited = $video_chat_participants_invited;

        return $this;
    }

    /**
     * @return WebAppData
     */
    public function getWebAppData(): ?WebAppData
    {
        return $this->web_app_data;
    }

    /**
     * @param WebAppData $web_app_data
     *
     * @return $this
     */
    public function setWebAppData(?WebAppData $web_app_data): static
    {
        $this->web_app_data = $web_app_data;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup(): ?InlineKeyboardMarkup
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup(?InlineKeyboardMarkup $reply_markup): static
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * Alias of isIsTopicMessage()
     *
     * @return boolean
     */
    public function isTopicMessage(): ?bool
    {
        return $this->is_topic_message;
    }

    /**
     * Alias of isIsAutomaticForward()
     *
     * @return boolean
     */
    public function isAutomaticForward(): ?bool
    {
        return $this->is_automatic_forward;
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
     * Alias of isIsFromOffline()
     *
     * @return boolean
     */
    public function isFromOffline(): ?bool
    {
        return $this->is_from_offline;
    }

    /**
     * Alias of isIsPaidPost()
     *
     * @return boolean
     */
    public function isPaidPost(): ?bool
    {
        return $this->is_paid_post;
    }

    /**
     * Alias of isHasMediaSpoiler()
     *
     * @return boolean
     */
    public function hasMediaSpoiler(): ?bool
    {
        return $this->has_media_spoiler;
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
        $this->checkVarAndSet('message_id');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('chat', false, Chat::class);

        $this->checkVarAndSet('message_thread_id', true);
        $this->checkVarAndSet('direct_messages_topic', true, DirectMessagesTopic::class);
        $this->checkVarAndSet('from', true, User::class);
        $this->checkVarAndSet('sender_chat', true, Chat::class);
        $this->checkVarAndSet('sender_boost_count', true);
        $this->checkVarAndSet('sender_business_bot', true, User::class);
        $this->checkVarAndSet('sender_tag', true);
        $this->checkVarAndSet('receiver_user', true, User::class);
        $this->checkVarAndSet('ephemeral_message_id', true);
        $this->checkVarAndSet('guest_query_id', true);
        $this->checkVarAndSet('business_connection_id', true);
        $this->checkVarAndSet('forward_origin', true, MessageOrigin::class);
        $this->checkVarAndSet('is_topic_message', true);
        $this->checkVarAndSet('is_automatic_forward', true);
        $this->checkVarAndSet('reply_to_message', true, Message::class);
        $this->checkVarAndSet('external_reply', true, ExternalReplyInfo::class);
        $this->checkVarAndSet('quote', true, TextQuote::class);
        $this->checkVarAndSet('reply_to_story', true, Story::class);
        $this->checkVarAndSet('reply_to_checklist_task_id', true);
        $this->checkVarAndSet('reply_to_poll_option_id', true);
        $this->checkVarAndSet('via_bot', true, User::class);
        $this->checkVarAndSet('guest_bot_caller_user', true, User::class);
        $this->checkVarAndSet('guest_bot_caller_chat', true, Chat::class);
        $this->checkVarAndSet('edit_date', true);
        $this->checkVarAndSet('has_protected_content', true);
        $this->checkVarAndSet('is_from_offline', true);
        $this->checkVarAndSet('is_paid_post', true);
        $this->checkVarAndSet('media_group_id', true);
        $this->checkVarAndSet('author_signature', true);
        $this->checkVarAndSet('paid_star_count', true);
        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarAndSet('link_preview_options', true, LinkPreviewOptions::class);
        $this->checkVarAndSet('suggested_post_info', true, SuggestedPostInfo::class);
        $this->checkVarAndSet('effect_id', true);
        $this->checkVarAndSet('rich_message', true, RichMessage::class);
        $this->checkVarAndSet('animation', true, Animation::class);
        $this->checkVarAndSet('audio', true, Audio::class);
        $this->checkVarAndSet('document', true, Document::class);
        $this->checkVarAndSet('live_photo', true, LivePhoto::class);
        $this->checkVarAndSet('paid_media', true, PaidMediaInfo::class);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
        $this->checkVarAndSet('sticker', true, Sticker::class);
        $this->checkVarAndSet('story', true, Story::class);
        $this->checkVarAndSet('video', true, Video::class);
        $this->checkVarAndSet('video_note', true, VideoNote::class);
        $this->checkVarAndSet('voice', true, Voice::class);
        $this->checkVarAndSet('widget', true, Widget::class);
        $this->checkVarAndSet('caption', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('has_media_spoiler', true);
        $this->checkVarAndSet('checklist', true, Checklist::class);
        $this->checkVarAndSet('contact', true, Contact::class);
        $this->checkVarAndSet('dice', true, Dice::class);
        $this->checkVarAndSet('game', true, Game::class);
        $this->checkVarAndSet('poll', true, Poll::class);
        $this->checkVarAndSet('venue', true, Venue::class);
        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarArrayAndSet('new_chat_members', true, User::class);
        $this->checkVarAndSet('left_chat_member', true, User::class);
        $this->checkVarAndSet('chat_owner_left', true, ChatOwnerLeft::class);
        $this->checkVarAndSet('chat_owner_changed', true, ChatOwnerChanged::class);
        $this->checkVarAndSet('new_chat_title', true);
        $this->checkVarArrayAndSet('new_chat_photo', true, PhotoSize::class);
        $this->checkVarAndSet('delete_chat_photo', true);
        $this->checkVarAndSet('group_chat_created', true);
        $this->checkVarAndSet('supergroup_chat_created', true);
        $this->checkVarAndSet('channel_chat_created', true);
        $this->checkVarAndSet('message_auto_delete_timer_changed', true, MessageAutoDeleteTimerChanged::class);
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('migrate_from_chat_id', true);
        $this->checkVarAndSet('pinned_message', true, MaybeInaccessibleMessage::class);
        $this->checkVarAndSet('invoice', true, Invoice::class);
        $this->checkVarAndSet('successful_payment', true, SuccessfulPayment::class);
        $this->checkVarAndSet('refunded_payment', true, RefundedPayment::class);
        $this->checkVarAndSet('users_shared', true, UsersShared::class);
        $this->checkVarAndSet('chat_shared', true, ChatShared::class);
        $this->checkVarAndSet('gift', true, GiftInfo::class);
        $this->checkVarAndSet('unique_gift', true, UniqueGiftInfo::class);
        $this->checkVarAndSet('gift_upgrade_sent', true, GiftInfo::class);
        $this->checkVarAndSet('connected_website', true);
        $this->checkVarAndSet('write_access_allowed', true, WriteAccessAllowed::class);
        $this->checkVarAndSet('passport_data', true, PassportData::class);
        $this->checkVarAndSet('proximity_alert_triggered', true, ProximityAlertTriggered::class);
        $this->checkVarAndSet('boost_added', true, ChatBoostAdded::class);
        $this->checkVarAndSet('chat_background_set', true, ChatBackground::class);
        $this->checkVarAndSet('checklist_tasks_done', true, ChecklistTasksDone::class);
        $this->checkVarAndSet('checklist_tasks_added', true, ChecklistTasksAdded::class);
        $this->checkVarAndSet('community_chat_added', true, CommunityChatAdded::class);
        $this->checkVarAndSet('community_chat_joined', true, CommunityChatJoined::class);
        $this->checkVarAndSet('community_chat_removed', true, CommunityChatRemoved::class);
        $this->checkVarAndSet('direct_message_price_changed', true, DirectMessagePriceChanged::class);
        $this->checkVarAndSet('forum_topic_created', true, ForumTopicCreated::class);
        $this->checkVarAndSet('forum_topic_edited', true, ForumTopicEdited::class);
        $this->checkVarAndSet('forum_topic_closed', true, ForumTopicClosed::class);
        $this->checkVarAndSet('forum_topic_reopened', true, ForumTopicReopened::class);
        $this->checkVarAndSet('general_forum_topic_hidden', true, GeneralForumTopicHidden::class);
        $this->checkVarAndSet('general_forum_topic_unhidden', true, GeneralForumTopicUnhidden::class);
        $this->checkVarAndSet('giveaway_created', true, GiveawayCreated::class);
        $this->checkVarAndSet('giveaway', true, Giveaway::class);
        $this->checkVarAndSet('giveaway_winners', true, GiveawayWinners::class);
        $this->checkVarAndSet('giveaway_completed', true, GiveawayCompleted::class);
        $this->checkVarAndSet('managed_bot_created', true, ManagedBotCreated::class);
        $this->checkVarAndSet('paid_message_price_changed', true, PaidMessagePriceChanged::class);
        $this->checkVarAndSet('paid_messages_waived', true, PaidMessagesWaived::class);
        $this->checkVarAndSet('poll_option_added', true, PollOptionAdded::class);
        $this->checkVarAndSet('poll_option_deleted', true, PollOptionDeleted::class);
        $this->checkVarAndSet('suggested_post_approved', true, SuggestedPostApproved::class);
        $this->checkVarAndSet('suggested_post_approval_failed', true, SuggestedPostApprovalFailed::class);
        $this->checkVarAndSet('suggested_post_declined', true, SuggestedPostDeclined::class);
        $this->checkVarAndSet('suggested_post_paid', true, SuggestedPostPaid::class);
        $this->checkVarAndSet('suggested_post_refunded', true, SuggestedPostRefunded::class);
        $this->checkVarAndSet('ton_wallet_transfer', true, TonWalletTransfer::class);
        $this->checkVarAndSet('video_chat_scheduled', true, VideoChatScheduled::class);
        $this->checkVarAndSet('video_chat_started', true, VideoChatStarted::class);
        $this->checkVarAndSet('video_chat_ended', true, VideoChatEnded::class);
        $this->checkVarAndSet('video_chat_participants_invited', true, VideoChatParticipantsInvited::class);
        $this->checkVarAndSet('web_app_data', true, WebAppData::class);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
    }
}
