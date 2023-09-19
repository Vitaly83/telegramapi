<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
class Message extends Generic
{
    /**
     * Unique message identifier inside this chat
     *
     * @var integer
     */
    protected $message_id;

    /**
     * Optional. Unique identifier of a message thread to which the message belongs; for supergroups only
     *
     * @var integer
     */
    protected $message_thread_id;

    /**
     * Optional. Sender, empty for messages sent to channels
     *
     * @var User
     */
    protected $from;

    /**
     * Optional. Sender of the message, sent on behalf of a chat. The channel itself for channel messages. The
     * supergroup itself for messages from anonymous group administrators. The linked channel for messages
     * automatically forwarded to the discussion group
     *
     * @var Chat
     */
    protected $sender_chat;

    /**
     * Date the message was sent in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Conversation the message belongs to
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Optional. For forwarded messages, sender of the original message
     *
     * @var User
     */
    protected $forward_from;

    /**
     * Optional. For messages forwarded from channels, information about the original channel
     *
     * @var Chat
     */
    protected $forward_from_chat;

    /**
     * Optional. For messages forwarded from channels, identifier of the original message in the channel
     *
     * @var integer
     */
    protected $forward_from_message_id;

    /**
     * Optional. For messages forwarded from channels, signature of the post author if present
     *
     * @var string
     */
    protected $forward_signature;

    /**
     * Optional. Sender's name for messages forwarded from users who disallow adding a link to their account in
     * forwarded messages
     *
     * @var string
     */
    protected $forward_sender_name;

    /**
     * Optional. For forwarded messages, date the original message was sent in Unix time
     *
     * @var integer
     */
    protected $forward_date;

    /**
     * Optional. True, if the message is sent to a forum topic
     *
     * @var boolean
     */
    protected $is_topic_message = true;

    /**
     * Optional. True, if the message is a channel post that was automatically forwarded to the connected discussion
     * group
     *
     * @var boolean
     */
    protected $is_automatic_forward = true;

    /**
     * Optional. For replies, the original message. Note that the Message object in this field will not contain further
     * reply_to_message fields even if it itself is a reply.
     *
     * @var Message
     */
    protected $reply_to_message;

    /**
     * Optional. Bot through which the message was sent
     *
     * @var User
     */
    protected $via_bot;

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
     * Optional. The unique identifier of a media message group this message belongs to
     *
     * @var string
     */
    protected $media_group_id;

    /**
     * Optional. Signature of the post author for messages in channels
     *
     * @var string
     */
    protected $author_signature;

    /**
     * Optional. For text messages, the actual UTF-8 text of the message, 0-4096 characters.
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
     * Optional. Message is an animation, information about the animation. For backward compatibility, when this field
     * is set, the document field will also be set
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
     * Optional. Caption for the animation, audio, document, photo, video or voice, 0-1024 characters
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
     * Optional. True, if the message media is covered by a spoiler animation
     *
     * @var boolean
     */
    protected $has_media_spoiler;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected $contact;

    /**
     * Optional. Message is a dice with random value from 1 to 6
     *
     * @var Dice
     */
    protected $dice;

    /**
     * Optional. Message is a game, information about the game.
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
     * Optional. Message is a venue, information about the venue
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
    protected $delete_chat_photo = true;

    /**
     * Optional. Service message: the group has been created
     *
     * @var boolean
     */
    protected $group_chat_created = true;

    /**
     * Optional. Service message: the supergroup has been created. This field can‘t be received in a message coming
     * through updates, because bot can’t be a member of a supergroup when it is created. It can only be found in
     * reply_to_message if someone replies to a very first message in a directly created supergroup.
     *
     * @var boolean
     */
    protected $supergroup_chat_created = true;

    /**
     * Optional. Service message: the channel has been created. This field can‘t be received in a message coming
     * through updates, because bot can’t be a member of a channel when it is created. It can only be found in
     * reply_to_message if someone replies to a very first message in a channel.
     *
     * @var boolean
     */
    protected $channel_chat_created = true;

    /**
     * Optional. Service message: auto-delete timer settings changed in the chat
     *
     * @var MessageAutoDeleteTimerChanged
     */
    protected $message_auto_delete_timer_changed;

    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may be greater
     * than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But it is
     * smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this
     * identifier.
     *
     * @var integer
     */
    protected $migrate_to_chat_id;

    /**
     * Optional. The supergroup has been migrated from a group with the specified identifier. This number may be
     * greater than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But
     * it is smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this
     * identifier.
     *
     * @var integer
     */
    protected $migrate_from_chat_id;

    /**
     * Optional. Specified message was pinned. Note that the Message object in this field will not contain further
     * reply_to_message fields even if it is itself a reply.
     *
     * @var Message
     */
    protected $pinned_message;

    /**
     * Optional. Message is an invoice for a payment, information about the invoice.
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var Invoice
     */
    protected $invoice;

    /**
     * Optional. Message is a service message about a successful payment, information about the payment.
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var SuccessfulPayment
     */
    protected $successful_payment;

    /**
     * Optional. Service message: a user was shared with the bot
     *
     * @var UserShared
     */
    protected $user_shared;

    /**
     * Optional. Service message: a chat was shared with the bot
     *
     * @var ChatShared
     */
    protected $chat_shared;

    /**
     * Optional. The domain name of the website on which the user has logged in.
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var string
     */
    protected $connected_website;

    /**
     * Optional. Service message: the user allowed the bot added to the attachment menu to write messages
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
     * Optional. Service message. A user in the chat triggered another user's proximity alert while sharing Live
     * Location.
     *
     * @var ProximityAlertTriggered
     */
    protected $proximity_alert_triggered;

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
     * Optional. Service message: voice chat scheduled
     *
     * @var VideoChatScheduled
     */
    protected $video_chat_scheduled;

    /**
     * Optional. Service message: voice chat started
     *
     * @var VideoChatEnded
     */
    protected $video_chat_started;

    /**
     * Optional. Service message: voice chat ended
     *
     * @var VideoChatEnded
     */
    protected $video_chat_ended;

    /**
     * Optional. Service message: new participants invited to a voice chat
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
     * Optional. Inline keyboard attached to the message. "login_url" buttons are represented as ordinary "url" buttons.
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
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
     * @return User
     */
    public function getForwardFrom()
    {
        return $this->forward_from;
    }

    /**
     * @param User $forward_from
     *
     * @return $this
     */
    public function setForwardFrom($forward_from)
    {
        $this->forward_from = $forward_from;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getForwardFromChat()
    {
        return $this->forward_from_chat;
    }

    /**
     * @param Chat $forward_from_chat
     *
     * @return $this
     */
    public function setForwardFromChat($forward_from_chat)
    {
        $this->forward_from_chat = $forward_from_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getForwardFromMessageId()
    {
        return $this->forward_from_message_id;
    }

    /**
     * @param integer $forward_from_message_id
     *
     * @return $this
     */
    public function setForwardFromMessageId($forward_from_message_id)
    {
        $this->forward_from_message_id = $forward_from_message_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getForwardSignature()
    {
        return $this->forward_signature;
    }

    /**
     * @param string $forward_signature
     *
     * @return $this
     */
    public function setForwardSignature($forward_signature)
    {
        $this->forward_signature = $forward_signature;

        return $this;
    }

    /**
     * @return string
     */
    public function getForwardSenderName()
    {
        return $this->forward_sender_name;
    }

    /**
     * @param string $forward_sender_name
     *
     * @return $this
     */
    public function setForwardSenderName($forward_sender_name)
    {
        $this->forward_sender_name = $forward_sender_name;

        return $this;
    }

    /**
     * @return integer
     */
    public function getForwardDate()
    {
        return $this->forward_date;
    }

    /**
     * @param integer $forward_date
     *
     * @return $this
     */
    public function setForwardDate($forward_date)
    {
        $this->forward_date = $forward_date;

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
     * @return $this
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
     * @return $thisEntity[]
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
     * @return $thisEntity[]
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
     * @return $this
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
     * @return UserShared
     */
    public function getUserShared()
    {
        return $this->user_shared;
    }

    /**
     * @param UserShared $user_shared
     *
     * @return $this
     */
    public function setUserShared($user_shared)
    {
        $this->user_shared = $user_shared;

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
     * @return VideoChatEnded
     */
    public function getVideoChatStarted()
    {
        return $this->video_chat_started;
    }

    /**
     * @param VideoChatEnded $video_chat_started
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
        $this->checkVarAndSet('from', true, User::class);
        $this->checkVarAndSet('sender_chat', true, Chat::class);
        $this->checkVarAndSet('forward_from', true, User::class);
        $this->checkVarAndSet('forward_from_chat', true, Chat::class);
        $this->checkVarAndSet('forward_from_message_id', true);
        $this->checkVarAndSet('forward_signature', true);
        $this->checkVarAndSet('forward_sender_name', true);
        $this->checkVarAndSet('forward_date', true);
        $this->checkVarAndSet('is_topic_message', true);
        $this->checkVarAndSet('is_automatic_forward', true);
        $this->checkVarAndSet('reply_to_message', true, Message::class);
        $this->checkVarAndSet('via_bot', true, User::class);
        $this->checkVarAndSet('edit_date', true);
        $this->checkVarAndSet('has_protected_content', true);
        $this->checkVarAndSet('media_group_id', true);
        $this->checkVarAndSet('author_signature', true);
        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarAndSet('animation', true, Animation::class);
        $this->checkVarAndSet('audio', true, Audio::class);
        $this->checkVarAndSet('document', true, Document::class);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
        $this->checkVarAndSet('sticker', true, Sticker::class);
        $this->checkVarAndSet('story', true, Story::class);
        $this->checkVarAndSet('video', true, Video::class);
        $this->checkVarAndSet('video_note', true, VideoNote::class);
        $this->checkVarAndSet('voice', true, Voice::class);
        $this->checkVarAndSet('caption', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('has_media_spoiler', true);
        $this->checkVarAndSet('contact', true, Contact::class);
        $this->checkVarAndSet('dice', true, Dice::class);
        $this->checkVarAndSet('game', true, Game::class);
        $this->checkVarAndSet('poll', true, Poll::class);
        $this->checkVarAndSet('venue', true, Venue::class);
        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarArrayAndSet('new_chat_members', true, User::class);
        $this->checkVarAndSet('left_chat_member', true, User::class);
        $this->checkVarAndSet('new_chat_title', true);
        $this->checkVarArrayAndSet('new_chat_photo', true, PhotoSize::class);
        $this->checkVarAndSet('delete_chat_photo', true);
        $this->checkVarAndSet('group_chat_created', true);
        $this->checkVarAndSet('supergroup_chat_created', true);
        $this->checkVarAndSet('channel_chat_created', true);
        $this->checkVarAndSet('message_auto_delete_timer_changed', true, MessageAutoDeleteTimerChanged::class);
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('migrate_from_chat_id', true);
        $this->checkVarAndSet('pinned_message', true, Message::class);
        $this->checkVarAndSet('invoice', true, Invoice::class);
        $this->checkVarAndSet('successful_payment', true, SuccessfulPayment::class);
        $this->checkVarAndSet('user_shared', true, UserShared::class);
        $this->checkVarAndSet('chat_shared', true, ChatShared::class);
        $this->checkVarAndSet('connected_website', true);
        $this->checkVarAndSet('write_access_allowed', true, WriteAccessAllowed::class);
        $this->checkVarAndSet('passport_data', true, PassportData::class);
        $this->checkVarAndSet('proximity_alert_triggered', true, ProximityAlertTriggered::class);
        $this->checkVarAndSet('forum_topic_created', true, ForumTopicCreated::class);
        $this->checkVarAndSet('forum_topic_edited', true, ForumTopicEdited::class);
        $this->checkVarAndSet('forum_topic_closed', true, ForumTopicClosed::class);
        $this->checkVarAndSet('forum_topic_reopened', true, ForumTopicReopened::class);
        $this->checkVarAndSet('general_forum_topic_hidden', true, GeneralForumTopicHidden::class);
        $this->checkVarAndSet('general_forum_topic_unhidden', true, GeneralForumTopicUnhidden::class);
        $this->checkVarAndSet('video_chat_scheduled', true, VideoChatScheduled::class);
        $this->checkVarAndSet('video_chat_started', true, VideoChatStarted::class);
        $this->checkVarAndSet('video_chat_ended', true, VideoChatEnded::class);
        $this->checkVarAndSet('video_chat_participants_invited', true, VideoChatParticipantsInvited::class);
        $this->checkVarAndSet('web_app_data', true, WebAppData::class);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
    }

    /**
     * @return false|string
     */
    public function getCommand()
    {
        $textCommand = trim($this->text);
        (($at = strpos($textCommand, '@')) !== false) && ($textCommand = substr($textCommand, 0, $at));

        return $textCommand[0] === '/' ? @substr($textCommand, 1) : false;
    }

    /**
     * @param $command
     *
     * @return boolean
     */
    public function isCommand($command)
    {
        return $command === $this->getCommand();
    }
}
