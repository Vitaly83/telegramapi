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
 * Describes an amount of Telegram Stars.
 *
 * @see     https://core.telegram.org/bots/api#staramount
 *
 * @package Telegram\Type
 */
class StarAmount extends Generic
{
    /**
     * Integer amount of Telegram Stars, rounded to 0; can be negative
     *
     * @var integer
     */
    protected ?int $amount = null;

    /**
     * Optional. The number of 1/1000000000 shares of Telegram Stars; from -999999999 to 999999999; can be negative if
     * and only if amount is non-positive
     *
     * @var integer
     */
    protected ?int $nanostar_amount = null;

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
     * @return integer
     */
    public function getNanostarAmount(): ?int
    {
        return $this->nanostar_amount;
    }

    /**
     * @param integer $nanostar_amount
     *
     * @return $this
     */
    public function setNanostarAmount(?int $nanostar_amount): static
    {
        $this->nanostar_amount = $nanostar_amount;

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
        $this->checkVarAndSet('amount');

        $this->checkVarAndSet('nanostar_amount', true);
    }
}
