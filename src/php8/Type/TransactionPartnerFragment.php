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
 * Describes a withdrawal transaction with Fragment.
 *
 * @see     https://core.telegram.org/bots/api#transactionpartnerfragment
 *
 * @package Telegram\Type
 */
class TransactionPartnerFragment extends TransactionPartner
{
    /**
     * Type of the transaction partner, always “fragment”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_FRAGMENT;

    /**
     * Optional. State of the transaction if the transaction is outgoing
     *
     * @var RevenueWithdrawalState
     */
    protected RevenueWithdrawalState|stdClass|null $withdrawal_state = null;

    /**
     * @return RevenueWithdrawalState
     */
    public function getWithdrawalState(): RevenueWithdrawalState|stdClass|null
    {
        return $this->withdrawal_state;
    }

    /**
     * @param RevenueWithdrawalState $withdrawal_state
     *
     * @return $this
     */
    public function setWithdrawalState(RevenueWithdrawalState|stdClass|null $withdrawal_state): static
    {
        $this->withdrawal_state = $withdrawal_state;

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

        $this->checkVarAndSet('withdrawal_state', true, RevenueWithdrawalState::class);
    }
}
