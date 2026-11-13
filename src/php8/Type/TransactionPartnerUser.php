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
    const string TRANSACTION_TYPE_INVOICE_PAYMENT           = 'invoice_payment';
    const string TRANSACTION_TYPE_PAID_MEDIA_PAYMENT        = 'paid_media_payment';
    const string TRANSACTION_TYPE_GIFT_PURCHASE             = 'gift_purchase';
    const string TRANSACTION_TYPE_PREMIUM_PURCHASE          = 'premium_purchase';
    const string TRANSACTION_TYPE_BUSINESS_ACCOUNT_TRANSFER = 'business_account_transfer';

    /**
     * Type of the transaction partner, always “user”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_USER;

    /**
     * Type of the transaction, currently one of “invoice_payment” for payments via invoices, “paid_media_payment” for
     * payments for paid media, “gift_purchase” for gifts sent by the bot, “premium_purchase” for Telegram Premium
     * subscriptions gifted by the bot, “business_account_transfer” for direct transfers from managed business accounts
     *
     * @var string
     */
    protected ?string $transaction_type = null;

    /**
     * Information about the user
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Optional. Information about the affiliate that received a commission via this transaction. Can be available only
     * for “invoice_payment” and “paid_media_payment” transactions.
     *
     * @var AffiliateInfo
     */
    protected ?AffiliateInfo $affiliate = null;

    /**
     * Optional. Bot-specified invoice payload. Can be available only for “invoice_payment” transactions.
     *
     * @var string
     */
    protected ?string $invoice_payload = null;

    /**
     * Optional. The duration of the paid subscription. Can be available only for “invoice_payment” transactions.
     *
     * @var integer
     */
    protected ?int $subscription_period = null;

    /**
     * Optional. Information about the paid media bought by the user; for “paid_media_payment” transactions only
     *
     * @var PaidMedia[]
     */
    protected ?array $paid_media = null;

    /**
     * Optional. Bot-specified paid media payload. Can be available only for “paid_media_payment” transactions.
     *
     * @var string
     */
    protected ?string $paid_media_payload = null;

    /**
     * Optional. The gift sent to the user by the bot; for “gift_purchase” transactions only
     *
     * @var Gift
     */
    protected ?Gift $gift = null;

    /**
     * Optional. Number of months the gifted Telegram Premium subscription will be active for; for “premium_purchase”
     * transactions only
     *
     * @var integer
     */
    protected ?int $premium_subscription_duration = null;

    /**
     * @return string
     */
    public function getTransactionType(): ?string
    {
        return $this->transaction_type;
    }

    /**
     * @param string $transaction_type
     *
     * @return $this
     */
    public function setTransactionType(?string $transaction_type): static
    {
        $this->transaction_type = $transaction_type;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return AffiliateInfo
     */
    public function getAffiliate(): ?AffiliateInfo
    {
        return $this->affiliate;
    }

    /**
     * @param AffiliateInfo $affiliate
     *
     * @return $this
     */
    public function setAffiliate(?AffiliateInfo $affiliate): static
    {
        $this->affiliate = $affiliate;

        return $this;
    }

    /**
     * @return string
     */
    public function getInvoicePayload(): ?string
    {
        return $this->invoice_payload;
    }

    /**
     * @param string $invoice_payload
     *
     * @return $this
     */
    public function setInvoicePayload(?string $invoice_payload): static
    {
        $this->invoice_payload = $invoice_payload;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSubscriptionPeriod(): ?int
    {
        return $this->subscription_period;
    }

    /**
     * @param integer $subscription_period
     *
     * @return $this
     */
    public function setSubscriptionPeriod(?int $subscription_period): static
    {
        $this->subscription_period = $subscription_period;

        return $this;
    }

    /**
     * @return PaidMedia[]
     */
    public function getPaidMedia(): ?array
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMedia[] $paid_media
     *
     * @return $this
     */
    public function setPaidMedia(?array $paid_media): static
    {
        $this->paid_media = $paid_media;

        return $this;
    }

    /**
     * @return string
     */
    public function getPaidMediaPayload(): ?string
    {
        return $this->paid_media_payload;
    }

    /**
     * @param string $paid_media_payload
     *
     * @return $this
     */
    public function setPaidMediaPayload(?string $paid_media_payload): static
    {
        $this->paid_media_payload = $paid_media_payload;

        return $this;
    }

    /**
     * @return Gift
     */
    public function getGift(): ?Gift
    {
        return $this->gift;
    }

    /**
     * @param Gift $gift
     *
     * @return $this
     */
    public function setGift(?Gift $gift): static
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPremiumSubscriptionDuration(): ?int
    {
        return $this->premium_subscription_duration;
    }

    /**
     * @param integer $premium_subscription_duration
     *
     * @return $this
     */
    public function setPremiumSubscriptionDuration(?int $premium_subscription_duration): static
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
    #[\Override]
    protected function _check(): void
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
