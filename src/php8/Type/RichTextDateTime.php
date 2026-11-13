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
 * Formatted date and time.
 *
 * @see     https://core.telegram.org/bots/api#richtextdatetime
 *
 * @package Telegram\Type
 */
class RichTextDateTime extends RichText
{
    /**
     * Type of the rich text, always “date_time”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_DATE_TIME;

    /**
     * The text
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * The Unix time associated with the entity
     *
     * @var integer
     */
    protected ?int $unix_time = null;

    /**
     * The string that defines the formatting of the date and time. See date-time entity formatting for more details.
     *
     * @see https://core.telegram.org/bots/api#date-time-entity-formatting
     *
     * @var string
     */
    protected ?string $date_time_format = null;

    /**
     * @return RichText
     */
    public function getText(): RichText|stdClass|null
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText(RichText|stdClass|null $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnixTime(): ?int
    {
        return $this->unix_time;
    }

    /**
     * @param integer $unix_time
     *
     * @return $this
     */
    public function setUnixTime(?int $unix_time): static
    {
        $this->unix_time = $unix_time;

        return $this;
    }

    /**
     * @return string
     */
    public function getDateTimeFormat(): ?string
    {
        return $this->date_time_format;
    }

    /**
     * @param string $date_time_format
     *
     * @return $this
     */
    public function setDateTimeFormat(?string $date_time_format): static
    {
        $this->date_time_format = $date_time_format;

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
        $this->checkVarAndSet('text', false, RichText::class);
        $this->checkVarAndSet('unix_time');
        $this->checkVarAndSet('date_time_format');
    }
}
