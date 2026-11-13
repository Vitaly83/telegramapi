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
 * Represents a join request sent to a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatjoinrequest
 *
 * @package Telegram\Type
 */
class ChatJoinRequest extends Generic
{
    /**
     * Chat to which the request was sent
     *
     * @var Chat
     */
    protected $chat;

    /**
     * User that sent the join request
     *
     * @var User
     */
    protected $from;

    /**
     * Identifier of a private chat with the user who sent the join request. This number may have more than 32
     * significant bits and some programming languages may have difficulty/silent defects in interpreting it. But it has
     * at most 52 significant bits, so a 64-bit integer or double-precision float type are safe for storing this
     * identifier. The bot can use this identifier for 5 minutes to send messages until the join request is processed,
     * assuming no other administrator contacted the user.
     *
     * @var integer
     */
    protected $user_chat_id;

    /**
     * Date the request was sent in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Optional. Bio of the user
     *
     * @var string
     */
    protected $bio;

    /**
     * Optional. Chat invite link that was used by the user to send the join request
     *
     * @var ChatInviteLink
     */
    protected $invite_link;

    /**
     * Optional. Identifier of the join request query; for bots assigned to process join requests only. If present, then
     * the bot must call sendChatJoinRequestWebApp or directly call answerChatJoinRequestQuery within 10 seconds.
     *
     * @var string
     */
    protected $query_id;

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
     * @return integer
     */
    public function getUserChatId()
    {
        return $this->user_chat_id;
    }

    /**
     * @param integer $user_chat_id
     *
     * @return $this
     */
    public function setUserChatId($user_chat_id)
    {
        $this->user_chat_id = $user_chat_id;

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
     * @return ChatInviteLink
     */
    public function getInviteLink()
    {
        return $this->invite_link;
    }

    /**
     * @param ChatInviteLink $invite_link
     *
     * @return $this
     */
    public function setInviteLink($invite_link)
    {
        $this->invite_link = $invite_link;

        return $this;
    }

    /**
     * @return string
     */
    public function getQueryId()
    {
        return $this->query_id;
    }

    /**
     * @param string $query_id
     *
     * @return $this
     */
    public function setQueryId($query_id)
    {
        $this->query_id = $query_id;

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
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('user_chat_id');
        $this->checkVarAndSet('date');

        $this->checkVarAndSet('bio', true);
        $this->checkVarAndSet('invite_link', true, ChatInviteLink::class);
        $this->checkVarAndSet('query_id', true);
    }
}
