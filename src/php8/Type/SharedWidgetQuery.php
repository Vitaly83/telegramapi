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
    protected ?string $id = null;

    /**
     * Sender
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Type of the query
     *
     * @var WidgetQueryType
     */
    protected WidgetQueryType|stdClass|null $type = null;

    /**
     * Data of the query, 1-64 bytes
     *
     * @var string
     */
    protected ?string $data = null;

    /**
     * Unique identifier of the shared widget, which sent the query
     *
     * @var string
     */
    protected ?string $widget_id = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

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
     * @return WidgetQueryType
     */
    public function getType(): WidgetQueryType|stdClass|null
    {
        return $this->type;
    }

    /**
     * @param WidgetQueryType $type
     *
     * @return $this
     */
    public function setType(WidgetQueryType|stdClass|null $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getData(): ?string
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData(?string $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getWidgetId(): ?string
    {
        return $this->widget_id;
    }

    /**
     * @param string $widget_id
     *
     * @return $this
     */
    public function setWidgetId(?string $widget_id): static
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
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('type', false, WidgetQueryType::class);
        $this->checkVarAndSet('data');
        $this->checkVarAndSet('widget_id');
    }
}
