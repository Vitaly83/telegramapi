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
    protected $id;

    /**
     * Text of the task
     *
     * @var string
     */
    protected $text;

    /**
     * Optional. Special entities that appear in the task text
     *
     * @var MessageEntity[]
     */
    protected $text_entities;

    /**
     * Optional. User that completed the task; omitted if the task wasn't completed by a user
     *
     * @var User
     */
    protected $completed_by_user;

    /**
     * Optional. Chat that completed the task; omitted if the task wasn't completed by a chat
     *
     * @var Chat
     */
    protected $completed_by_chat;

    /**
     * Optional. Point in time (Unix timestamp) when the task was completed; 0 if the task wasn't completed
     *
     * @var integer
     */
    protected $completion_date;

    /**
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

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
    public function getTextEntities()
    {
        return $this->text_entities;
    }

    /**
     * @param MessageEntity[] $text_entities
     *
     * @return $this
     */
    public function setTextEntities($text_entities)
    {
        $this->text_entities = $text_entities;

        return $this;
    }

    /**
     * @return User
     */
    public function getCompletedByUser()
    {
        return $this->completed_by_user;
    }

    /**
     * @param User $completed_by_user
     *
     * @return $this
     */
    public function setCompletedByUser($completed_by_user)
    {
        $this->completed_by_user = $completed_by_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getCompletedByChat()
    {
        return $this->completed_by_chat;
    }

    /**
     * @param Chat $completed_by_chat
     *
     * @return $this
     */
    public function setCompletedByChat($completed_by_chat)
    {
        $this->completed_by_chat = $completed_by_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCompletionDate()
    {
        return $this->completion_date;
    }

    /**
     * @param integer $completion_date
     *
     * @return $this
     */
    public function setCompletionDate($completion_date)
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
    protected function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('text');

        $this->checkVarArrayAndSet('text_entities', true, MessageEntity::class);
        $this->checkVarAndSet('completed_by_user', true, User::class);
        $this->checkVarAndSet('completed_by_chat', true, Chat::class);
        $this->checkVarAndSet('completion_date', true);
    }
}
