<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
     * Optional. Sender, empty for messages sent to channels
     *
     * @var User
     */
    protected $from;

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
     * Optional. For replies, the original message. Note that the Message object in this field will not contain further
     * reply_to_message fields even if it itself is a reply.
     *
     * @var Message
     */
    protected $reply_to_message;

    /**
     * Optional. Date the message was last edited in Unix time
     *
     * @var integer
     */
    protected $edit_date;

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
     * Optional. For messages with a caption, special entities like usernames, URLs, bot commands, etc. that appear in
     * the caption
     *
     * @var MessageEntity[]
     */
    protected $caption_entities;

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
     * Optional. Message is an animation, information about the animation. For backward compatibility, when this field
     * is set, the document field will also be set
     *
     * @var Animation
     */
    protected $animation;

    /**
     * Optional. Message is a game, information about the game.
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    protected $game;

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
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    protected $video;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    protected $voice;

    /**
     * Optional. Message is a video note, information about the video message
     *
     * @var VideoNote
     */
    protected $video_note;

    /**
     * Optional. Caption for the animation, audio, document, photo, video or voice, 0-1024 characters
     *
     * @var string
     */
    protected $caption;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected $contact;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    protected $location;

    /**
     * Optional. Message is a venue, information about the venue
     *
     * @var Venue
     */
    protected $venue;

    /**
     * Optional. Message is a native poll, information about the poll
     *
     * @var Poll
     */
    protected $poll;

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
     * Optional. The domain name of the website on which the user has logged in.
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var string
     */
    protected $connected_website;

    /**
     * Optional. Telegram Passport data
     *
     * @var PassportData
     */
    protected $passport_data;

    /**
     * Optional. Inline keyboard attached to the message. "login_url" buttons are represented as ordinary "url" buttons.
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * @return int
     */
    public function getMessageId()
    {
        return $this->message_id;
    }

    /**
     * @return User
     */
    public function getFrom()
    {
        return $this->from;
    }

    /**
     * @return int
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @return User
     */
    public function getForwardFrom()
    {
        return $this->forward_from;
    }

    /**
     * @return Chat
     */
    public function getForwardFromChat()
    {
        return $this->forward_from_chat;
    }

    /**
     * @return int
     */
    public function getForwardFromMessageId()
    {
        return $this->forward_from_message_id;
    }

    /**
     * @return string
     */
    public function getForwardSignature()
    {
        return $this->forward_signature;
    }

    /**
     * @return string
     */
    public function getForwardSenderName()
    {
        return $this->forward_sender_name;
    }

    /**
     * @return int
     */
    public function getForwardDate()
    {
        return $this->forward_date;
    }

    /**
     * @return Message
     */
    public function getReplyToMessage()
    {
        return $this->reply_to_message;
    }

    /**
     * @return int
     */
    public function getEditDate()
    {
        return $this->edit_date;
    }

    /**
     * @return string
     */
    public function getMediaGroupId()
    {
        return $this->media_group_id;
    }

    /**
     * @return string
     */
    public function getAuthorSignature()
    {
        return $this->author_signature;
    }

    /**
     * @return string
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @return MessageEntity[]
     */
    public function getEntities()
    {
        return $this->entities;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities()
    {
        return $this->caption_entities;
    }

    /**
     * @return Audio
     */
    public function getAudio()
    {
        return $this->audio;
    }

    /**
     * @return Document
     */
    public function getDocument()
    {
        return $this->document;
    }

    /**
     * @return Animation
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @return Game
     */
    public function getGame()
    {
        return $this->game;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @return Sticker
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @return Video
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * @return Voice
     */
    public function getVoice()
    {
        return $this->voice;
    }

    /**
     * @return VideoNote
     */
    public function getVideoNote()
    {
        return $this->video_note;
    }

    /**
     * @return string
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @return Contact
     */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * @return Location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * @return Venue
     */
    public function getVenue()
    {
        return $this->venue;
    }

    /**
     * @return Poll
     */
    public function getPoll()
    {
        return $this->poll;
    }

    /**
     * @return User[]
     */
    public function getNewChatMembers()
    {
        return $this->new_chat_members;
    }

    /**
     * @return User
     */
    public function getLeftChatMember()
    {
        return $this->left_chat_member;
    }

    /**
     * @return string
     */
    public function getNewChatTitle()
    {
        return $this->new_chat_title;
    }

    /**
     * @return PhotoSize[]
     */
    public function getNewChatPhoto()
    {
        return $this->new_chat_photo;
    }

    /**
     * @return bool
     */
    public function isDeleteChatPhoto()
    {
        return $this->delete_chat_photo;
    }

    /**
     * @return bool
     */
    public function isGroupChatCreated()
    {
        return $this->group_chat_created;
    }

    /**
     * @return bool
     */
    public function isSupergroupChatCreated()
    {
        return $this->supergroup_chat_created;
    }

    /**
     * @return bool
     */
    public function isChannelChatCreated()
    {
        return $this->channel_chat_created;
    }

    /**
     * @return int
     */
    public function getMigrateToChatId()
    {
        return $this->migrate_to_chat_id;
    }

    /**
     * @return int
     */
    public function getMigrateFromChatId()
    {
        return $this->migrate_from_chat_id;
    }

    /**
     * @return Message
     */
    public function getPinnedMessage()
    {
        return $this->pinned_message;
    }

    /**
     * @return Invoice
     */
    public function getInvoice()
    {
        return $this->invoice;
    }

    /**
     * @return SuccessfulPayment
     */
    public function getSuccessfulPayment()
    {
        return $this->successful_payment;
    }

    /**
     * @return string
     */
    public function getConnectedWebsite()
    {
        return $this->connected_website;
    }

    /**
     * @return PassportData
     */
    public function getPassportData()
    {
        return $this->passport_data;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws \Telegram\Exception
     */
    public function _check()
    {
        $this->checkVarAndSet('message_id');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('chat', false, Chat::class);

        $this->checkVarAndSet('from', true, User::class);
        $this->checkVarAndSet('forward_from', true, User::class);
        $this->checkVarAndSet('forward_from_chat', true, Chat::class);
        $this->checkVarAndSet('forward_from_message_id', true);
        $this->checkVarAndSet('forward_signature', true);
        $this->checkVarAndSet('forward_sender_name', true);
        $this->checkVarAndSet('forward_date', true);
        $this->checkVarAndSet('reply_to_message', true, Message::class);
        $this->checkVarAndSet('edit_date', true);
        $this->checkVarAndSet('media_group_id', true);
        $this->checkVarAndSet('author_signature', true);
        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('audio', true, Audio::class);
        $this->checkVarAndSet('document', true, Document::class);
        $this->checkVarAndSet('animation', true, Animation::class);
        $this->checkVarAndSet('game', true, Game::class);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
        $this->checkVarAndSet('sticker', true, Sticker::class);
        $this->checkVarAndSet('video', true, Video::class);
        $this->checkVarAndSet('voice', true, Voice::class);
        $this->checkVarAndSet('video_note', true, VideoNote::class);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('contact', true, Contact::class);
        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarAndSet('venue', true, Venue::class);
        $this->checkVarAndSet('poll', true, Poll::class);
        $this->checkVarArrayAndSet('new_chat_members', true, User::class);
        $this->checkVarAndSet('left_chat_member', true, User::class);
        $this->checkVarAndSet('new_chat_title', true);
        $this->checkVarArrayAndSet('new_chat_photo', true, PhotoSize::class);
        $this->checkVarAndSet('delete_chat_photo', true);
        $this->checkVarAndSet('group_chat_created', true);
        $this->checkVarAndSet('supergroup_chat_created', true);
        $this->checkVarAndSet('channel_chat_created', true);
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('migrate_from_chat_id', true);
        $this->checkVarAndSet('pinned_message', true, Message::class);
        $this->checkVarAndSet('invoice', true, Invoice::class);
        $this->checkVarAndSet('successful_payment', true, SuccessfulPayment::class);
        $this->checkVarAndSet('connected_website', true);
        $this->checkVarAndSet('passport_data', true, PassportData::class);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
    }

    /**
     * @param $command
     *
     * @return bool
     */
    public function isCommand($command)
    {
        $textCommand = trim($this->text);
        (($at = strpos($textCommand, '@')) !== false) && ($textCommand = substr($textCommand, 0, $at));
        return ('/' . $command) === $textCommand;
    }
}
