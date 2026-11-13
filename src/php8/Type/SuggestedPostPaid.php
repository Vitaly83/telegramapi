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
 * Describes a service message about a successful payment for a suggested post.
 *
 * @see     https://core.telegram.org/bots/api#suggestedpostpaid
 *
 * @package Telegram\Type
 */
class SuggestedPostPaid extends Generic
{
    const string CURRENCY_XTR = 'XTR';
    const string CURRENCY_TON = 'TON';

    /**
     * Optional. Message containing the suggested post. Note that the Message object in this field will not contain the
     * reply_to_message field even if it itself is a reply.
     *
     * @var Message
     */
    protected ?Message $suggested_post_message = null;

    /**
     * Currency in which the payment was made. Currently, one of “XTR” for Telegram Stars or “TON” for TON grams.
     *
     * @var string
     */
    protected ?string $currency = null;

    /**
     * Optional. The amount of the currency that was received by the channel in nanograms; for payments in TON grams
     * only
     *
     * @var integer
     */
    protected ?int $amount = null;

    /**
     * Optional. The amount of Telegram Stars that was received by the channel; for payments in Telegram Stars only
     *
     * @var StarAmount
     */
    protected ?StarAmount $star_amount = null;

    /**
     * @return Message
     */
    public function getSuggestedPostMessage(): ?Message
    {
        return $this->suggested_post_message;
    }

    /**
     * @param Message $suggested_post_message
     *
     * @return $this
     */
    public function setSuggestedPostMessage(?Message $suggested_post_message): static
    {
        $this->suggested_post_message = $suggested_post_message;

        return $this;
    }

    /**
     * @return string
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAmount(): ?int
    {
        return $this->amount;
    }

    /**
     * @param integer $amount
     *
     * @return $this
     */
    public function setAmount(?int $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return StarAmount
     */
    public function getStarAmount(): ?StarAmount
    {
        return $this->star_amount;
    }

    /**
     * @param StarAmount $star_amount
     *
     * @return $this
     */
    public function setStarAmount(?StarAmount $star_amount): static
    {
        $this->star_amount = $star_amount;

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
        $this->checkVarAndSet('currency');

        $this->checkVarAndSet('suggested_post_message', true, Message::class);
        $this->checkVarAndSet('amount', true);
        $this->checkVarAndSet('star_amount', true, StarAmount::class);
    }
}
