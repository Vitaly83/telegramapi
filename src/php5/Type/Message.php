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
    protected $message_id;

    /**
     * Optional. Unique identifier of a message thread or forum topic to which the message belongs; for supergroups and
     * private chats only
     *
     * @var integer
     */
    protected $message_thread_id;

    /**
     * Optional. Information about the direct messages chat topic that contains the message
     *
     * @var DirectMessagesTopic
     */
    protected $direct_messages_topic;

    /**
     * Optional. Sender of the message; may be empty for messages sent to channels. For backward compatibility, if the
     * message was sent on behalf of a chat, the field contains a fake sender user in non-channel chats.
     *
     * @var User
     */
    protected $from;

    /**
     * Optional. Sender of the message when sent on behalf of a chat. For example, the supergroup itself for messages
     * sent by its anonymous administrators or a linked channel for messages automatically forwarded to the channel's
     * discussion group. For backward compatibility, if the message was sent on behalf of a chat, the field from
     * contains a fake sender user in non-channel chats.
     *
     * @var Chat
     */
    protected $sender_chat;

    /**
     * Optional. If the sender of the message boosted the chat, the number of boosts added by the user
     *
     * @var integer
     */
    protected $sender_boost_count;

    /**
     * Optional. The bot that actually sent the message on behalf of the business account. Available only for outgoing
     * messages sent on behalf of the connected business account.
     *
     * @var User
     */
    protected $sender_business_bot;

    /**
     * Optional. Tag or custom title of the sender of the message; for supergroups only
     *
     * @var string
     */
    protected $sender_tag;

    /**
     * Optional. For ephemeral messages, the user who received the message
     *
     * @var User
     */
    protected $receiver_user;

    /**
     * Optional. For ephemeral messages, identifier of the ephemeral message inside this chat. The identifier may be
     * reused for another ephemeral message after the message is deleted or expires.
     *
     * @var integer
     */
    protected $ephemeral_message_id;

    /**
     * Date the message was sent in Unix time. It is always a positive number, representing a valid date.
     *
     * @var integer
     */
    protected $date;

    /**
     * Optional. The unique identifier for the guest query. Use this identifier with the method answerGuestQuery to send
     * a response message. If non-empty, the message belongs to the chat where the guest bot was summoned, which may not
     * coincide with other existing bot chats sharing the same identifier.
     *
     * @var string
     */
    protected $guest_query_id;

    /**
     * Optional. Unique identifier of the business connection from which the message was received. If non-empty, the
     * message belongs to a chat of the corresponding business account that is independent from any potential bot chat
     * which might share the same identifier.
     *
     * @var string
     */
    protected $business_connection_id;

    /**
     * Chat the message belongs to
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Optional. Information about the original message for forwarded messages
     *
     * @var MessageOrigin
     */
    protected $forward_origin;

    /**
     * Optional. True, if the message is sent to a topic in a forum supergroup or a private chat with the bot
     *
     * @var boolean
     */
    protected $is_topic_message;

    /**
     * Optional. True, if the message is a channel post that was automatically forwarded to the connected discussion
     * group
     *
     * @var boolean
     */
    protected $is_automatic_forward;

    /**
     * Optional. For replies in the same chat and message thread, the original message. Note that the Message object in
     * this field will not contain further reply_to_message fields even if it itself is a reply. If the message is a
     * reply to an ephemeral message, then this field may be omitted.
     *
     * @var Message
     */
    protected $reply_to_message;

    /**
     * Optional. Information about the message that is being replied to, which may come from another chat or forum topic
     *
     * @var ExternalReplyInfo
     */
    protected $external_reply;

    /**
     * Optional. For replies that quote part of the original message, the quoted part of the message
     *
     * @var TextQuote
     */
    protected $quote;

    /**
     * Optional. For replies to a story, the original story
     *
     * @var Story
     */
    protected $reply_to_story;

    /**
     * Optional. Identifier of the specific checklist task that is being replied to
     *
     * @var integer
     */
    protected $reply_to_checklist_task_id;

    /**
     * Optional. Persistent identifier of the specific poll option that is being replied to
     *
     * @var string
     */
    protected $reply_to_poll_option_id;

    /**
     * Optional. Bot through which the message was sent
     *
     * @var User
     */
    protected $via_bot;

    /**
     * Optional. For a message sent by a guest bot, this is the user whose original message triggered the bot's response
     *
     * @var User
     */
    protected $guest_bot_caller_user;

    /**
     * Optional. For a message sent by a guest bot, this is the chat whose original message triggered the bot's response
     *
     * @var Chat
     */
    protected $guest_bot_caller_chat;

    /**
     * Optional. Date the message was last edited in Unix time
     *
     * @var integer
     */
    protected $edit_date;

    /**
     * Optional. True, if the message can't be forwarded
     *
     * @var boolean
     */
    protected $has_protected_content;

    /**
     * Optional. True, if the message was sent by an implicit action, for example, as an away or a greeting business
     * message, or as a scheduled message
     *
     * @var boolean
     */
    protected $is_from_offline;

    /**
     * Optional. True, if the message is a paid post. Note that such posts must not be deleted for 24 hours to receive
     * the payment and can't be edited.
     *
     * @var boolean
     */
    protected $is_paid_post;

    /**
     * Optional. The unique identifier inside this chat of a media message group this message belongs to
     *
     * @var string
     */
    protected $media_group_id;

    /**
     * Optional. Signature of the post author for messages in channels, or the custom title of an anonymous group
     * administrator
     *
     * @var string
     */
    protected $author_signature;

    /**
     * Optional. The number of Telegram Stars that were paid by the sender of the message to send it
     *
     * @var integer
     */
    protected $paid_star_count;

    /**
     * Optional. For text messages, the actual UTF-8 text of the message
     *
     * @var string
     */
    protected $text;

    /**
     * Optional. For text messages, special entities like usernames, URLs, bot commands, etc. that appear in the text
     *
     * @var MessageEntity[]
     */
    protected $entities;

    /**
     * Optional. Options used for link preview generation for the message, if it is a text message and link preview
     * options were changed
     *
     * @var LinkPreviewOptions
     */
    protected $link_preview_options;

    /**
     * Optional. Information about suggested post parameters if the message is a suggested post in a channel direct
     * messages chat. If the message is an approved or declined suggested post, then it can't be edited.
     *
     * @var SuggestedPostInfo
     */
    protected $suggested_post_info;

    /**
     * Optional. Unique identifier of the message effect added to the message
     *
     * @var string
     */
    protected $effect_id;

    /**
     * Optional. Message is a rich formatted message
     *
     * @var RichMessage
     */
    protected $rich_message;

    /**
     * Optional. Message is an animation, information about the animation. For backward compatibility, when this field
     * is set, the document field will also be set.
     *
     * @var Animation
     */
    protected $animation;

    /**
     * Optional. Message is an audio file, information about the file
     *
     * @var Audio
     */
    protected $audio;

    /**
     * Optional. Message is a general file, information about the file
     *
     * @var Document
     */
    protected $document;

    /**
     * Optional. Message is a live photo, information about the live photo. For backward compatibility, when this field
     * is set, the photo field will also be set.
     *
     * @var LivePhoto
     */
    protected $live_photo;

    /**
     * Optional. Message contains paid media; information about the paid media
     *
     * @var PaidMediaInfo
     */
    protected $paid_media;

    /**
     * Optional. Message is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected $photo;

    /**
     * Optional. Message is a sticker, information about the sticker
     *
     * @var Sticker
     */
    protected $sticker;

    /**
     * Optional. Message is a forwarded story
     *
     * @var Story
     */
    protected $story;

    /**
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    protected $video;

    /**
     * Optional. Message is a video note, information about the video message
     *
     * @see https://telegram.org/blog/video-messages-and-telescope
     *
     * @var VideoNote
     */
    protected $video_note;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    protected $voice;

    /**
     * Optional. Message is an HTML widget, information about the widget
     *
     * @var Widget
     */
    protected $widget;

    /**
     * Optional. Caption for the animation, audio, document, live photo, paid media, photo, video, voice, or widget
     *
     * @var string
     */
    protected $caption;

    /**
     * Optional. For messages with a caption, special entities like usernames, URLs, bot commands, etc. that appear in
     * the caption
     *
     * @var MessageEntity[]
     */
    protected $caption_entities;

    /**
     * Optional. True, if the caption must be shown above the message media or the widget
     *
     * @var boolean
     */
    protected $show_caption_above_media;

    /**
     * Optional. True, if the message media is covered by a spoiler animation
     *
     * @var boolean
     */
    protected $has_media_spoiler;

    /**
     * Optional. Message is a checklist
     *
     * @var Checklist
     */
    protected $checklist;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected $contact;

    /**
     * Optional. Message is a dice with random value
     *
     * @var Dice
     */
    protected $dice;

    /**
     * Optional. Message is a game, information about the game. More about games »
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    protected $game;

    /**
     * Optional. Message is a native poll, information about the poll
     *
     * @var Poll
     */
    protected $poll;

    /**
     * Optional. Message is a venue, information about the venue. For backward compatibility, when this field is set,
     * the location field will also be set.
     *
     * @var Venue
     */
    protected $venue;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    protected $location;

    /**
     * Optional. New members that were added to the group or supergroup and information about them (the bot itself may
     * be one of these members)
     *
     * @var User[]
     */
    protected $new_chat_members;

    /**
     * Optional. A member was removed from the group, information about them (this member may be the bot itself)
     *
     * @var User
     */
    protected $left_chat_member;

    /**
     * Optional. Service message: chat owner has left
     *
     * @var ChatOwnerLeft
     */
    protected $chat_owner_left;

    /**
     * Optional. Service message: chat owner has changed
     *
     * @var ChatOwnerChanged
     */
    protected $chat_owner_changed;

    /**
     * Optional. A chat title was changed to this value
     *
     * @var string
     */
    protected $new_chat_title;

    /**
     * Optional. A chat photo was change to this value
     *
     * @var PhotoSize[]
     */
    protected $new_chat_photo;

    /**
     * Optional. Service message: the chat photo was deleted
     *
     * @var boolean
     */
    protected $delete_chat_photo;

    /**
     * Optional. Service message: the group has been created
     *
     * @var boolean
     */
    protected $group_chat_created;

    /**
     * Optional. Service message: the supergroup has been created. This field can't be received in a message coming
     * through updates, because bot can't be a member of a supergroup when it is created. It can only be found in
     * reply_to_message if someone replies to a very first message in a directly created supergroup.
     *
     * @var boolean
     */
    protected $supergroup_chat_created;

    /**
     * Optional. Service message: the channel has been created. This field can't be received in a message coming through
     * updates, because bot can't be a member of a channel when it is created. It can only be found in reply_to_message
     * if someone replies to a very first message in a channel.
     *
     * @var boolean
     */
    protected $channel_chat_created;

    /**
     * Optional. Service message: auto-delete timer settings changed in the chat
     *
     * @var MessageAutoDeleteTimerChanged
     */
    protected $message_auto_delete_timer_changed;

    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may have more
     * than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it.
     * But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type are safe for
     * storing this identifier.
     *
     * @var integer
     */
    protected $migrate_to_chat_id;

    /**
     * Optional. The supergroup has been migrated from a group with the specified identifier. This number may have more
     * than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it.
     * But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type are safe for
     * storing this identifier.
     *
     * @var integer
     */
    protected $migrate_from_chat_id;

    /**
     * Optional. Specified message was pinned. Note that the Message object in this field will not contain further
     * reply_to_message fields even if it itself is a reply.
     *
     * @var MaybeInaccessibleMessage
     */
    protected $pinned_message;

    /**
     * Optional. Message is an invoice for a payment, information about the invoice. More about payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var Invoice
     */
    protected $invoice;

    /**
     * Optional. Message is a service message about a successful payment, information about the payment. More about
     * payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var SuccessfulPayment
     */
    protected $successful_payment;

    /**
     * Optional. Message is a service message about a refunded payment, information about the payment. More about
     * payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var RefundedPayment
     */
    protected $refunded_payment;

    /**
     * Optional. Service message: users were shared with the bot
     *
     * @var UsersShared
     */
    protected $users_shared;

    /**
     * Optional. Service message: a chat was shared with the bot
     *
     * @var ChatShared
     */
    protected $chat_shared;

    /**
     * Optional. Service message: a regular gift was sent or received
     *
     * @var GiftInfo
     */
    protected $gift;

    /**
     * Optional. Service message: a unique gift was sent or received
     *
     * @var UniqueGiftInfo
     */
    protected $unique_gift;

    /**
     * Optional. Service message: upgrade of a gift was purchased after the gift was sent
     *
     * @var GiftInfo
     */
    protected $gift_upgrade_sent;

    /**
     * Optional. The domain name of the website on which the user has logged in. More about Telegram Login »
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var string
     */
    protected $connected_website;

    /**
     * Optional. Service message: the user allowed the bot to write messages after adding it to the attachment or side
     * menu, launching a Web App from a link, or accepting an explicit request from a Web App sent by the method
     * requestWriteAccess, or the user was invited to the private chat with the bot by the owner of the bot
     *
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @var WriteAccessAllowed
     */
    protected $write_access_allowed;

    /**
     * Optional. Telegram Passport data
     *
     * @var PassportData
     */
    protected $passport_data;

    /**
     * Optional. Service message: a user in the chat triggered another user's proximity alert while sharing Live
     * Location
     *
     * @var ProximityAlertTriggered
     */
    protected $proximity_alert_triggered;

    /**
     * Optional. Service message: user boosted the chat
     *
     * @var ChatBoostAdded
     */
    protected $boost_added;

    /**
     * Optional. Service message: chat background set
     *
     * @var ChatBackground
     */
    protected $chat_background_set;

    /**
     * Optional. Service message: some tasks in a checklist were marked as done or not done
     *
     * @var ChecklistTasksDone
     */
    protected $checklist_tasks_done;

    /**
     * Optional. Service message: tasks were added to a checklist
     *
     * @var ChecklistTasksAdded
     */
    protected $checklist_tasks_added;

    /**
     * Optional. Service message: chat or bot added to a Community
     *
     * @var CommunityChatAdded
     */
    protected $community_chat_added;

    /**
     * Optional. Service message: chat was joined by a user from a Community
     *
     * @var CommunityChatJoined
     */
    protected $community_chat_joined;

    /**
     * Optional. Service message: chat or bot removed from a Community
     *
     * @var CommunityChatRemoved
     */
    protected $community_chat_removed;

    /**
     * Optional. Service message: the price for paid messages in the corresponding direct messages chat of a channel has
     * changed
     *
     * @var DirectMessagePriceChanged
     */
    protected $direct_message_price_changed;

    /**
     * Optional. Service message: forum topic created
     *
     * @var ForumTopicCreated
     */
    protected $forum_topic_created;

    /**
     * Optional. Service message: forum topic edited
     *
     * @var ForumTopicEdited
     */
    protected $forum_topic_edited;

    /**
     * Optional. Service message: forum topic closed
     *
     * @var ForumTopicClosed
     */
    protected $forum_topic_closed;

    /**
     * Optional. Service message: forum topic reopened
     *
     * @var ForumTopicReopened
     */
    protected $forum_topic_reopened;

    /**
     * Optional. Service message: the 'General' forum topic hidden
     *
     * @var GeneralForumTopicHidden
     */
    protected $general_forum_topic_hidden;

    /**
     * Optional. Service message: the 'General' forum topic unhidden
     *
     * @var GeneralForumTopicUnhidden
     */
    protected $general_forum_topic_unhidden;

    /**
     * Optional. Service message: a scheduled giveaway was created
     *
     * @var GiveawayCreated
     */
    protected $giveaway_created;

    /**
     * Optional. The message is a scheduled giveaway message
     *
     * @var Giveaway
     */
    protected $giveaway;

    /**
     * Optional. A giveaway with public winners was completed
     *
     * @var GiveawayWinners
     */
    protected $giveaway_winners;

    /**
     * Optional. Service message: a giveaway without public winners was completed
     *
     * @var GiveawayCompleted
     */
    protected $giveaway_completed;

    /**
     * Optional. Service message: user created a bot that will be managed by the current bot
     *
     * @var ManagedBotCreated
     */
    protected $managed_bot_created;

    /**
     * Optional. Service message: the price for paid messages has changed in the chat
     *
     * @var PaidMessagePriceChanged
     */
    protected $paid_message_price_changed;

    /**
     * Optional. Service message: the sender of the message used a link of the other user, which allows sending messages
     * to the user without paying Telegram Stars
     *
     * @var PaidMessagesWaived
     */
    protected $paid_messages_waived;

    /**
     * Optional. Service message: answer option was added to a poll
     *
     * @var PollOptionAdded
     */
    protected $poll_option_added;

    /**
     * Optional. Service message: answer option was deleted from a poll
     *
     * @var PollOptionDeleted
     */
    protected $poll_option_deleted;

    /**
     * Optional. Service message: a suggested post was approved
     *
     * @var SuggestedPostApproved
     */
    protected $suggested_post_approved;

    /**
     * Optional. Service message: approval of a suggested post has failed
     *
     * @var SuggestedPostApprovalFailed
     */
    protected $suggested_post_approval_failed;

    /**
     * Optional. Service message: a suggested post was declined
     *
     * @var SuggestedPostDeclined
     */
    protected $suggested_post_declined;

    /**
     * Optional. Service message: payment for a suggested post was received
     *
     * @var SuggestedPostPaid
     */
    protected $suggested_post_paid;

    /**
     * Optional. Service message: payment for a suggested post was refunded
     *
     * @var SuggestedPostRefunded
     */
    protected $suggested_post_refunded;

    /**
     * Optional. Service message: a transfer with a TON wallet
     *
     * @var TonWalletTransfer
     */
    protected $ton_wallet_transfer;

    /**
     * Optional. Service message: video chat scheduled
     *
     * @var VideoChatScheduled
     */
    protected $video_chat_scheduled;

    /**
     * Optional. Service message: video chat started
     *
     * @var VideoChatStarted
     */
    protected $video_chat_started;

    /**
     * Optional. Service message: video chat ended
     *
     * @var VideoChatEnded
     */
    protected $video_chat_ended;

    /**
     * Optional. Service message: new participants invited to a video chat
     *
     * @var VideoChatParticipantsInvited
     */
    protected $video_chat_participants_invited;

    /**
     * Optional. Service message: data sent by a Web App
     *
     * @var WebAppData
     */
    protected $web_app_data;

    /**
     * Optional. Inline keyboard attached to the message. login_url buttons are represented as ordinary url buttons.
     *
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * @return integer
     */
    public function getMessageId()
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId($message_id)
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageThreadId()
    {
        return $this->message_thread_id;
    }

    /**
     * @param integer $message_thread_id
     *
     * @return $this
     */
    public function setMessageThreadId($message_thread_id)
    {
        $this->message_thread_id = $message_thread_id;

        return $this;
    }

    /**
     * @return DirectMessagesTopic
     */
    public function getDirectMessagesTopic()
    {
        return $this->direct_messages_topic;
    }

    /**
     * @param DirectMessagesTopic $direct_messages_topic
     *
     * @return $this
     */
    public function setDirectMessagesTopic($direct_messages_topic)
    {
        $this->direct_messages_topic = $direct_messages_topic;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom()
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom($from)
    {
        $this->from = $from;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getSenderChat()
    {
        return $this->sender_chat;
    }

    /**
     * @param Chat $sender_chat
     *
     * @return $this
     */
    public function setSenderChat($sender_chat)
    {
        $this->sender_chat = $sender_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSenderBoostCount()
    {
        return $this->sender_boost_count;
    }

    /**
     * @param integer $sender_boost_count
     *
     * @return $this
     */
    public function setSenderBoostCount($sender_boost_count)
    {
        $this->sender_boost_count = $sender_boost_count;

        return $this;
    }

    /**
     * @return User
     */
    public function getSenderBusinessBot()
    {
        return $this->sender_business_bot;
    }

    /**
     * @param User $sender_business_bot
     *
     * @return $this
     */
    public function setSenderBusinessBot($sender_business_bot)
    {
        $this->sender_business_bot = $sender_business_bot;

        return $this;
    }

    /**
     * @return string
     */
    public function getSenderTag()
    {
        return $this->sender_tag;
    }

    /**
     * @param string $sender_tag
     *
     * @return $this
     */
    public function setSenderTag($sender_tag)
    {
        $this->sender_tag = $sender_tag;

        return $this;
    }

    /**
     * @return User
     */
    public function getReceiverUser()
    {
        return $this->receiver_user;
    }

    /**
     * @param User $receiver_user
     *
     * @return $this
     */
    public function setReceiverUser($receiver_user)
    {
        $this->receiver_user = $receiver_user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEphemeralMessageId()
    {
        return $this->ephemeral_message_id;
    }

    /**
     * @param integer $ephemeral_message_id
     *
     * @return $this
     */
    public function setEphemeralMessageId($ephemeral_message_id)
    {
        $this->ephemeral_message_id = $ephemeral_message_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return string
     */
    public function getGuestQueryId()
    {
        return $this->guest_query_id;
    }

    /**
     * @param string $guest_query_id
     *
     * @return $this
     */
    public function setGuestQueryId($guest_query_id)
    {
        $this->guest_query_id = $guest_query_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBusinessConnectionId()
    {
        return $this->business_connection_id;
    }

    /**
     * @param string $business_connection_id
     *
     * @return $this
     */
    public function setBusinessConnectionId($business_connection_id)
    {
        $this->business_connection_id = $business_connection_id;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat($chat)
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return MessageOrigin
     */
    public function getForwardOrigin()
    {
        return $this->forward_origin;
    }

    /**
     * @param MessageOrigin $forward_origin
     *
     * @return $this
     */
    public function setForwardOrigin($forward_origin)
    {
        $this->forward_origin = $forward_origin;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsTopicMessage()
    {
        return $this->is_topic_message;
    }

    /**
     * @param boolean $is_topic_message
     *
     * @return $this
     */
    public function setIsTopicMessage($is_topic_message)
    {
        $this->is_topic_message = $is_topic_message;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAutomaticForward()
    {
        return $this->is_automatic_forward;
    }

    /**
     * @param boolean $is_automatic_forward
     *
     * @return $this
     */
    public function setIsAutomaticForward($is_automatic_forward)
    {
        $this->is_automatic_forward = $is_automatic_forward;

        return $this;
    }

    /**
     * @return Message
     */
    public function getReplyToMessage()
    {
        return $this->reply_to_message;
    }

    /**
     * @param Message $reply_to_message
     *
     * @return $this
     */
    public function setReplyToMessage($reply_to_message)
    {
        $this->reply_to_message = $reply_to_message;

        return $this;
    }

    /**
     * @return ExternalReplyInfo
     */
    public function getExternalReply()
    {
        return $this->external_reply;
    }

    /**
     * @param ExternalReplyInfo $external_reply
     *
     * @return $this
     */
    public function setExternalReply($external_reply)
    {
        $this->external_reply = $external_reply;

        return $this;
    }

    /**
     * @return TextQuote
     */
    public function getQuote()
    {
        return $this->quote;
    }

    /**
     * @param TextQuote $quote
     *
     * @return $this
     */
    public function setQuote($quote)
    {
        $this->quote = $quote;

        return $this;
    }

    /**
     * @return Story
     */
    public function getReplyToStory()
    {
        return $this->reply_to_story;
    }

    /**
     * @param Story $reply_to_story
     *
     * @return $this
     */
    public function setReplyToStory($reply_to_story)
    {
        $this->reply_to_story = $reply_to_story;

        return $this;
    }

    /**
     * @return integer
     */
    public function getReplyToChecklistTaskId()
    {
        return $this->reply_to_checklist_task_id;
    }

    /**
     * @param integer $reply_to_checklist_task_id
     *
     * @return $this
     */
    public function setReplyToChecklistTaskId($reply_to_checklist_task_id)
    {
        $this->reply_to_checklist_task_id = $reply_to_checklist_task_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getReplyToPollOptionId()
    {
        return $this->reply_to_poll_option_id;
    }

    /**
     * @param string $reply_to_poll_option_id
     *
     * @return $this
     */
    public function setReplyToPollOptionId($reply_to_poll_option_id)
    {
        $this->reply_to_poll_option_id = $reply_to_poll_option_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getViaBot()
    {
        return $this->via_bot;
    }

    /**
     * @param User $via_bot
     *
     * @return $this
     */
    public function setViaBot($via_bot)
    {
        $this->via_bot = $via_bot;

        return $this;
    }

    /**
     * @return User
     */
    public function getGuestBotCallerUser()
    {
        return $this->guest_bot_caller_user;
    }

    /**
     * @param User $guest_bot_caller_user
     *
     * @return $this
     */
    public function setGuestBotCallerUser($guest_bot_caller_user)
    {
        $this->guest_bot_caller_user = $guest_bot_caller_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getGuestBotCallerChat()
    {
        return $this->guest_bot_caller_chat;
    }

    /**
     * @param Chat $guest_bot_caller_chat
     *
     * @return $this
     */
    public function setGuestBotCallerChat($guest_bot_caller_chat)
    {
        $this->guest_bot_caller_chat = $guest_bot_caller_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEditDate()
    {
        return $this->edit_date;
    }

    /**
     * @param integer $edit_date
     *
     * @return $this
     */
    public function setEditDate($edit_date)
    {
        $this->edit_date = $edit_date;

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
    public function isIsFromOffline()
    {
        return $this->is_from_offline;
    }

    /**
     * @param boolean $is_from_offline
     *
     * @return $this
     */
    public function setIsFromOffline($is_from_offline)
    {
        $this->is_from_offline = $is_from_offline;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPaidPost()
    {
        return $this->is_paid_post;
    }

    /**
     * @param boolean $is_paid_post
     *
     * @return $this
     */
    public function setIsPaidPost($is_paid_post)
    {
        $this->is_paid_post = $is_paid_post;

        return $this;
    }

    /**
     * @return string
     */
    public function getMediaGroupId()
    {
        return $this->media_group_id;
    }

    /**
     * @param string $media_group_id
     *
     * @return $this
     */
    public function setMediaGroupId($media_group_id)
    {
        $this->media_group_id = $media_group_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getAuthorSignature()
    {
        return $this->author_signature;
    }

    /**
     * @param string $author_signature
     *
     * @return $this
     */
    public function setAuthorSignature($author_signature)
    {
        $this->author_signature = $author_signature;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPaidStarCount()
    {
        return $this->paid_star_count;
    }

    /**
     * @param integer $paid_star_count
     *
     * @return $this
     */
    public function setPaidStarCount($paid_star_count)
    {
        $this->paid_star_count = $paid_star_count;

        return $this;
    }

    /**
     * @return string
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText($text)
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getEntities()
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[] $entities
     *
     * @return $this
     */
    public function setEntities($entities)
    {
        $this->entities = $entities;

        return $this;
    }

    /**
     * @return LinkPreviewOptions
     */
    public function getLinkPreviewOptions()
    {
        return $this->link_preview_options;
    }

    /**
     * @param LinkPreviewOptions $link_preview_options
     *
     * @return $this
     */
    public function setLinkPreviewOptions($link_preview_options)
    {
        $this->link_preview_options = $link_preview_options;

        return $this;
    }

    /**
     * @return SuggestedPostInfo
     */
    public function getSuggestedPostInfo()
    {
        return $this->suggested_post_info;
    }

    /**
     * @param SuggestedPostInfo $suggested_post_info
     *
     * @return $this
     */
    public function setSuggestedPostInfo($suggested_post_info)
    {
        $this->suggested_post_info = $suggested_post_info;

        return $this;
    }

    /**
     * @return string
     */
    public function getEffectId()
    {
        return $this->effect_id;
    }

    /**
     * @param string $effect_id
     *
     * @return $this
     */
    public function setEffectId($effect_id)
    {
        $this->effect_id = $effect_id;

        return $this;
    }

    /**
     * @return RichMessage
     */
    public function getRichMessage()
    {
        return $this->rich_message;
    }

    /**
     * @param RichMessage $rich_message
     *
     * @return $this
     */
    public function setRichMessage($rich_message)
    {
        $this->rich_message = $rich_message;

        return $this;
    }

    /**
     * @return Animation
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @param Animation $animation
     *
     * @return $this
     */
    public function setAnimation($animation)
    {
        $this->animation = $animation;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getAudio()
    {
        return $this->audio;
    }

    /**
     * @param Audio $audio
     *
     * @return $this
     */
    public function setAudio($audio)
    {
        $this->audio = $audio;

        return $this;
    }

    /**
     * @return Document
     */
    public function getDocument()
    {
        return $this->document;
    }

    /**
     * @param Document $document
     *
     * @return $this
     */
    public function setDocument($document)
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return LivePhoto
     */
    public function getLivePhoto()
    {
        return $this->live_photo;
    }

    /**
     * @param LivePhoto $live_photo
     *
     * @return $this
     */
    public function setLivePhoto($live_photo)
    {
        $this->live_photo = $live_photo;

        return $this;
    }

    /**
     * @return PaidMediaInfo
     */
    public function getPaidMedia()
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMediaInfo $paid_media
     *
     * @return $this
     */
    public function setPaidMedia($paid_media)
    {
        $this->paid_media = $paid_media;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return Sticker
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker($sticker)
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return Story
     */
    public function getStory()
    {
        return $this->story;
    }

    /**
     * @param Story $story
     *
     * @return $this
     */
    public function setStory($story)
    {
        $this->story = $story;

        return $this;
    }

    /**
     * @return Video
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * @param Video $video
     *
     * @return $this
     */
    public function setVideo($video)
    {
        $this->video = $video;

        return $this;
    }

    /**
     * @return VideoNote
     */
    public function getVideoNote()
    {
        return $this->video_note;
    }

    /**
     * @param VideoNote $video_note
     *
     * @return $this
     */
    public function setVideoNote($video_note)
    {
        $this->video_note = $video_note;

        return $this;
    }

    /**
     * @return Voice
     */
    public function getVoice()
    {
        return $this->voice;
    }

    /**
     * @param Voice $voice
     *
     * @return $this
     */
    public function setVoice($voice)
    {
        $this->voice = $voice;

        return $this;
    }

    /**
     * @return Widget
     */
    public function getWidget()
    {
        return $this->widget;
    }

    /**
     * @param Widget $widget
     *
     * @return $this
     */
    public function setWidget($widget)
    {
        $this->widget = $widget;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities()
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities($caption_entities)
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia()
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia($show_caption_above_media)
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMediaSpoiler()
    {
        return $this->has_media_spoiler;
    }

    /**
     * @param boolean $has_media_spoiler
     *
     * @return $this
     */
    public function setHasMediaSpoiler($has_media_spoiler)
    {
        $this->has_media_spoiler = $has_media_spoiler;

        return $this;
    }

    /**
     * @return Checklist
     */
    public function getChecklist()
    {
        return $this->checklist;
    }

    /**
     * @param Checklist $checklist
     *
     * @return $this
     */
    public function setChecklist($checklist)
    {
        $this->checklist = $checklist;

        return $this;
    }

    /**
     * @return Contact
     */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * @param Contact $contact
     *
     * @return $this
     */
    public function setContact($contact)
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return Dice
     */
    public function getDice()
    {
        return $this->dice;
    }

    /**
     * @param Dice $dice
     *
     * @return $this
     */
    public function setDice($dice)
    {
        $this->dice = $dice;

        return $this;
    }

    /**
     * @return Game
     */
    public function getGame()
    {
        return $this->game;
    }

    /**
     * @param Game $game
     *
     * @return $this
     */
    public function setGame($game)
    {
        $this->game = $game;

        return $this;
    }

    /**
     * @return Poll
     */
    public function getPoll()
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll($poll)
    {
        $this->poll = $poll;

        return $this;
    }

    /**
     * @return Venue
     */
    public function getVenue()
    {
        return $this->venue;
    }

    /**
     * @param Venue $venue
     *
     * @return $this
     */
    public function setVenue($venue)
    {
        $this->venue = $venue;

        return $this;
    }

    /**
     * @return Location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation($location)
    {
        $this->location = $location;

        return $this;
    }

    /**
     * @return User[]
     */
    public function getNewChatMembers()
    {
        return $this->new_chat_members;
    }

    /**
     * @param User[] $new_chat_members
     *
     * @return $this
     */
    public function setNewChatMembers($new_chat_members)
    {
        $this->new_chat_members = $new_chat_members;

        return $this;
    }

    /**
     * @return User
     */
    public function getLeftChatMember()
    {
        return $this->left_chat_member;
    }

    /**
     * @param User $left_chat_member
     *
     * @return $this
     */
    public function setLeftChatMember($left_chat_member)
    {
        $this->left_chat_member = $left_chat_member;

        return $this;
    }

    /**
     * @return ChatOwnerLeft
     */
    public function getChatOwnerLeft()
    {
        return $this->chat_owner_left;
    }

    /**
     * @param ChatOwnerLeft $chat_owner_left
     *
     * @return $this
     */
    public function setChatOwnerLeft($chat_owner_left)
    {
        $this->chat_owner_left = $chat_owner_left;

        return $this;
    }

    /**
     * @return ChatOwnerChanged
     */
    public function getChatOwnerChanged()
    {
        return $this->chat_owner_changed;
    }

    /**
     * @param ChatOwnerChanged $chat_owner_changed
     *
     * @return $this
     */
    public function setChatOwnerChanged($chat_owner_changed)
    {
        $this->chat_owner_changed = $chat_owner_changed;

        return $this;
    }

    /**
     * @return string
     */
    public function getNewChatTitle()
    {
        return $this->new_chat_title;
    }

    /**
     * @param string $new_chat_title
     *
     * @return $this
     */
    public function setNewChatTitle($new_chat_title)
    {
        $this->new_chat_title = $new_chat_title;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getNewChatPhoto()
    {
        return $this->new_chat_photo;
    }

    /**
     * @param PhotoSize[] $new_chat_photo
     *
     * @return $this
     */
    public function setNewChatPhoto($new_chat_photo)
    {
        $this->new_chat_photo = $new_chat_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isDeleteChatPhoto()
    {
        return $this->delete_chat_photo;
    }

    /**
     * @param boolean $delete_chat_photo
     *
     * @return $this
     */
    public function setDeleteChatPhoto($delete_chat_photo)
    {
        $this->delete_chat_photo = $delete_chat_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isGroupChatCreated()
    {
        return $this->group_chat_created;
    }

    /**
     * @param boolean $group_chat_created
     *
     * @return $this
     */
    public function setGroupChatCreated($group_chat_created)
    {
        $this->group_chat_created = $group_chat_created;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupergroupChatCreated()
    {
        return $this->supergroup_chat_created;
    }

    /**
     * @param boolean $supergroup_chat_created
     *
     * @return $this
     */
    public function setSupergroupChatCreated($supergroup_chat_created)
    {
        $this->supergroup_chat_created = $supergroup_chat_created;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChannelChatCreated()
    {
        return $this->channel_chat_created;
    }

    /**
     * @param boolean $channel_chat_created
     *
     * @return $this
     */
    public function setChannelChatCreated($channel_chat_created)
    {
        $this->channel_chat_created = $channel_chat_created;

        return $this;
    }

    /**
     * @return MessageAutoDeleteTimerChanged
     */
    public function getMessageAutoDeleteTimerChanged()
    {
        return $this->message_auto_delete_timer_changed;
    }

    /**
     * @param MessageAutoDeleteTimerChanged $message_auto_delete_timer_changed
     *
     * @return $this
     */
    public function setMessageAutoDeleteTimerChanged($message_auto_delete_timer_changed)
    {
        $this->message_auto_delete_timer_changed = $message_auto_delete_timer_changed;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMigrateToChatId()
    {
        return $this->migrate_to_chat_id;
    }

    /**
     * @param integer $migrate_to_chat_id
     *
     * @return $this
     */
    public function setMigrateToChatId($migrate_to_chat_id)
    {
        $this->migrate_to_chat_id = $migrate_to_chat_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMigrateFromChatId()
    {
        return $this->migrate_from_chat_id;
    }

    /**
     * @param integer $migrate_from_chat_id
     *
     * @return $this
     */
    public function setMigrateFromChatId($migrate_from_chat_id)
    {
        $this->migrate_from_chat_id = $migrate_from_chat_id;

        return $this;
    }

    /**
     * @return MaybeInaccessibleMessage
     */
    public function getPinnedMessage()
    {
        return $this->pinned_message;
    }

    /**
     * @param MaybeInaccessibleMessage $pinned_message
     *
     * @return $this
     */
    public function setPinnedMessage($pinned_message)
    {
        $this->pinned_message = $pinned_message;

        return $this;
    }

    /**
     * @return Invoice
     */
    public function getInvoice()
    {
        return $this->invoice;
    }

    /**
     * @param Invoice $invoice
     *
     * @return $this
     */
    public function setInvoice($invoice)
    {
        $this->invoice = $invoice;

        return $this;
    }

    /**
     * @return SuccessfulPayment
     */
    public function getSuccessfulPayment()
    {
        return $this->successful_payment;
    }

    /**
     * @param SuccessfulPayment $successful_payment
     *
     * @return $this
     */
    public function setSuccessfulPayment($successful_payment)
    {
        $this->successful_payment = $successful_payment;

        return $this;
    }

    /**
     * @return RefundedPayment
     */
    public function getRefundedPayment()
    {
        return $this->refunded_payment;
    }

    /**
     * @param RefundedPayment $refunded_payment
     *
     * @return $this
     */
    public function setRefundedPayment($refunded_payment)
    {
        $this->refunded_payment = $refunded_payment;

        return $this;
    }

    /**
     * @return UsersShared
     */
    public function getUsersShared()
    {
        return $this->users_shared;
    }

    /**
     * @param UsersShared $users_shared
     *
     * @return $this
     */
    public function setUsersShared($users_shared)
    {
        $this->users_shared = $users_shared;

        return $this;
    }

    /**
     * @return ChatShared
     */
    public function getChatShared()
    {
        return $this->chat_shared;
    }

    /**
     * @param ChatShared $chat_shared
     *
     * @return $this
     */
    public function setChatShared($chat_shared)
    {
        $this->chat_shared = $chat_shared;

        return $this;
    }

    /**
     * @return GiftInfo
     */
    public function getGift()
    {
        return $this->gift;
    }

    /**
     * @param GiftInfo $gift
     *
     * @return $this
     */
    public function setGift($gift)
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return UniqueGiftInfo
     */
    public function getUniqueGift()
    {
        return $this->unique_gift;
    }

    /**
     * @param UniqueGiftInfo $unique_gift
     *
     * @return $this
     */
    public function setUniqueGift($unique_gift)
    {
        $this->unique_gift = $unique_gift;

        return $this;
    }

    /**
     * @return GiftInfo
     */
    public function getGiftUpgradeSent()
    {
        return $this->gift_upgrade_sent;
    }

    /**
     * @param GiftInfo $gift_upgrade_sent
     *
     * @return $this
     */
    public function setGiftUpgradeSent($gift_upgrade_sent)
    {
        $this->gift_upgrade_sent = $gift_upgrade_sent;

        return $this;
    }

    /**
     * @return string
     */
    public function getConnectedWebsite()
    {
        return $this->connected_website;
    }

    /**
     * @param string $connected_website
     *
     * @return $this
     */
    public function setConnectedWebsite($connected_website)
    {
        $this->connected_website = $connected_website;

        return $this;
    }

    /**
     * @return WriteAccessAllowed
     */
    public function getWriteAccessAllowed()
    {
        return $this->write_access_allowed;
    }

    /**
     * @param WriteAccessAllowed $write_access_allowed
     *
     * @return $this
     */
    public function setWriteAccessAllowed($write_access_allowed)
    {
        $this->write_access_allowed = $write_access_allowed;

        return $this;
    }

    /**
     * @return PassportData
     */
    public function getPassportData()
    {
        return $this->passport_data;
    }

    /**
     * @param PassportData $passport_data
     *
     * @return $this
     */
    public function setPassportData($passport_data)
    {
        $this->passport_data = $passport_data;

        return $this;
    }

    /**
     * @return ProximityAlertTriggered
     */
    public function getProximityAlertTriggered()
    {
        return $this->proximity_alert_triggered;
    }

    /**
     * @param ProximityAlertTriggered $proximity_alert_triggered
     *
     * @return $this
     */
    public function setProximityAlertTriggered($proximity_alert_triggered)
    {
        $this->proximity_alert_triggered = $proximity_alert_triggered;

        return $this;
    }

    /**
     * @return ChatBoostAdded
     */
    public function getBoostAdded()
    {
        return $this->boost_added;
    }

    /**
     * @param ChatBoostAdded $boost_added
     *
     * @return $this
     */
    public function setBoostAdded($boost_added)
    {
        $this->boost_added = $boost_added;

        return $this;
    }

    /**
     * @return ChatBackground
     */
    public function getChatBackgroundSet()
    {
        return $this->chat_background_set;
    }

    /**
     * @param ChatBackground $chat_background_set
     *
     * @return $this
     */
    public function setChatBackgroundSet($chat_background_set)
    {
        $this->chat_background_set = $chat_background_set;

        return $this;
    }

    /**
     * @return ChecklistTasksDone
     */
    public function getChecklistTasksDone()
    {
        return $this->checklist_tasks_done;
    }

    /**
     * @param ChecklistTasksDone $checklist_tasks_done
     *
     * @return $this
     */
    public function setChecklistTasksDone($checklist_tasks_done)
    {
        $this->checklist_tasks_done = $checklist_tasks_done;

        return $this;
    }

    /**
     * @return ChecklistTasksAdded
     */
    public function getChecklistTasksAdded()
    {
        return $this->checklist_tasks_added;
    }

    /**
     * @param ChecklistTasksAdded $checklist_tasks_added
     *
     * @return $this
     */
    public function setChecklistTasksAdded($checklist_tasks_added)
    {
        $this->checklist_tasks_added = $checklist_tasks_added;

        return $this;
    }

    /**
     * @return CommunityChatAdded
     */
    public function getCommunityChatAdded()
    {
        return $this->community_chat_added;
    }

    /**
     * @param CommunityChatAdded $community_chat_added
     *
     * @return $this
     */
    public function setCommunityChatAdded($community_chat_added)
    {
        $this->community_chat_added = $community_chat_added;

        return $this;
    }

    /**
     * @return CommunityChatJoined
     */
    public function getCommunityChatJoined()
    {
        return $this->community_chat_joined;
    }

    /**
     * @param CommunityChatJoined $community_chat_joined
     *
     * @return $this
     */
    public function setCommunityChatJoined($community_chat_joined)
    {
        $this->community_chat_joined = $community_chat_joined;

        return $this;
    }

    /**
     * @return CommunityChatRemoved
     */
    public function getCommunityChatRemoved()
    {
        return $this->community_chat_removed;
    }

    /**
     * @param CommunityChatRemoved $community_chat_removed
     *
     * @return $this
     */
    public function setCommunityChatRemoved($community_chat_removed)
    {
        $this->community_chat_removed = $community_chat_removed;

        return $this;
    }

    /**
     * @return DirectMessagePriceChanged
     */
    public function getDirectMessagePriceChanged()
    {
        return $this->direct_message_price_changed;
    }

    /**
     * @param DirectMessagePriceChanged $direct_message_price_changed
     *
     * @return $this
     */
    public function setDirectMessagePriceChanged($direct_message_price_changed)
    {
        $this->direct_message_price_changed = $direct_message_price_changed;

        return $this;
    }

    /**
     * @return ForumTopicCreated
     */
    public function getForumTopicCreated()
    {
        return $this->forum_topic_created;
    }

    /**
     * @param ForumTopicCreated $forum_topic_created
     *
     * @return $this
     */
    public function setForumTopicCreated($forum_topic_created)
    {
        $this->forum_topic_created = $forum_topic_created;

        return $this;
    }

    /**
     * @return ForumTopicEdited
     */
    public function getForumTopicEdited()
    {
        return $this->forum_topic_edited;
    }

    /**
     * @param ForumTopicEdited $forum_topic_edited
     *
     * @return $this
     */
    public function setForumTopicEdited($forum_topic_edited)
    {
        $this->forum_topic_edited = $forum_topic_edited;

        return $this;
    }

    /**
     * @return ForumTopicClosed
     */
    public function getForumTopicClosed()
    {
        return $this->forum_topic_closed;
    }

    /**
     * @param ForumTopicClosed $forum_topic_closed
     *
     * @return $this
     */
    public function setForumTopicClosed($forum_topic_closed)
    {
        $this->forum_topic_closed = $forum_topic_closed;

        return $this;
    }

    /**
     * @return ForumTopicReopened
     */
    public function getForumTopicReopened()
    {
        return $this->forum_topic_reopened;
    }

    /**
     * @param ForumTopicReopened $forum_topic_reopened
     *
     * @return $this
     */
    public function setForumTopicReopened($forum_topic_reopened)
    {
        $this->forum_topic_reopened = $forum_topic_reopened;

        return $this;
    }

    /**
     * @return GeneralForumTopicHidden
     */
    public function getGeneralForumTopicHidden()
    {
        return $this->general_forum_topic_hidden;
    }

    /**
     * @param GeneralForumTopicHidden $general_forum_topic_hidden
     *
     * @return $this
     */
    public function setGeneralForumTopicHidden($general_forum_topic_hidden)
    {
        $this->general_forum_topic_hidden = $general_forum_topic_hidden;

        return $this;
    }

    /**
     * @return GeneralForumTopicUnhidden
     */
    public function getGeneralForumTopicUnhidden()
    {
        return $this->general_forum_topic_unhidden;
    }

    /**
     * @param GeneralForumTopicUnhidden $general_forum_topic_unhidden
     *
     * @return $this
     */
    public function setGeneralForumTopicUnhidden($general_forum_topic_unhidden)
    {
        $this->general_forum_topic_unhidden = $general_forum_topic_unhidden;

        return $this;
    }

    /**
     * @return GiveawayCreated
     */
    public function getGiveawayCreated()
    {
        return $this->giveaway_created;
    }

    /**
     * @param GiveawayCreated $giveaway_created
     *
     * @return $this
     */
    public function setGiveawayCreated($giveaway_created)
    {
        $this->giveaway_created = $giveaway_created;

        return $this;
    }

    /**
     * @return Giveaway
     */
    public function getGiveaway()
    {
        return $this->giveaway;
    }

    /**
     * @param Giveaway $giveaway
     *
     * @return $this
     */
    public function setGiveaway($giveaway)
    {
        $this->giveaway = $giveaway;

        return $this;
    }

    /**
     * @return GiveawayWinners
     */
    public function getGiveawayWinners()
    {
        return $this->giveaway_winners;
    }

    /**
     * @param GiveawayWinners $giveaway_winners
     *
     * @return $this
     */
    public function setGiveawayWinners($giveaway_winners)
    {
        $this->giveaway_winners = $giveaway_winners;

        return $this;
    }

    /**
     * @return GiveawayCompleted
     */
    public function getGiveawayCompleted()
    {
        return $this->giveaway_completed;
    }

    /**
     * @param GiveawayCompleted $giveaway_completed
     *
     * @return $this
     */
    public function setGiveawayCompleted($giveaway_completed)
    {
        $this->giveaway_completed = $giveaway_completed;

        return $this;
    }

    /**
     * @return ManagedBotCreated
     */
    public function getManagedBotCreated()
    {
        return $this->managed_bot_created;
    }

    /**
     * @param ManagedBotCreated $managed_bot_created
     *
     * @return $this
     */
    public function setManagedBotCreated($managed_bot_created)
    {
        $this->managed_bot_created = $managed_bot_created;

        return $this;
    }

    /**
     * @return PaidMessagePriceChanged
     */
    public function getPaidMessagePriceChanged()
    {
        return $this->paid_message_price_changed;
    }

    /**
     * @param PaidMessagePriceChanged $paid_message_price_changed
     *
     * @return $this
     */
    public function setPaidMessagePriceChanged($paid_message_price_changed)
    {
        $this->paid_message_price_changed = $paid_message_price_changed;

        return $this;
    }

    /**
     * @return PaidMessagesWaived
     */
    public function getPaidMessagesWaived()
    {
        return $this->paid_messages_waived;
    }

    /**
     * @param PaidMessagesWaived $paid_messages_waived
     *
     * @return $this
     */
    public function setPaidMessagesWaived($paid_messages_waived)
    {
        $this->paid_messages_waived = $paid_messages_waived;

        return $this;
    }

    /**
     * @return PollOptionAdded
     */
    public function getPollOptionAdded()
    {
        return $this->poll_option_added;
    }

    /**
     * @param PollOptionAdded $poll_option_added
     *
     * @return $this
     */
    public function setPollOptionAdded($poll_option_added)
    {
        $this->poll_option_added = $poll_option_added;

        return $this;
    }

    /**
     * @return PollOptionDeleted
     */
    public function getPollOptionDeleted()
    {
        return $this->poll_option_deleted;
    }

    /**
     * @param PollOptionDeleted $poll_option_deleted
     *
     * @return $this
     */
    public function setPollOptionDeleted($poll_option_deleted)
    {
        $this->poll_option_deleted = $poll_option_deleted;

        return $this;
    }

    /**
     * @return SuggestedPostApproved
     */
    public function getSuggestedPostApproved()
    {
        return $this->suggested_post_approved;
    }

    /**
     * @param SuggestedPostApproved $suggested_post_approved
     *
     * @return $this
     */
    public function setSuggestedPostApproved($suggested_post_approved)
    {
        $this->suggested_post_approved = $suggested_post_approved;

        return $this;
    }

    /**
     * @return SuggestedPostApprovalFailed
     */
    public function getSuggestedPostApprovalFailed()
    {
        return $this->suggested_post_approval_failed;
    }

    /**
     * @param SuggestedPostApprovalFailed $suggested_post_approval_failed
     *
     * @return $this
     */
    public function setSuggestedPostApprovalFailed($suggested_post_approval_failed)
    {
        $this->suggested_post_approval_failed = $suggested_post_approval_failed;

        return $this;
    }

    /**
     * @return SuggestedPostDeclined
     */
    public function getSuggestedPostDeclined()
    {
        return $this->suggested_post_declined;
    }

    /**
     * @param SuggestedPostDeclined $suggested_post_declined
     *
     * @return $this
     */
    public function setSuggestedPostDeclined($suggested_post_declined)
    {
        $this->suggested_post_declined = $suggested_post_declined;

        return $this;
    }

    /**
     * @return SuggestedPostPaid
     */
    public function getSuggestedPostPaid()
    {
        return $this->suggested_post_paid;
    }

    /**
     * @param SuggestedPostPaid $suggested_post_paid
     *
     * @return $this
     */
    public function setSuggestedPostPaid($suggested_post_paid)
    {
        $this->suggested_post_paid = $suggested_post_paid;

        return $this;
    }

    /**
     * @return SuggestedPostRefunded
     */
    public function getSuggestedPostRefunded()
    {
        return $this->suggested_post_refunded;
    }

    /**
     * @param SuggestedPostRefunded $suggested_post_refunded
     *
     * @return $this
     */
    public function setSuggestedPostRefunded($suggested_post_refunded)
    {
        $this->suggested_post_refunded = $suggested_post_refunded;

        return $this;
    }

    /**
     * @return TonWalletTransfer
     */
    public function getTonWalletTransfer()
    {
        return $this->ton_wallet_transfer;
    }

    /**
     * @param TonWalletTransfer $ton_wallet_transfer
     *
     * @return $this
     */
    public function setTonWalletTransfer($ton_wallet_transfer)
    {
        $this->ton_wallet_transfer = $ton_wallet_transfer;

        return $this;
    }

    /**
     * @return VideoChatScheduled
     */
    public function getVideoChatScheduled()
    {
        return $this->video_chat_scheduled;
    }

    /**
     * @param VideoChatScheduled $video_chat_scheduled
     *
     * @return $this
     */
    public function setVideoChatScheduled($video_chat_scheduled)
    {
        $this->video_chat_scheduled = $video_chat_scheduled;

        return $this;
    }

    /**
     * @return VideoChatStarted
     */
    public function getVideoChatStarted()
    {
        return $this->video_chat_started;
    }

    /**
     * @param VideoChatStarted $video_chat_started
     *
     * @return $this
     */
    public function setVideoChatStarted($video_chat_started)
    {
        $this->video_chat_started = $video_chat_started;

        return $this;
    }

    /**
     * @return VideoChatEnded
     */
    public function getVideoChatEnded()
    {
        return $this->video_chat_ended;
    }

    /**
     * @param VideoChatEnded $video_chat_ended
     *
     * @return $this
     */
    public function setVideoChatEnded($video_chat_ended)
    {
        $this->video_chat_ended = $video_chat_ended;

        return $this;
    }

    /**
     * @return VideoChatParticipantsInvited
     */
    public function getVideoChatParticipantsInvited()
    {
        return $this->video_chat_participants_invited;
    }

    /**
     * @param VideoChatParticipantsInvited $video_chat_participants_invited
     *
     * @return $this
     */
    public function setVideoChatParticipantsInvited($video_chat_participants_invited)
    {
        $this->video_chat_participants_invited = $video_chat_participants_invited;

        return $this;
    }

    /**
     * @return WebAppData
     */
    public function getWebAppData()
    {
        return $this->web_app_data;
    }

    /**
     * @param WebAppData $web_app_data
     *
     * @return $this
     */
    public function setWebAppData($web_app_data)
    {
        $this->web_app_data = $web_app_data;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup($reply_markup)
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * Alias of isIsTopicMessage()
     *
     * @return boolean
     */
    public function isTopicMessage()
    {
        return $this->is_topic_message;
    }

    /**
     * Alias of isIsAutomaticForward()
     *
     * @return boolean
     */
    public function isAutomaticForward()
    {
        return $this->is_automatic_forward;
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
     * Alias of isIsFromOffline()
     *
     * @return boolean
     */
    public function isFromOffline()
    {
        return $this->is_from_offline;
    }

    /**
     * Alias of isIsPaidPost()
     *
     * @return boolean
     */
    public function isPaidPost()
    {
        return $this->is_paid_post;
    }

    /**
     * Alias of isHasMediaSpoiler()
     *
     * @return boolean
     */
    public function hasMediaSpoiler()
    {
        return $this->has_media_spoiler;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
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
