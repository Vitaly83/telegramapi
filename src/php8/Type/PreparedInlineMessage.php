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
 * Describes an inline message to be sent by a user of a Mini App.
 *
 * @see     https://core.telegram.org/bots/api#preparedinlinemessage
 *
 * @package Telegram\Type
 */
class PreparedInlineMessage extends Generic
{
    /**
     * Unique identifier of the prepared message
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Expiration date of the prepared message, in Unix time. Expired prepared messages can no longer be used.
     *
     * @var integer
     */
    protected ?int $expiration_date = null;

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
     * @return integer
     */
    public function getExpirationDate(): ?int
    {
        return $this->expiration_date;
    }

    /**
     * @param integer $expiration_date
     *
     * @return $this
     */
    public function setExpirationDate(?int $expiration_date): static
    {
        $this->expiration_date = $expiration_date;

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
        $this->checkVarAndSet('expiration_date');
    }
}
