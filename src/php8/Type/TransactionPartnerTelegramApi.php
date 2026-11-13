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
 * Describes a transaction with payment for paid broadcasting.
 *
 * @see     https://core.telegram.org/bots/api#transactionpartnertelegramapi
 * @see     https://core.telegram.org/bots/api#paid-broadcasts
 *
 * @package Telegram\Type
 */
class TransactionPartnerTelegramApi extends TransactionPartner
{
    /**
     * Type of the transaction partner, always “telegram_api”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_TELEGRAM_API;

    /**
     * The number of successful requests that exceeded regular limits and were therefore billed
     *
     * @var integer
     */
    protected ?int $request_count = null;

    /**
     * @return integer
     */
    public function getRequestCount(): ?int
    {
        return $this->request_count;
    }

    /**
     * @param integer $request_count
     *
     * @return $this
     */
    public function setRequestCount(?int $request_count): static
    {
        $this->request_count = $request_count;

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
        $this->checkVarAndSet('request_count');
    }
}
