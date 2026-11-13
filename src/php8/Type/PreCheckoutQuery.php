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
 * This object contains information about an incoming pre-checkout query.
 *
 * @see     https://core.telegram.org/bots/api#precheckoutquery
 *
 * @package Telegram\Type
 */
class PreCheckoutQuery extends Generic
{
    /**
     * Unique query identifier
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * User who sent the query
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Three-letter ISO 4217 currency code, or “XTR” for payments in Telegram Stars
     *
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected ?string $currency = null;

    /**
     * Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$
     * 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal
     * point for each currency (2 for the majority of currencies).
     *
     * @see https://core.telegram.org/bots/payments/currencies.json
     *
     * @var integer
     */
    protected ?int $total_amount = null;

    /**
     * Bot-specified invoice payload
     *
     * @var string
     */
    protected ?string $invoice_payload = null;

    /**
     * Optional. Identifier of the shipping option chosen by the user
     *
     * @var string
     */
    protected ?string $shipping_option_id = null;

    /**
     * Optional. Order information provided by the user
     *
     * @var OrderInfo
     */
    protected ?OrderInfo $order_info = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom(): ?User
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom(?User $from): static
    {
        $this->from = $from;

        return $this;
    }

    /**
     * @return string
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTotalAmount(): ?int
    {
        return $this->total_amount;
    }

    /**
     * @param integer $total_amount
     *
     * @return $this
     */
    public function setTotalAmount(?int $total_amount): static
    {
        $this->total_amount = $total_amount;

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
     * @return string
     */
    public function getShippingOptionId(): ?string
    {
        return $this->shipping_option_id;
    }

    /**
     * @param string $shipping_option_id
     *
     * @return $this
     */
    public function setShippingOptionId(?string $shipping_option_id): static
    {
        $this->shipping_option_id = $shipping_option_id;

        return $this;
    }

    /**
     * @return OrderInfo
     */
    public function getOrderInfo(): ?OrderInfo
    {
        return $this->order_info;
    }

    /**
     * @param OrderInfo $order_info
     *
     * @return $this
     */
    public function setOrderInfo(?OrderInfo $order_info): static
    {
        $this->order_info = $order_info;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('currency');
        $this->checkVarAndSet('total_amount');
        $this->checkVarAndSet('invoice_payload');

        $this->checkVarAndSet('shipping_option_id', true);
        $this->checkVarAndSet('order_info', true, OrderInfo::class);
    }
}
