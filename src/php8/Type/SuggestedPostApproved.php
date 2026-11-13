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
 * Describes a service message about the approval of a suggested post.
 *
 * @see     https://core.telegram.org/bots/api#suggestedpostapproved
 *
 * @package Telegram\Type
 */
class SuggestedPostApproved extends Generic
{
    /**
     * Optional. Message containing the suggested post. Note that the Message object in this field will not contain the
     * reply_to_message field even if it itself is a reply.
     *
     * @var Message
     */
    protected ?Message $suggested_post_message = null;

    /**
     * Optional. Amount paid for the post
     *
     * @var SuggestedPostPrice
     */
    protected ?SuggestedPostPrice $price = null;

    /**
     * Date when the post will be published
     *
     * @var integer
     */
    protected ?int $send_date = null;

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
        $this->checkVarAndSet('send_date');

        $this->checkVarAndSet('suggested_post_message', true, Message::class);
        $this->checkVarAndSet('price', true, SuggestedPostPrice::class);
    }
}
