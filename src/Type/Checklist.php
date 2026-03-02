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
 * Describes a checklist.
 *
 * @see     https://core.telegram.org/bots/api#checklist
 *
 * @package Telegram\Type
 */
class Checklist extends Generic
{
    /**
     * Title of the checklist
     *
     * @var string
     */
    protected $title;

    /**
     * Optional. Special entities that appear in the checklist title
     *
     * @var MessageEntity[]
     */
    protected $title_entities;

    /**
     * List of tasks in the checklist
     *
     * @var ChecklistTask[]
     */
    protected $tasks;

    /**
     * Optional. True, if users other than the creator of the list can add tasks to the list
     *
     * @var boolean
     */
    protected $others_can_add_tasks = true;

    /**
     * Optional. True, if users other than the creator of the list can mark tasks as done or not done
     *
     * @var boolean
     */
    protected $others_can_mark_tasks_as_done = true;

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getTitleEntities()
    {
        return $this->title_entities;
    }

    /**
     * @param MessageEntity[] $title_entities
     *
     * @return $this
     */
    public function setTitleEntities($title_entities)
    {
        $this->title_entities = $title_entities;

        return $this;
    }

    /**
     * @return $thisTask[]
     */
    public function getTasks()
    {
        return $this->tasks;
    }

    /**
     * @param ChecklistTask[] $tasks
     *
     * @return $this
     */
    public function setTasks($tasks)
    {
        $this->tasks = $tasks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOthersCanAddTasks()
    {
        return $this->others_can_add_tasks;
    }

    /**
     * @param boolean $others_can_add_tasks
     *
     * @return $this
     */
    public function setOthersCanAddTasks($others_can_add_tasks)
    {
        $this->others_can_add_tasks = $others_can_add_tasks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOthersCanMarkTasksAsDone()
    {
        return $this->others_can_mark_tasks_as_done;
    }

    /**
     * @param boolean $others_can_mark_tasks_as_done
     *
     * @return $this
     */
    public function setOthersCanMarkTasksAsDone($others_can_mark_tasks_as_done)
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
    protected function _check()
    {
        $this->checkVarAndSet('title');
        $this->checkVarArrayAndSet('tasks', false, ChecklistTask::class);

        $this->checkVarArrayAndSet('title_entities', true, MessageEntity::class);
        $this->checkVarAndSet('others_can_add_tasks', true);
        $this->checkVarAndSet('others_can_mark_tasks_as_done', true);
    }
}
