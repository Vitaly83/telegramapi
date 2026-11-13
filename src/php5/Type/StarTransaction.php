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
 * Describes a Telegram Star transaction. Note that if the buyer initiates a chargeback with the payment provider from
 * whom they acquired Stars (e.g., Apple, Google) following this transaction, the refunded Stars will be deducted from
 * the bot's balance. This is outside of Telegram's control.
 *
 * @see     https://core.telegram.org/bots/api#startransaction
 *
 * @package Telegram\Type
 */
class StarTransaction extends Generic
{
    /**
     * Unique identifier of the transaction. Coincides with the identifier of the original transaction for refund
     * transactions. Coincides with SuccessfulPayment.telegram_payment_charge_id for successful incoming payments from
     * users.
     *
     * @var string
     */
    protected $id;

    /**
     * Integer amount of Telegram Stars transferred by the transaction
     *
     * @var integer
     */
    protected $amount;

    /**
     * Optional. The number of 1/1000000000 shares of Telegram Stars transferred by the transaction; from 0 to 999999999
     *
     * @var integer
     */
    protected $nanostar_amount;

    /**
     * Date the transaction was created in Unix time
     *
     * @var integer
     */
    protected $date;

    /**
     * Optional. Source of an incoming transaction (e.g., a user purchasing goods or services, Fragment refunding a
     * failed withdrawal). Only for incoming transactions.
     *
     * @var TransactionPartner
     */
    protected $source;

    /**
     * Optional. Receiver of an outgoing transaction (e.g., a user for a purchase refund, Fragment for a withdrawal).
     * Only for outgoing transactions.
     *
     * @var TransactionPartner
     */
    protected $receiver;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAmount()
    {
        return $this->amount;
    }

    /**
     * @param integer $amount
     *
     * @return $this
     */
    public function setAmount($amount)
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return integer
     */
    public function getNanostarAmount()
    {
        return $this->nanostar_amount;
    }

    /**
     * @param integer $nanostar_amount
     *
     * @return $this
     */
    public function setNanostarAmount($nanostar_amount)
    {
        $this->nanostar_amount = $nanostar_amount;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return TransactionPartner
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * @param TransactionPartner $source
     *
     * @return $this
     */
    public function setSource($source)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * @return TransactionPartner
     */
    public function getReceiver()
    {
        return $this->receiver;
    }

    /**
     * @param TransactionPartner $receiver
     *
     * @return $this
     */
    public function setReceiver($receiver)
    {
        $this->receiver = $receiver;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('amount');
        $this->checkVarAndSet('date');

        $this->checkVarAndSet('nanostar_amount', true);
        $this->checkVarAndSet('source', true, TransactionPartner::class);
        $this->checkVarAndSet('receiver', true, TransactionPartner::class);
    }
}
