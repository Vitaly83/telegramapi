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
 * The background is filled using the selected color.
 *
 * @see     https://core.telegram.org/bots/api#backgroundfillsolid
 *
 * @package Telegram\Type
 */
class BackgroundFillSolid extends BackgroundFill
{
    /**
     * Type of the background fill, always “solid”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_SOLID;

    /**
     * The color of the background fill in the RGB24 format
     *
     * @var integer
     */
    protected ?int $color = null;

    /**
     * @return integer
     */
    public function getColor(): ?int
    {
        return $this->color;
    }

    /**
     * @param integer $color
     *
     * @return $this
     */
    public function setColor(?int $color): static
    {
        $this->color = $color;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('color');
    }
}
