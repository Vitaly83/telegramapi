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
 * This object contains information about an incoming shipping query.
 *
 * @see     https://core.telegram.org/bots/api#shippingquery
 *
 * @package Telegram\Type
 */
class ShippingQuery extends Generic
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
     * Bot-specified invoice payload
     *
     * @var string
     */
    protected ?string $invoice_payload = null;

    /**
     * User specified shipping address
     *
     * @var ShippingAddress
     */
    protected ?ShippingAddress $shipping_address = null;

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
     * @return ShippingAddress
     */
    public function getShippingAddress(): ?ShippingAddress
    {
        return $this->shipping_address;
    }

    /**
     * @param ShippingAddress $shipping_address
     *
     * @return $this
     */
    public function setShippingAddress(?ShippingAddress $shipping_address): static
    {
        $this->shipping_address = $shipping_address;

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
        $this->checkVarAndSet('invoice_payload');
        $this->checkVarAndSet('shipping_address', false, ShippingAddress::class);
    }
}
