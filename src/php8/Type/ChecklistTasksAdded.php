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
 * Describes a service message about tasks added to a checklist.
 *
 * @see     https://core.telegram.org/bots/api#checklisttasksadded
 *
 * @package Telegram\Type
 */
class ChecklistTasksAdded extends Generic
{
    /**
     * Optional. Message containing the checklist to which the tasks were added. Note that the Message object in this
     * field will not contain the reply_to_message field even if it itself is a reply.
     *
     * @var Message
     */
    protected ?Message $checklist_message = null;

    /**
     * List of tasks added to the checklist
     *
     * @var ChecklistTask[]
     */
    protected ?array $tasks = null;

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
     * @return ChecklistTask[]
     */
    public function getTasks(): ?array
    {
        return $this->tasks;
    }

    /**
     * @param ChecklistTask[] $tasks
     *
     * @return $this
     */
    public function setTasks(?array $tasks): static
    {
        $this->tasks = $tasks;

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
        $this->checkVarArrayAndSet('tasks', false, ChecklistTask::class);

        $this->checkVarAndSet('checklist_message', true, Message::class);
    }
}
