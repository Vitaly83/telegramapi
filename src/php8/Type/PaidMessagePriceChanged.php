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
 * Describes a service message about a change in the price of paid messages within a chat.
 *
 * @see     https://core.telegram.org/bots/api#paidmessagepricechanged
 *
 * @package Telegram\Type
 */
class PaidMessagePriceChanged extends Generic
{
    /**
     * The new number of Telegram Stars that must be paid by non-administrator users of the supergroup chat for each
     * sent message
     *
     * @var integer
     */
    protected ?int $paid_message_star_count = null;

    /**
     * @return integer
     */
    public function getPaidMessageStarCount(): ?int
    {
        return $this->paid_message_star_count;
    }

    /**
     * @param integer $paid_message_star_count
     *
     * @return $this
     */
    public function setPaidMessageStarCount(?int $paid_message_star_count): static
    {
        $this->paid_message_star_count = $paid_message_star_count;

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
        $this->checkVarAndSet('paid_message_star_count');
    }
}
