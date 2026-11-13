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
 * This object contains basic information about a refunded payment.
 *
 * @see     https://core.telegram.org/bots/api#refundedpayment
 *
 * @package Telegram\Type
 */
class RefundedPayment extends Generic
{
    /**
     * Three-letter ISO 4217 currency code, or “XTR” for payments in Telegram Stars. Currently, always “XTR”.
     *
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected $currency;

    /**
     * Total refunded price in the smallest units of the currency (integer, not float/double). For example, for a price
     * of US$ 1.45, total_amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the
     * decimal point for each currency (2 for the majority of currencies).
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
     * Telegram payment identifier
     *
     * @var string
     */
    protected $telegram_payment_charge_id;

    /**
     * Optional. Provider payment identifier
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

        $this->checkVarAndSet('provider_payment_charge_id', true);
    }
}
