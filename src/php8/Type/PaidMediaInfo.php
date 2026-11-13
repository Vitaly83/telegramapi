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
 * Describes the paid media added to a message.
 *
 * @see     https://core.telegram.org/bots/api#paidmediainfo
 *
 * @package Telegram\Type
 */
class PaidMediaInfo extends Generic
{
    /**
     * The number of Telegram Stars that must be paid to buy access to the media
     *
     * @var integer
     */
    protected ?int $star_count = null;

    /**
     * Information about the paid media
     *
     * @var PaidMedia[]
     */
    protected ?array $paid_media = null;

    /**
     * @return integer
     */
    public function getStarCount(): ?int
    {
        return $this->star_count;
    }

    /**
     * @param integer $star_count
     *
     * @return $this
     */
    public function setStarCount(?int $star_count): static
    {
        $this->star_count = $star_count;

        return $this;
    }

    /**
     * @return PaidMedia[]
     */
    public function getPaidMedia(): ?array
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMedia[] $paid_media
     *
     * @return $this
     */
    public function setPaidMedia(?array $paid_media): static
    {
        $this->paid_media = $paid_media;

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
        $this->checkVarAndSet('star_count');
        $this->checkVarArrayAndSet('paid_media', false, PaidMedia::class);
    }
}
