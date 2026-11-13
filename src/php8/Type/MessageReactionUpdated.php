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
 * This object represents a change of a reaction on a message performed by a user.
 *
 * @see     https://core.telegram.org/bots/api#messagereactionupdated
 *
 * @package Telegram\Type
 */
class MessageReactionUpdated extends Generic
{
    /**
     * The chat containing the message the user reacted to
     *
     * @var Chat
     */
    protected ?Chat $chat = null;

    /**
     * Unique identifier of the message inside the chat
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * Optional. The user that changed the reaction, if the user isn't anonymous
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Optional. The chat on behalf of which the reaction was changed, if the user is anonymous
     *
     * @var Chat
     */
    protected ?Chat $actor_chat = null;

    /**
     * Date of the change in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Previous list of reaction types that were set by the user
     *
     * @var ReactionType[]
     */
    protected ?array $old_reaction = null;

    /**
     * New list of reaction types that have been set by the user
     *
     * @var ReactionType[]
     */
    protected ?array $new_reaction = null;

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
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getActorChat(): ?Chat
    {
        return $this->actor_chat;
    }

    /**
     * @param Chat $actor_chat
     *
     * @return $this
     */
    public function setActorChat(?Chat $actor_chat): static
    {
        $this->actor_chat = $actor_chat;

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
     * @return ReactionType[]
     */
    public function getOldReaction(): ?array
    {
        return $this->old_reaction;
    }

    /**
     * @param ReactionType[] $old_reaction
     *
     * @return $this
     */
    public function setOldReaction(?array $old_reaction): static
    {
        $this->old_reaction = $old_reaction;

        return $this;
    }

    /**
     * @return ReactionType[]
     */
    public function getNewReaction(): ?array
    {
        return $this->new_reaction;
    }

    /**
     * @param ReactionType[] $new_reaction
     *
     * @return $this
     */
    public function setNewReaction(?array $new_reaction): static
    {
        $this->new_reaction = $new_reaction;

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
        $this->checkVarAndSet('message_id');
        $this->checkVarAndSet('date');
        $this->checkVarArrayAndSet('old_reaction', false, ReactionType::class);
        $this->checkVarArrayAndSet('new_reaction', false, ReactionType::class);

        $this->checkVarAndSet('user', true, User::class);
        $this->checkVarAndSet('actor_chat', true, Chat::class);
    }
}
