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
 * Describes a clickable area on a story media.
 *
 * @see     https://core.telegram.org/bots/api#storyarea
 *
 * @package Telegram\Type
 */
class StoryArea extends Generic
{
    /**
     * Position of the area
     *
     * @var AreaPosition
     */
    protected ?AreaPosition $position = null;

    /**
     * Type of the area
     *
     * @var StoryAreaType
     */
    protected StoryAreaType|stdClass|null $type = null;

    /**
     * @return AreaPosition
     */
    public function getPosition(): ?AreaPosition
    {
        return $this->position;
    }

    /**
     * @param AreaPosition $position
     *
     * @return $this
     */
    public function setPosition(?AreaPosition $position): static
    {
        $this->position = $position;

        return $this;
    }

    /**
     * @return StoryAreaType
     */
    public function getType(): StoryAreaType|stdClass|null
    {
        return $this->type;
    }

    /**
     * @param StoryAreaType $type
     *
     * @return $this
     */
    public function setType(StoryAreaType|stdClass|null $type): static
    {
        $this->type = $type;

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
        $this->checkVarAndSet('position', false, AreaPosition::class);
        $this->checkVarAndSet('type', false, StoryAreaType::class);
    }
}
