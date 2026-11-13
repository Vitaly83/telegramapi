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
 * This object describes a TON wallet of the user, which is used in a query from a widget.
 *
 * @see     https://core.telegram.org/bots/api#widgetquerywallet
 *
 * @package Telegram\Type
 */
class WidgetQueryWallet extends Generic
{
    /**
     * Address of the wallet
     *
     * @var string
     */
    protected ?string $address = null;

    /**
     * Balance of the wallet, in the smallest units of the cryptocurrency, as a decimal number
     *
     * @var string
     */
    protected ?string $amount = null;

    /**
     * Optional. Hex-encoded public key of the wallet; omitted if unknown
     *
     * @var string
     */
    protected ?string $public_key = null;

    /**
     * Optional. Base64-encoded serialized StateInit of the wallet contract; omitted if and only if public_key is
     * omitted
     *
     * @var string
     */
    protected ?string $state_init = null;

    /**
     * @return string
     */
    public function getAddress(): ?string
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }

    /**
     * @param string $amount
     *
     * @return $this
     */
    public function setAmount(?string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return string
     */
    public function getPublicKey(): ?string
    {
        return $this->public_key;
    }

    /**
     * @param string $public_key
     *
     * @return $this
     */
    public function setPublicKey(?string $public_key): static
    {
        $this->public_key = $public_key;

        return $this;
    }

    /**
     * @return string
     */
    public function getStateInit(): ?string
    {
        return $this->state_init;
    }

    /**
     * @param string $state_init
     *
     * @return $this
     */
    public function setStateInit(?string $state_init): static
    {
        $this->state_init = $state_init;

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
        $this->checkVarAndSet('address');
        $this->checkVarAndSet('amount');

        $this->checkVarAndSet('public_key', true);
        $this->checkVarAndSet('state_init', true);
    }
}
