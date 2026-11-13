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
 * This object contains basic information about a successful payment. Note that if the buyer initiates a chargeback with
 * the relevant payment provider following this transaction, the funds may be debited from your balance. This is outside
 * of Telegram's control.
 *
 * @see     https://core.telegram.org/bots/api#successfulpayment
 *
 * @package Telegram\Type
 */
class SuccessfulPayment extends Generic
{
    /**
     * Three-letter ISO 4217 currency code, or “XTR” for payments in Telegram Stars
     *
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected $currency;

    /**
     * Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$
     * 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal
     * point for each currency (2 for the majority of currencies).
     *
     * @see https://core.telegram.org/bots/payments/currencies.json
     *
     * @var integer
     */
    protected $total_amount;

    /**
     * Bot-specified invoice payload
     *
     * @var string
     */
    protected $invoice_payload;

    /**
     * Optional. Expiration date of the subscription, in Unix time; for recurring payments only
     *
     * @var integer
     */
    protected $subscription_expiration_date;

    /**
     * Optional. True, if the payment is a recurring payment for a subscription
     *
     * @var boolean
     */
    protected $is_recurring;

    /**
     * Optional. True, if the payment is the first payment for a subscription
     *
     * @var boolean
     */
    protected $is_first_recurring;

    /**
     * Optional. Identifier of the shipping option chosen by the user
     *
     * @var string
     */
    protected $shipping_option_id;

    /**
     * Optional. Order information provided by the user
     *
     * @var OrderInfo
     */
    protected $order_info;

    /**
     * Telegram payment identifier
     *
     * @var string
     */
    protected $telegram_payment_charge_id;

    /**
     * Provider payment identifier
     *
     * @var string
     */
    protected $provider_payment_charge_id;

    /**
     * @return string
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency($currency)
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTotalAmount()
    {
        return $this->total_amount;
    }

    /**
     * @param integer $total_amount
     *
     * @return $this
     */
    public function setTotalAmount($total_amount)
    {
        $this->total_amount = $total_amount;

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
    public function getSubscriptionExpirationDate()
    {
        return $this->subscription_expiration_date;
    }

    /**
     * @param integer $subscription_expiration_date
     *
     * @return $this
     */
    public function setSubscriptionExpirationDate($subscription_expiration_date)
    {
        $this->subscription_expiration_date = $subscription_expiration_date;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsRecurring()
    {
        return $this->is_recurring;
    }

    /**
     * @param boolean $is_recurring
     *
     * @return $this
     */
    public function setIsRecurring($is_recurring)
    {
        $this->is_recurring = $is_recurring;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsFirstRecurring()
    {
        return $this->is_first_recurring;
    }

    /**
     * @param boolean $is_first_recurring
     *
     * @return $this
     */
    public function setIsFirstRecurring($is_first_recurring)
    {
        $this->is_first_recurring = $is_first_recurring;

        return $this;
    }

    /**
     * @return string
     */
    public function getShippingOptionId()
    {
        return $this->shipping_option_id;
    }

    /**
     * @param string $shipping_option_id
     *
     * @return $this
     */
    public function setShippingOptionId($shipping_option_id)
    {
        $this->shipping_option_id = $shipping_option_id;

        return $this;
    }

    /**
     * @return OrderInfo
     */
    public function getOrderInfo()
    {
        return $this->order_info;
    }

    /**
     * @param OrderInfo $order_info
     *
     * @return $this
     */
    public function setOrderInfo($order_info)
    {
        $this->order_info = $order_info;

        return $this;
    }

    /**
     * @return string
     */
    public function getTelegramPaymentChargeId()
    {
        return $this->telegram_payment_charge_id;
    }

    /**
     * @param string $telegram_payment_charge_id
     *
     * @return $this
     */
    public function setTelegramPaymentChargeId($telegram_payment_charge_id)
    {
        $this->telegram_payment_charge_id = $telegram_payment_charge_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getProviderPaymentChargeId()
    {
        return $this->provider_payment_charge_id;
    }

    /**
     * @param string $provider_payment_charge_id
     *
     * @return $this
     */
    public function setProviderPaymentChargeId($provider_payment_charge_id)
    {
        $this->provider_payment_charge_id = $provider_payment_charge_id;

        return $this;
    }

    /**
     * Alias of isIsRecurring()
     *
     * @return boolean
     */
    public function isRecurring()
    {
        return $this->is_recurring;
    }

    /**
     * Alias of isIsFirstRecurring()
     *
     * @return boolean
     */
    public function isFirstRecurring()
    {
        return $this->is_first_recurring;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('currency');
        $this->checkVarAndSet('total_amount');
        $this->checkVarAndSet('invoice_payload');
        $this->checkVarAndSet('telegram_payment_charge_id');
        $this->checkVarAndSet('provider_payment_charge_id');

        $this->checkVarAndSet('subscription_expiration_date', true);
        $this->checkVarAndSet('is_recurring', true);
        $this->checkVarAndSet('is_first_recurring', true);
        $this->checkVarAndSet('shipping_option_id', true);
        $this->checkVarAndSet('order_info', true, OrderInfo::class);
    }
}
