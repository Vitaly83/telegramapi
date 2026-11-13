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
 * Represents an issue in an unspecified place. The error is considered resolved when new data is added.
 *
 * @see     https://core.telegram.org/bots/api#passportelementerrorunspecified
 *
 * @package Telegram\Type
 */
class PassportElementErrorUnspecified extends PassportElementError
{
    /**
     * Error source, must be unspecified
     *
     * @var string
     */
    protected ?string $source = self::SOURCE_UNSPECIFIED;

    /**
     * Type of element of the user's Telegram Passport which has the issue
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Base64-encoded element hash
     *
     * @var string
     */
    protected ?string $element_hash = null;

    /**
     * Error message
     *
     * @var string
     */
    protected ?string $message = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getElementHash(): ?string
    {
        return $this->element_hash;
    }

    /**
     * @param string $element_hash
     *
     * @return $this
     */
    public function setElementHash(?string $element_hash): static
    {
        $this->element_hash = $element_hash;

        return $this;
    }

    /**
     * @return string
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * @param string $message
     *
     * @return $this
     */
    public function setMessage(?string $message): static
    {
        $this->message = $message;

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
        //$this->checkVarAndSet('source');
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('element_hash');
        $this->checkVarAndSet('message');
    }
}
