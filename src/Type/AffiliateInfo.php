<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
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
 * Contains information about the affiliate that received a commission via this transaction.
 *
 * @see     https://core.telegram.org/bots/api#affiliateinfo
 *
 * @package Telegram\Type
 */
class AffiliateInfo extends Generic
{
    /**
     * Optional. The bot or the user that received an affiliate commission if it was received by a bot or a user
     *
     * @var User
     */
    protected $affiliate_user;

    /**
     * Optional. The chat that received an affiliate commission if it was received by a chat
     *
     * @var Chat
     */
    protected $affiliate_chat;

    /**
     * The number of Telegram Stars received by the affiliate for each 1000 Telegram Stars received by the bot from
     * referred users
     *
     * @var integer
     */
    protected $commission_per_mille;

    /**
     * Integer amount of Telegram Stars received by the affiliate from the transaction, rounded to 0; can be negative
     * for refunds
     *
     * @var integer
     */
    protected $amount;

    /**
     * Optional. The number of 1/1000000000 shares of Telegram Stars received by the affiliate; from -999999999 to
     * 999999999; can be negative for refunds
     *
     * @var integer
     */
    protected $nanostar_amount;

    /**
     * @return User
     */
    public function getAffiliateUser()
    {
        return $this->affiliate_user;
    }

    /**
     * @param User $affiliate_user
     *
     * @return $this
     */
    public function setAffiliateUser($affiliate_user)
    {
        $this->affiliate_user = $affiliate_user;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getAffiliateChat()
    {
        return $this->affiliate_chat;
    }

    /**
     * @param Chat $affiliate_chat
     *
     * @return $this
     */
    public function setAffiliateChat($affiliate_chat)
    {
        $this->affiliate_chat = $affiliate_chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCommissionPerMille()
    {
        return $this->commission_per_mille;
    }

    /**
     * @param integer $commission_per_mille
     *
     * @return $this
     */
    public function setCommissionPerMille($commission_per_mille)
    {
        $this->commission_per_mille = $commission_per_mille;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAmount()
    {
        return $this->amount;
    }

    /**
     * @param integer $amount
     *
     * @return $this
     */
    public function setAmount($amount)
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return integer
     */
    public function getNanostarAmount()
    {
        return $this->nanostar_amount;
    }

    /**
     * @param integer $nanostar_amount
     *
     * @return $this
     */
    public function setNanostarAmount($nanostar_amount)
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
    protected function _check()
    {
        $this->checkVarAndSet('commission_per_mille');
        $this->checkVarAndSet('amount');

        $this->checkVarAndSet('affiliate_user', true, User::class);
        $this->checkVarAndSet('affiliate_chat', true, Chat::class);
        $this->checkVarAndSet('nanostar_amount', true);
    }
}
