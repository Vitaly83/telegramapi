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
 * Describes a checklist to create.
 *
 * @see     https://core.telegram.org/bots/api#inputchecklist
 *
 * @package Telegram\Type
 */
class InputChecklist extends Generic
{
    /**
     * Title of the checklist; 1-255 characters after entities parsing
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. Mode for parsing entities in the title. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $parse_mode = null;

    /**
     * Optional. List of special entities that appear in the title, which can be specified instead of parse_mode.
     * Currently, only bold, italic, underline, strikethrough, spoiler, custom_emoji, and date_time entities are
     * allowed.
     *
     * @var MessageEntity[]
     */
    protected ?array $title_entities = null;

    /**
     * List of 1-30 tasks in the checklist
     *
     * @var InputChecklistTask[]
     */
    protected ?array $tasks = null;

    /**
     * Optional. Pass True if other users can add tasks to the checklist
     *
     * @var boolean
     */
    protected ?bool $others_can_add_tasks = null;

    /**
     * Optional. Pass True if other users can mark tasks as done or not done in the checklist
     *
     * @var boolean
     */
    protected ?bool $others_can_mark_tasks_as_done = null;

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode(): ?string
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return $this
     */
    public function setParseMode(?string $parse_mode): static
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getTitleEntities(): ?array
    {
        return $this->title_entities;
    }

    /**
     * @param MessageEntity[] $title_entities
     *
     * @return $this
     */
    public function setTitleEntities(?array $title_entities): static
    {
        $this->title_entities = $title_entities;

        return $this;
    }

    /**
     * @return InputChecklistTask[]
     */
    public function getTasks(): ?array
    {
        return $this->tasks;
    }

    /**
     * @param InputChecklistTask[] $tasks
     *
     * @return $this
     */
    public function setTasks(?array $tasks): static
    {
        $this->tasks = $tasks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOthersCanAddTasks(): ?bool
    {
        return $this->others_can_add_tasks;
    }

    /**
     * @param boolean $others_can_add_tasks
     *
     * @return $this
     */
    public function setOthersCanAddTasks(?bool $others_can_add_tasks): static
    {
        $this->others_can_add_tasks = $others_can_add_tasks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOthersCanMarkTasksAsDone(): ?bool
    {
        return $this->others_can_mark_tasks_as_done;
    }

    /**
     * @param boolean $others_can_mark_tasks_as_done
     *
     * @return $this
     */
    public function setOthersCanMarkTasksAsDone(?bool $others_can_mark_tasks_as_done): static
    {
        $this->others_can_mark_tasks_as_done = $others_can_mark_tasks_as_done;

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
        $this->checkVarAndSet('title');
        $this->checkVarArrayAndSet('tasks', false, InputChecklistTask::class);

        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('title_entities', true, MessageEntity::class);
        $this->checkVarAndSet('others_can_add_tasks', true);
        $this->checkVarAndSet('others_can_mark_tasks_as_done', true);
    }
}
