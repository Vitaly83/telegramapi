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
 * Describes a service message about the failed approval of a suggested post. Currently, only caused by insufficient
 * user funds at the time of approval.
 *
 * @see     https://core.telegram.org/bots/api#suggestedpostapprovalfailed
 *
 * @package Telegram\Type
 */
class SuggestedPostApprovalFailed extends Generic
{
    /**
     * Optional. Message containing the suggested post whose approval has failed. Note that the Message object in this
     * field will not contain the reply_to_message field even if it itself is a reply.
     *
     * @var Message
     */
    protected ?Message $suggested_post_message = null;

    /**
     * Expected price of the post
     *
     * @var SuggestedPostPrice
     */
    protected ?SuggestedPostPrice $price = null;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('price', false, SuggestedPostPrice::class);

        $this->checkVarAndSet('suggested_post_message', true, Message::class);
    }
}
