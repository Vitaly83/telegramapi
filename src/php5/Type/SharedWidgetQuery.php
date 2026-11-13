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
 * This object represents an incoming query from a forwarded message with a shared widget created by the bot. Use
 * answerWidgetQuery to answer the query. Each user can send at most 5 queries per 5 seconds to the bot from all its
 * widgets.
 *
 * @see     https://core.telegram.org/bots/api#sharedwidgetquery
 *
 * @package Telegram\Type
 */
class SharedWidgetQuery extends Generic
{
    /**
     * Unique identifier for this query
     *
     * @var string
     */
    protected $id;

    /**
     * Sender
     *
     * @var User
     */
    protected $from;

    /**
     * Type of the query
     *
     * @var WidgetQueryType
     */
    protected $type;

    /**
     * Data of the query, 1-64 bytes
     *
     * @var string
     */
    protected $data;

    /**
     * Unique identifier of the shared widget, which sent the query
     *
     * @var string
     */
    protected $widget_id;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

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
     * @return WidgetQueryType
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param WidgetQueryType $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getWidgetId()
    {
        return $this->widget_id;
    }

    /**
     * @param string $widget_id
     *
     * @return $this
     */
    public function setWidgetId($widget_id)
    {
        $this->widget_id = $widget_id;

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
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('type', false, WidgetQueryType::class);
        $this->checkVarAndSet('data');
        $this->checkVarAndSet('widget_id');
    }
}
