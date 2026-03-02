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
 * This object represents changes in the status of a chat member.
 *
 * @see     https://core.telegram.org/bots/api#chatmemberupdated
 *
 * @package Telegram\Type
 */
class ChatMemberUpdated extends Generic
{
    /**
     * Chat the user belongs to
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Performer of the action, which resulted in the change
     *
     * @var User
     */
    protected $from;

    /**
     * Date the change was done in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Previous information about the chat member
     *
     * @var ChatMember
     */
    protected $old_chat_member;

    /**
     * New information about the chat member
     *
     * @var ChatMember
     */
    protected $new_chat_member;

    /**
     * Optional. Chat invite link, which was used by the user to join the chat; for joining by invite link events only.
     *
     * @var ChatInviteLink
     */
    protected $invite_link;

    /**
     * Optional. True, if the user joined the chat after sending a direct join request without using an invite link and
     * being approved by an administrator
     *
     * @var boolean
     */
    protected $via_join_request;

    /**
     * Optional. True, if the user joined the chat via a chat folder invite link
     *
     * @var boolean
     */
    protected $via_chat_folder_invite_link;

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
     * @return ChatMember
     */
    public function getOldChatMember()
    {
        return $this->old_chat_member;
    }

    /**
     * @param ChatMember $old_chat_member
     *
     * @return $this
     */
    public function setOldChatMember($old_chat_member)
    {
        $this->old_chat_member = $old_chat_member;

        return $this;
    }

    /**
     * @return ChatMember
     */
    public function getNewChatMember()
    {
        return $this->new_chat_member;
    }

    /**
     * @param ChatMember $new_chat_member
     *
     * @return $this
     */
    public function setNewChatMember($new_chat_member)
    {
        $this->new_chat_member = $new_chat_member;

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
     * @return boolean
     */
    public function isViaJoinRequest()
    {
        return $this->via_join_request;
    }

    /**
     * @param boolean $via_join_request
     *
     * @return $this
     */
    public function setViaJoinRequest($via_join_request)
    {
        $this->via_join_request = $via_join_request;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isViaChatFolderInviteLink()
    {
        return $this->via_chat_folder_invite_link;
    }

    /**
     * @param boolean $via_chat_folder_invite_link
     *
     * @return $this
     */
    public function setViaChatFolderInviteLink($via_chat_folder_invite_link)
    {
        $this->via_chat_folder_invite_link = $via_chat_folder_invite_link;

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
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('old_chat_member', false, ChatMember::class);
        $this->checkVarAndSet('new_chat_member', false, ChatMember::class);

        $this->checkVarAndSet('invite_link', true, ChatInviteLink::class);
        $this->checkVarAndSet('via_join_request', true);
        $this->checkVarAndSet('via_chat_folder_invite_link', true);
    }
}
