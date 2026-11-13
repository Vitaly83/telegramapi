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
 * Describes the affiliate program that issued the affiliate commission received via this transaction.
 *
 * @see     https://core.telegram.org/bots/api#transactionpartneraffiliateprogram
 *
 * @package Telegram\Type
 */
class TransactionPartnerAffiliateProgram extends TransactionPartner
{
    /**
     * Type of the transaction partner, always “affiliate_program”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_AFFILIATE_PROGRAM;

    /**
     * Optional. Information about the bot that sponsored the affiliate program
     *
     * @var User
     */
    protected ?User $sponsor_user = null;

    /**
     * The number of Telegram Stars received by the bot for each 1000 Telegram Stars received by the affiliate program
     * sponsor from referred users
     *
     * @var integer
     */
    protected ?int $commission_per_mille = null;

    /**
     * @return User
     */
    public function getSponsorUser(): ?User
    {
        return $this->sponsor_user;
    }

    /**
     * @param User $sponsor_user
     *
     * @return $this
     */
    public function setSponsorUser(?User $sponsor_user): static
    {
        $this->sponsor_user = $sponsor_user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCommissionPerMille(): ?int
    {
        return $this->commission_per_mille;
    }

    /**
     * @param integer $commission_per_mille
     *
     * @return $this
     */
    public function setCommissionPerMille(?int $commission_per_mille): static
    {
        $this->commission_per_mille = $commission_per_mille;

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
        $this->checkVarAndSet('commission_per_mille');

        $this->checkVarAndSet('sponsor_user', true, User::class);
    }
}
