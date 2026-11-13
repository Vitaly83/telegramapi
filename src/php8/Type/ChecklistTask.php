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
 * Describes a task in a checklist.
 *
 * @see     https://core.telegram.org/bots/api#checklisttask
 *
 * @package Telegram\Type
 */
class ChecklistTask extends Generic
{
    /**
     * Unique identifier of the task
     *
     * @var integer
     */
    protected ?int $id = null;

    /**
     * Text of the task
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Special entities that appear in the task text
     *
     * @var MessageEntity[]
     */
    protected ?array $text_entities = null;

    /**
     * Optional. User that completed the task; omitted if the task wasn't completed by a user
     *
     * @var User
     */
    protected ?User $completed_by_user = null;

    /**
     * Optional. Chat that completed the task; omitted if the task wasn't completed by a chat
     *
     * @var Chat
     */
    protected ?Chat $completed_by_chat = null;

    /**
     * Optional. Point in time (Unix timestamp) when the task was completed; 0 if the task wasn't completed
     *
     * @var integer
     */
    protected ?int $completion_date = null;

    /**
     * @return integer
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        $this->id = $id;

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
     * @return User
     */
    public function getCompletedByUser(): ?User
    {
        return $this->completed_by_user;
    }

    /**
     * @param User $completed_by_user
     *
     * @return $this
     */
    public function setCompletedByUser(?User $completed_by_user): static
    {
        $this->completed_by_user = $completed_by_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getCompletedByChat(): ?Chat
    {
        return $this->completed_by_chat;
    }

    /**
     * @param Chat $completed_by_chat
     *
     * @return $this
     */
    public function setCompletedByChat(?Chat $completed_by_chat): static
    {
        $this->completed_by_chat = $completed_by_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCompletionDate(): ?int
    {
        return $this->completion_date;
    }

    /**
     * @param integer $completion_date
     *
     * @return $this
     */
    public function setCompletionDate(?int $completion_date): static
    {
        $this->completion_date = $completion_date;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('text');

        $this->checkVarArrayAndSet('text_entities', true, MessageEntity::class);
        $this->checkVarAndSet('completed_by_user', true, User::class);
        $this->checkVarAndSet('completed_by_chat', true, Chat::class);
        $this->checkVarAndSet('completion_date', true);
    }
}
