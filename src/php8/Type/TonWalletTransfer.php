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
 * Describes a service message about a transfer with a TON wallet.
 *
 * @see     https://core.telegram.org/bots/api#tonwallettransfer
 *
 * @package Telegram\Type
 */
class TonWalletTransfer extends Generic
{
    /**
     * Unique identifier of the transaction; may be empty if the transfer hasn't been sent yet
     *
     * @var string
     */
    protected ?string $transaction_id = null;

    /**
     * Address of the transfer peer in the TON blockchain
     *
     * @var string
     */
    protected ?string $peer_address = null;

    /**
     * The amount of transferred cryptocurrency, in the smallest units of the cryptocurrency, as a decimal number;
     * negative for outgoing transfers
     *
     * @var string
     */
    protected ?string $amount = null;

    /**
     * Optional. Comment added to the transfer; omitted if the comment is encrypted
     *
     * @var string
     */
    protected ?string $comment = null;

    /**
     * @return string
     */
    public function getTransactionId(): ?string
    {
        return $this->transaction_id;
    }

    /**
     * @param string $transaction_id
     *
     * @return $this
     */
    public function setTransactionId(?string $transaction_id): static
    {
        $this->transaction_id = $transaction_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getPeerAddress(): ?string
    {
        return $this->peer_address;
    }

    /**
     * @param string $peer_address
     *
     * @return $this
     */
    public function setPeerAddress(?string $peer_address): static
    {
        $this->peer_address = $peer_address;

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
    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @param string $comment
     *
     * @return $this
     */
    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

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
        $this->checkVarAndSet('transaction_id');
        $this->checkVarAndSet('peer_address');
        $this->checkVarAndSet('amount');

        $this->checkVarAndSet('comment', true);
    }
}
