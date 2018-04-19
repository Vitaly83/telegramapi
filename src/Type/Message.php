<?php
/*
 * MIT License
 *
 * Copyright (c) 2017 Vitaly Khatlamadzhiyan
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
 * @package Telegram
 */
class Message extends Generic
{
    /**
     * Unique message identifier inside this chat
     *
     * @var integer
     */
    public $message_id;

    /**
     * Optional. Sender, can be empty for messages sent to channels
     *
     * @var User
     */
    public $from;

    /**
     * Date the message was sent in Unix time
     *
     * @var integer
     */
    public $date;

    /**
     * Conversation the message belongs to
     *
     * @var Chat
     */
    public $chat;

    /**
     * Optional. For forwarded messages, sender of the original message
     *
     * @var User
     */
    public $forward_from;

    /**
     * Optional. For messages forwarded from a channel, information about the original channel
     *
     * @var Chat
     */
    public $forward_from_chat;

    /**
     * Optional. For forwarded channel posts, identifier of the original message in the channel
     *
     * @var integer
     */
    public $forward_from_message_id;

    /**
     * Optional. For forwarded messages, date the original message was sent in Unix time
     *
     * @var integer
     */
    public $forward_date;

    /**
     * Optional. For replies, the original message. Note that the Message object in this field will not contain further reply_to_message fields even if it itself is a reply.
     *
     * @var Message
     */
    public $reply_to_message;

    /**
     * Optional. Date the message was last edited in Unix time
     *
     * @var integer
     */
    public $edit_date;

    /**
     * Optional. For text messages, the actual UTF-8 text of the message, 0-4096 characters.
     *
     * @var string
     */
    public $text;

    /**
     * Optional. For text messages, special entities like usernames, URLs, bot commands, etc. that appear in the text
     *
     * @var MessageEntity[]
     */
    public $entities;

    /**
     * Optional. Message is an audio file, information about the file
     *
     * @var Audio
     */
    public $audio;

    /**
     * Optional. Message is a general file, information about the file
     *
     * @var Document
     */
    public $document;

    /**
     * Optional. Message is a game, information about the game.
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    public $game;

    /**
     * Optional. Message is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    public $photo;

    /**
     * Optional. Message is a sticker, information about the sticker
     *
     * @var Sticker
     */
    public $sticker;

    /**
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    public $video;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    public $voice;

    /**
     * Optional. Caption for the document, photo or video, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    public $contact;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    public $location;

    /**
     * Optional. Message is a venue, information about the venue
     *
     * @var Venue
     */
    public $venue;

    /**
     * Optional. A new member was added to the group, information about them (this member may be the bot itself)
     *
     * @var User
     */
    public $new_chat_member;

    /**
     * Optional. A member was removed from the group, information about them (this member may be the bot itself)
     *
     * @var User
     */
    public $left_chat_member;

    /**
     * Optional. A chat title was changed to this value
     *
     * @var string
     */
    public $new_chat_title;

    /**
     * Optional. A chat photo was change to this value
     *
     * @var PhotoSize[]
     */
    public $new_chat_photo;

    /**
     * Optional. Service message: the chat photo was deleted
     *
     * @var boolean
     */
    public $delete_chat_photo = true;

    /**
     * Optional. Service message: the group has been created
     *
     * @var boolean
     */
    public $group_chat_created = true;

    /**
     * Optional. Service message: the supergroup has been created. This field can‘t be received in a message coming through updates, because bot can’t be a member of a supergroup when it is created. It can only be found in reply_to_message if someone replies to a very first message in a directly created supergroup.
     *
     * @var boolean
     */
    public $supergroup_chat_created = true;

    /**
     * Optional. Service message: the channel has been created. This field can‘t be received in a message coming through updates, because bot can’t be a member of a channel when it is created. It can only be found in reply_to_message if someone replies to a very first message in a channel.
     *
     * @var boolean
     */
    public $channel_chat_created = true;

    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may be greater than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But it smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    public $migrate_to_chat_id;

    /**
     * Optional. The supergroup has been migrated from a group with the specified identifier. This number may be greater than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But it smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    public $migrate_from_chat_id;

    /**
     * Optional. Specified message was pinned. Note that the Message object in this field will not contain further reply_to_message fields even if it is itself a reply.
     *
     * @var Message
     */
    public $pinned_message;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('message_id');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('chat', false, 'Chat');

        $this->checkVarAndSet('from', true, 'User');
        $this->checkVarAndSet('forward_from', true, 'User');
        $this->checkVarAndSet('forward_from_chat', true, 'Chat');
        $this->checkVarAndSet('forward_from_message_id', true);
        $this->checkVarAndSet('forward_date', true);
        $this->checkVarAndSet('reply_to_message', true, 'Message');
        $this->checkVarAndSet('edit_date', true);
        $this->checkVarAndSet('text', true);
        if ($this->checkVar('entities', true)) {
            $this->entities = array();
            foreach ($this->_data->entities as $entity) {
                $this->entities[] = new MessageEntity($entity);
            }
        }
        $this->checkVarAndSet('audio', true, 'Audio');
        $this->checkVarAndSet('document', true, 'Document');
        $this->checkVarAndSet('game', true, 'Game');
        if ($this->checkVar('photo', true)) {
            $this->photo = array();
            foreach ($this->_data->photo as $photo) {
                $this->photo[] = new PhotoSize($photo);
            }
        }
        $this->checkVarAndSet('sticker', true, 'Sticker');
        $this->checkVarAndSet('video', true, 'Video');
        $this->checkVarAndSet('voice', true, 'Voice');
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('contact', true, 'Contact');
        $this->checkVarAndSet('location', true, 'Location');
        $this->checkVarAndSet('venue', true, 'Venue');
        $this->checkVarAndSet('new_chat_member', true, 'User');
        $this->checkVarAndSet('left_chat_member', true, 'User');
        $this->checkVarAndSet('new_chat_title', true);
        if ($this->checkVar('new_chat_photo', true)) {
            $this->new_chat_photo = array();
            foreach ($this->_data->new_chat_photo as $new_chat_photo) {
                $this->new_chat_photo[] = new PhotoSize($new_chat_photo);
            }
        }
        $this->checkVarAndSet('delete_chat_photo', true);
        $this->checkVarAndSet('group_chat_created', true);
        $this->checkVarAndSet('supergroup_chat_created', true);
        $this->checkVarAndSet('channel_chat_created', true);
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('migrate_from_chat_id', true);
        $this->checkVarAndSet('pinned_message', true, 'Message');
    }

    /**
     * @param $command
     *
     * @return bool
     */
    public function isCommand($command) {
        $textCommand = trim($this->text);
        (($at = strpos($textCommand, '@')) !== false) && ($textCommand = substr($textCommand, 0, $at));
        return ('/' . $command) === $textCommand;
    }
}
