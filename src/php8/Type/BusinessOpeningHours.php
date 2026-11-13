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
 * Describes the opening hours of a business.
 *
 * @see     https://core.telegram.org/bots/api#businessopeninghours
 *
 * @package Telegram\Type
 */
class BusinessOpeningHours extends Generic
{
    /**
     * Unique name of the time zone for which the opening hours are defined
     *
     * @var string
     */
    protected ?string $time_zone_name = null;

    /**
     * List of time intervals describing business opening hours
     *
     * @var BusinessOpeningHoursInterval[]
     */
    protected ?array $opening_hours = null;

    /**
     * @return string
     */
    public function getTimeZoneName(): ?string
    {
        return $this->time_zone_name;
    }

    /**
     * @param string $time_zone_name
     *
     * @return $this
     */
    public function setTimeZoneName(?string $time_zone_name): static
    {
        $this->time_zone_name = $time_zone_name;

        return $this;
    }

    /**
     * @return BusinessOpeningHoursInterval[]
     */
    public function getOpeningHours(): ?array
    {
        return $this->opening_hours;
    }

    /**
     * @param BusinessOpeningHoursInterval[] $opening_hours
     *
     * @return $this
     */
    public function setOpeningHours(?array $opening_hours): static
    {
        $this->opening_hours = $opening_hours;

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
        $this->checkVarAndSet('time_zone_name');
        $this->checkVarArrayAndSet('opening_hours', false, BusinessOpeningHoursInterval::class);
    }
}
