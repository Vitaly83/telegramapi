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
 * The query notifies the bot about a transaction sent from a TON wallet of the user who sent the query.
 *
 * @see     https://core.telegram.org/bots/api#widgetquerytypesenttransaction
 *
 * @package Telegram\Type
 */
class WidgetQueryTypeSentTransaction extends WidgetQueryType
{
    /**
     * Type of the query, always “sent_transaction”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_SENT_TRANSACTION;

    /**
     * The wallet from which the transaction was sent
     *
     * @var WidgetQueryWallet
     */
    protected ?WidgetQueryWallet $wallet = null;

    /**
     * Value of msg_hash of the transaction
     *
     * @var string
     */
    protected ?string $msg_hash = null;

    /**
     * @return WidgetQueryWallet
     */
    public function getWallet(): ?WidgetQueryWallet
    {
        return $this->wallet;
    }

    /**
     * @param WidgetQueryWallet $wallet
     *
     * @return $this
     */
    public function setWallet(?WidgetQueryWallet $wallet): static
    {
        $this->wallet = $wallet;

        return $this;
    }

    /**
     * @return string
     */
    public function getMsgHash(): ?string
    {
        return $this->msg_hash;
    }

    /**
     * @param string $msg_hash
     *
     * @return $this
     */
    public function setMsgHash(?string $msg_hash): static
    {
        $this->msg_hash = $msg_hash;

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
        $this->checkVarAndSet('wallet', false, WidgetQueryWallet::class);
        $this->checkVarAndSet('msg_hash');
    }
}
