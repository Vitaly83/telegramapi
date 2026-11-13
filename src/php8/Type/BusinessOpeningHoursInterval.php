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
 * Describes an interval of time during which a business is open.
 *
 * @see     https://core.telegram.org/bots/api#businessopeninghoursinterval
 *
 * @package Telegram\Type
 */
class BusinessOpeningHoursInterval extends Generic
{
    /**
     * The minute's sequence number in a week, starting on Monday, marking the start of the time interval during which
     * the business is open; 0 - 7 * 24 * 60
     *
     * @var integer
     */
    protected ?int $opening_minute = null;

    /**
     * The minute's sequence number in a week, starting on Monday, marking the end of the time interval during which the
     * business is open; 0 - 8 * 24 * 60
     *
     * @var integer
     */
    protected ?int $closing_minute = null;

    /**
     * @return integer
     */
    public function getOpeningMinute(): ?int
    {
        return $this->opening_minute;
    }

    /**
     * @param integer $opening_minute
     *
     * @return $this
     */
    public function setOpeningMinute(?int $opening_minute): static
    {
        $this->opening_minute = $opening_minute;

        return $this;
    }

    /**
     * @return integer
     */
    public function getClosingMinute(): ?int
    {
        return $this->closing_minute;
    }

    /**
     * @param integer $closing_minute
     *
     * @return $this
     */
    public function setClosingMinute(?int $closing_minute): static
    {
        $this->closing_minute = $closing_minute;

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
        $this->checkVarAndSet('opening_minute');
        $this->checkVarAndSet('closing_minute');
    }
}
