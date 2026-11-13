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
 * Describes the birthdate of a user.
 *
 * @see     https://core.telegram.org/bots/api#birthdate
 *
 * @package Telegram\Type
 */
class Birthdate extends Generic
{
    /**
     * Day of the user's birth; 1-31
     *
     * @var integer
     */
    protected ?int $day = null;

    /**
     * Month of the user's birth; 1-12
     *
     * @var integer
     */
    protected ?int $month = null;

    /**
     * Optional. Year of the user's birth
     *
     * @var integer
     */
    protected ?int $year = null;

    /**
     * @return integer
     */
    public function getDay(): ?int
    {
        return $this->day;
    }

    /**
     * @param integer $day
     *
     * @return $this
     */
    public function setDay(?int $day): static
    {
        $this->day = $day;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMonth(): ?int
    {
        return $this->month;
    }

    /**
     * @param integer $month
     *
     * @return $this
     */
    public function setMonth(?int $month): static
    {
        $this->month = $month;

        return $this;
    }

    /**
     * @return integer
     */
    public function getYear(): ?int
    {
        return $this->year;
    }

    /**
     * @param integer $year
     *
     * @return $this
     */
    public function setYear(?int $year): static
    {
        $this->year = $year;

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
        $this->checkVarAndSet('day');
        $this->checkVarAndSet('month');

        $this->checkVarAndSet('year', true);
    }
}
