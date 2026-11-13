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
    protected ?Chat $chat = null;

    /**
     * Performer of the action, which resulted in the change
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Date the change was done in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Previous information about the chat member
     *
     * @var ChatMember
     */
    protected ChatMember|stdClass|null $old_chat_member = null;

    /**
     * New information about the chat member
     *
     * @var ChatMember
     */
    protected ChatMember|stdClass|null $new_chat_member = null;

    /**
     * Optional. Chat invite link, which was used by the user to join the chat; for joining by invite link events only
     *
     * @var ChatInviteLink
     */
    protected ?ChatInviteLink $invite_link = null;

    /**
     * Optional. True, if the user joined the chat after sending a direct join request without using an invite link and
     * being approved by an administrator
     *
     * @var boolean
     */
    protected ?bool $via_join_request = null;

    /**
     * Optional. True, if the user joined the chat via a chat folder invite link
     *
     * @var boolean
     */
    protected ?bool $via_chat_folder_invite_link = null;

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
     * @return ChatMember
     */
    public function getOldChatMember(): ChatMember|stdClass|null
    {
        return $this->old_chat_member;
    }

    /**
     * @param ChatMember $old_chat_member
     *
     * @return $this
     */
    public function setOldChatMember(ChatMember|stdClass|null $old_chat_member): static
    {
        $this->old_chat_member = $old_chat_member;

        return $this;
    }

    /**
     * @return ChatMember
     */
    public function getNewChatMember(): ChatMember|stdClass|null
    {
        return $this->new_chat_member;
    }

    /**
     * @param ChatMember $new_chat_member
     *
     * @return $this
     */
    public function setNewChatMember(ChatMember|stdClass|null $new_chat_member): static
    {
        $this->new_chat_member = $new_chat_member;

        return $this;
    }

    /**
     * @return ChatInviteLink
     */
    public function getInviteLink(): ?ChatInviteLink
    {
        return $this->invite_link;
    }

    /**
     * @param ChatInviteLink $invite_link
     *
     * @return $this
     */
    public function setInviteLink(?ChatInviteLink $invite_link): static
    {
        $this->invite_link = $invite_link;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isViaJoinRequest(): ?bool
    {
        return $this->via_join_request;
    }

    /**
     * @param boolean $via_join_request
     *
     * @return $this
     */
    public function setViaJoinRequest(?bool $via_join_request): static
    {
        $this->via_join_request = $via_join_request;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isViaChatFolderInviteLink(): ?bool
    {
        return $this->via_chat_folder_invite_link;
    }

    /**
     * @param boolean $via_chat_folder_invite_link
     *
     * @return $this
     */
    public function setViaChatFolderInviteLink(?bool $via_chat_folder_invite_link): static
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
    #[\Override]
    protected function _check(): void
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
