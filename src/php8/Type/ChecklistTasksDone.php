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
 * Describes a service message about checklist tasks marked as done or not done.
 *
 * @see     https://core.telegram.org/bots/api#checklisttasksdone
 *
 * @package Telegram\Type
 */
class ChecklistTasksDone extends Generic
{
    /**
     * Optional. Message containing the checklist whose tasks were marked as done or not done. Note that the Message
     * object in this field will not contain the reply_to_message field even if it itself is a reply.
     *
     * @var Message
     */
    protected ?Message $checklist_message = null;

    /**
     * Optional. Identifiers of the tasks that were marked as done
     *
     * @var integer[]
     */
    protected ?array $marked_as_done_task_ids = null;

    /**
     * Optional. Identifiers of the tasks that were marked as not done
     *
     * @var integer[]
     */
    protected ?array $marked_as_not_done_task_ids = null;

    /**
     * @return Message
     */
    public function getChecklistMessage(): ?Message
    {
        return $this->checklist_message;
    }

    /**
     * @param Message $checklist_message
     *
     * @return $this
     */
    public function setChecklistMessage(?Message $checklist_message): static
    {
        $this->checklist_message = $checklist_message;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getMarkedAsDoneTaskIds(): ?array
    {
        return $this->marked_as_done_task_ids;
    }

    /**
     * @param integer[] $marked_as_done_task_ids
     *
     * @return $this
     */
    public function setMarkedAsDoneTaskIds(?array $marked_as_done_task_ids): static
    {
        $this->marked_as_done_task_ids = $marked_as_done_task_ids;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getMarkedAsNotDoneTaskIds(): ?array
    {
        return $this->marked_as_not_done_task_ids;
    }

    /**
     * @param integer[] $marked_as_not_done_task_ids
     *
     * @return $this
     */
    public function setMarkedAsNotDoneTaskIds(?array $marked_as_not_done_task_ids): static
    {
        $this->marked_as_not_done_task_ids = $marked_as_not_done_task_ids;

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
        $this->checkVarAndSet('checklist_message', true, Message::class);
        $this->checkVarAndSet('marked_as_done_task_ids', true);
        $this->checkVarAndSet('marked_as_not_done_task_ids', true);
    }
}
