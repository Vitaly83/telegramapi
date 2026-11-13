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
 * This object contains information about one answer option in a poll.
 *
 * @see     https://core.telegram.org/bots/api#polloption
 *
 * @package Telegram\Type
 */
class PollOption extends Generic
{
    /**
     * Unique identifier of the option, persistent on option addition and deletion
     *
     * @var string
     */
    protected ?string $persistent_id = null;

    /**
     * Option text, 1-100 characters
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Special entities that appear in the option text. Currently, only custom emoji entities are allowed in
     * poll option texts
     *
     * @var MessageEntity[]
     */
    protected ?array $text_entities = null;

    /**
     * Optional. Media added to the poll option
     *
     * @var PollMedia
     */
    protected ?PollMedia $media = null;

    /**
     * Number of users who voted for this option; may be 0 if unknown
     *
     * @var integer
     */
    protected ?int $voter_count = null;

    /**
     * Optional. User who added the option; omitted if the option wasn't added by a user after poll creation
     *
     * @var User
     */
    protected ?User $added_by_user = null;

    /**
     * Optional. Chat that added the option; omitted if the option wasn't added by a chat after poll creation
     *
     * @var Chat
     */
    protected ?Chat $added_by_chat = null;

    /**
     * Optional. Point in time (Unix timestamp) when the option was added; omitted if the option existed in the original
     * poll
     *
     * @var integer
     */
    protected ?int $addition_date = null;

    /**
     * @return string
     */
    public function getPersistentId(): ?string
    {
        return $this->persistent_id;
    }

    /**
     * @param string $persistent_id
     *
     * @return $this
     */
    public function setPersistentId(?string $persistent_id): static
    {
        $this->persistent_id = $persistent_id;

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
    public function getTextEntities(): ?array
    {
        return $this->text_entities;
    }

    /**
     * @param MessageEntity[] $text_entities
     *
     * @return $this
     */
    public function setTextEntities(?array $text_entities): static
    {
        $this->text_entities = $text_entities;

        return $this;
    }

    /**
     * @return PollMedia
     */
    public function getMedia(): ?PollMedia
    {
        return $this->media;
    }

    /**
     * @param PollMedia $media
     *
     * @return $this
     */
    public function setMedia(?PollMedia $media): static
    {
        $this->media = $media;

        return $this;
    }

    /**
     * @return integer
     */
    public function getVoterCount(): ?int
    {
        return $this->voter_count;
    }

    /**
     * @param integer $voter_count
     *
     * @return $this
     */
    public function setVoterCount(?int $voter_count): static
    {
        $this->voter_count = $voter_count;

        return $this;
    }

    /**
     * @return User
     */
    public function getAddedByUser(): ?User
    {
        return $this->added_by_user;
    }

    /**
     * @param User $added_by_user
     *
     * @return $this
     */
    public function setAddedByUser(?User $added_by_user): static
    {
        $this->added_by_user = $added_by_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getAddedByChat(): ?Chat
    {
        return $this->added_by_chat;
    }

    /**
     * @param Chat $added_by_chat
     *
     * @return $this
     */
    public function setAddedByChat(?Chat $added_by_chat): static
    {
        $this->added_by_chat = $added_by_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAdditionDate(): ?int
    {
        return $this->addition_date;
    }

    /**
     * @param integer $addition_date
     *
     * @return $this
     */
    public function setAdditionDate(?int $addition_date): static
    {
        $this->addition_date = $addition_date;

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
        $this->checkVarAndSet('persistent_id');
        $this->checkVarAndSet('text');
        $this->checkVarAndSet('voter_count');

        $this->checkVarArrayAndSet('text_entities', true, MessageEntity::class);
        $this->checkVarAndSet('media', true, PollMedia::class);
        $this->checkVarAndSet('added_by_user', true, User::class);
        $this->checkVarAndSet('added_by_chat', true, Chat::class);
        $this->checkVarAndSet('addition_date', true);
    }
}
