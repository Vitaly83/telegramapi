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
 * Describes why a request was unsuccessful.
 *
 * @see     https://core.telegram.org/bots/api#responseparameters
 *
 * @package Telegram\Type
 */
class ResponseParameters extends Generic
{
    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may have more
     * than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it.
     * But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type are safe for
     * storing this identifier.
     *
     * @var integer
     */
    protected ?int $migrate_to_chat_id = null;

    /**
     * Optional. In case of exceeding flood control, the number of seconds left to wait before the request can be
     * repeated
     *
     * @var integer
     */
    protected ?int $retry_after = null;

    /**
     * @return integer
     */
    public function getMigrateToChatId(): ?int
    {
        return $this->migrate_to_chat_id;
    }

    /**
     * @param integer $migrate_to_chat_id
     *
     * @return $this
     */
    public function setMigrateToChatId(?int $migrate_to_chat_id): static
    {
        $this->migrate_to_chat_id = $migrate_to_chat_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRetryAfter(): ?int
    {
        return $this->retry_after;
    }

    /**
     * @param integer $retry_after
     *
     * @return $this
     */
    public function setRetryAfter(?int $retry_after): static
    {
        $this->retry_after = $retry_after;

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
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('retry_after', true);
    }
}
