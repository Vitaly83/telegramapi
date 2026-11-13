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
    protected $address;

    /**
     * Balance of the wallet, in the smallest units of the cryptocurrency, as a decimal number
     *
     * @var string
     */
    protected $amount;

    /**
     * Optional. Hex-encoded public key of the wallet; omitted if unknown
     *
     * @var string
     */
    protected $public_key;

    /**
     * Optional. Base64-encoded serialized StateInit of the wallet contract; omitted if and only if public_key is
     * omitted
     *
     * @var string
     */
    protected $state_init;

    /**
     * @return string
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress($address)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getAmount()
    {
        return $this->amount;
    }

    /**
     * @param string $amount
     *
     * @return $this
     */
    public function setAmount($amount)
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return string
     */
    public function getPublicKey()
    {
        return $this->public_key;
    }

    /**
     * @param string $public_key
     *
     * @return $this
     */
    public function setPublicKey($public_key)
    {
        $this->public_key = $public_key;

        return $this;
    }

    /**
     * @return string
     */
    public function getStateInit()
    {
        return $this->state_init;
    }

    /**
     * @param string $state_init
     *
     * @return $this
     */
    public function setStateInit($state_init)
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
    protected function _check()
    {
        $this->checkVarAndSet('address');
        $this->checkVarAndSet('amount');

        $this->checkVarAndSet('public_key', true);
        $this->checkVarAndSet('state_init', true);
    }
}
