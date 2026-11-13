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
 * Describes a transaction with a user.
 *
 * @see     https://core.telegram.org/bots/api#transactionpartneruser
 *
 * @package Telegram\Type
 */
class TransactionPartnerUser extends TransactionPartner
{
    const TRANSACTION_TYPE_INVOICE_PAYMENT           = 'invoice_payment';
    const TRANSACTION_TYPE_PAID_MEDIA_PAYMENT        = 'paid_media_payment';
    const TRANSACTION_TYPE_GIFT_PURCHASE             = 'gift_purchase';
    const TRANSACTION_TYPE_PREMIUM_PURCHASE          = 'premium_purchase';
    const TRANSACTION_TYPE_BUSINESS_ACCOUNT_TRANSFER = 'business_account_transfer';

    /**
     * Type of the transaction partner, always “user”
     *
     * @var string
     */
    protected $type = self::TYPE_USER;

    /**
     * Type of the transaction, currently one of “invoice_payment” for payments via invoices, “paid_media_payment” for
     * payments for paid media, “gift_purchase” for gifts sent by the bot, “premium_purchase” for Telegram Premium
     * subscriptions gifted by the bot, “business_account_transfer” for direct transfers from managed business accounts
     *
     * @var string
     */
    protected $transaction_type;

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * Optional. Information about the affiliate that received a commission via this transaction. Can be available only
     * for “invoice_payment” and “paid_media_payment” transactions.
     *
     * @var AffiliateInfo
     */
    protected $affiliate;

    /**
     * Optional. Bot-specified invoice payload. Can be available only for “invoice_payment” transactions.
     *
     * @var string
     */
    protected $invoice_payload;

    /**
     * Optional. The duration of the paid subscription. Can be available only for “invoice_payment” transactions.
     *
     * @var integer
     */
    protected $subscription_period;

    /**
     * Optional. Information about the paid media bought by the user; for “paid_media_payment” transactions only
     *
     * @var PaidMedia[]
     */
    protected $paid_media;

    /**
     * Optional. Bot-specified paid media payload. Can be available only for “paid_media_payment” transactions.
     *
     * @var string
     */
    protected $paid_media_payload;

    /**
     * Optional. The gift sent to the user by the bot; for “gift_purchase” transactions only
     *
     * @var Gift
     */
    protected $gift;

    /**
     * Optional. Number of months the gifted Telegram Premium subscription will be active for; for “premium_purchase”
     * transactions only
     *
     * @var integer
     */
    protected $premium_subscription_duration;

    /**
     * @return string
     */
    public function getTransactionType()
    {
        return $this->transaction_type;
    }

    /**
     * @param string $transaction_type
     *
     * @return $this
     */
    public function setTransactionType($transaction_type)
    {
        $this->transaction_type = $transaction_type;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return AffiliateInfo
     */
    public function getAffiliate()
    {
        return $this->affiliate;
    }

    /**
     * @param AffiliateInfo $affiliate
     *
     * @return $this
     */
    public function setAffiliate($affiliate)
    {
        $this->affiliate = $affiliate;

        return $this;
    }

    /**
     * @return string
     */
    public function getInvoicePayload()
    {
        return $this->invoice_payload;
    }

    /**
     * @param string $invoice_payload
     *
     * @return $this
     */
    public function setInvoicePayload($invoice_payload)
    {
        $this->invoice_payload = $invoice_payload;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSubscriptionPeriod()
    {
        return $this->subscription_period;
    }

    /**
     * @param integer $subscription_period
     *
     * @return $this
     */
    public function setSubscriptionPeriod($subscription_period)
    {
        $this->subscription_period = $subscription_period;

        return $this;
    }

    /**
     * @return PaidMedia[]
     */
    public function getPaidMedia()
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMedia[] $paid_media
     *
     * @return $this
     */
    public function setPaidMedia($paid_media)
    {
        $this->paid_media = $paid_media;

        return $this;
    }

    /**
     * @return string
     */
    public function getPaidMediaPayload()
    {
        return $this->paid_media_payload;
    }

    /**
     * @param string $paid_media_payload
     *
     * @return $this
     */
    public function setPaidMediaPayload($paid_media_payload)
    {
        $this->paid_media_payload = $paid_media_payload;

        return $this;
    }

    /**
     * @return Gift
     */
    public function getGift()
    {
        return $this->gift;
    }

    /**
     * @param Gift $gift
     *
     * @return $this
     */
    public function setGift($gift)
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPremiumSubscriptionDuration()
    {
        return $this->premium_subscription_duration;
    }

    /**
     * @param integer $premium_subscription_duration
     *
     * @return $this
     */
    public function setPremiumSubscriptionDuration($premium_subscription_duration)
    {
        $this->premium_subscription_duration = $premium_subscription_duration;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('transaction_type');
        $this->checkVarAndSet('user', false, User::class);

        $this->checkVarAndSet('affiliate', true, AffiliateInfo::class);
        $this->checkVarAndSet('invoice_payload', true);
        $this->checkVarAndSet('subscription_period', true);
        $this->checkVarArrayAndSet('paid_media', true, PaidMedia::class);
        $this->checkVarAndSet('paid_media_payload', true);
        $this->checkVarAndSet('gift', true, Gift::class);
        $this->checkVarAndSet('premium_subscription_duration', true);
    }
}
