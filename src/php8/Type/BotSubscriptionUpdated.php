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
 * This object contains information about changes to a user payment subscription toward the current bot.
 *
 * @see     https://core.telegram.org/bots/api#botsubscriptionupdated
 *
 * @package Telegram\Type
 */
class BotSubscriptionUpdated extends Generic
{
    const string STATE_CANCELED = 'canceled';
    const string STATE_ACTIVE   = 'active';
    const string STATE_FAILED   = 'failed';

    /**
     * User who subscribed for payments toward the bot
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Bot-specified invoice payload
     *
     * @var string
     */
    protected ?string $invoice_payload = null;

    /**
     * The new state of the subscription. Currently, it can be one of “canceled” if the user canceled the subscription,
     * “active” if the user re-enabled a previously canceled subscription, or “failed” if payment for the subscription
     * failed.
     *
     * @var string
     */
    protected ?string $state = null;

    /**
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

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
    public function getState(): ?string
    {
        return $this->state;
    }

    /**
     * @param string $state
     *
     * @return $this
     */
    public function setState(?string $state): static
    {
        $this->state = $state;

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
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('invoice_payload');
        $this->checkVarAndSet('state');
    }
}
