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
 * Contains information about a suggested post.
 *
 * @see     https://core.telegram.org/bots/api#suggestedpostinfo
 *
 * @package Telegram\Type
 */
class SuggestedPostInfo extends Generic
{
    const string STATE_PENDING  = 'pending';
    const string STATE_APPROVED = 'approved';
    const string STATE_DECLINED = 'declined';

    /**
     * State of the suggested post. Currently, it can be one of “pending”, “approved”, “declined”.
     *
     * @var string
     */
    protected ?string $state = null;

    /**
     * Optional. Proposed price of the post. If the field is omitted, then the post is unpaid.
     *
     * @var SuggestedPostPrice
     */
    protected ?SuggestedPostPrice $price = null;

    /**
     * Optional. Proposed send date of the post. If the field is omitted, then the post can be published at any time
     * within 30 days at the sole discretion of the user or administrator who approves it.
     *
     * @var integer
     */
    protected ?int $send_date = null;

    /**
     * @return string
     */
    public function getState(): ?string
    {
        return $this->state;
    }

    /**
     * @param string $state
     *
     * @return $this
     */
    public function setState(?string $state): static
    {
        $this->state = $state;

        return $this;
    }

    /**
     * @return SuggestedPostPrice
     */
    public function getPrice(): ?SuggestedPostPrice
    {
        return $this->price;
    }

    /**
     * @param SuggestedPostPrice $price
     *
     * @return $this
     */
    public function setPrice(?SuggestedPostPrice $price): static
    {
        $this->price = $price;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSendDate(): ?int
    {
        return $this->send_date;
    }

    /**
     * @param integer $send_date
     *
     * @return $this
     */
    public function setSendDate(?int $send_date): static
    {
        $this->send_date = $send_date;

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
        $this->checkVarAndSet('state');

        $this->checkVarAndSet('price', true, SuggestedPostPrice::class);
        $this->checkVarAndSet('send_date', true);
    }
}
