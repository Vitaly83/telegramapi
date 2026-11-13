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
 * Represents an issue with a list of scans. The error is considered resolved when the list of files containing the
 * scans changes.
 *
 * @see     https://core.telegram.org/bots/api#passportelementerrorfiles
 *
 * @package Telegram\Type
 */
class PassportElementErrorFiles extends PassportElementError
{
    const string TYPE_UTILITY_BILL           = 'utility_bill';
    const string TYPE_BANK_STATEMENT         = 'bank_statement';
    const string TYPE_RENTAL_AGREEMENT       = 'rental_agreement';
    const string TYPE_PASSPORT_REGISTRATION  = 'passport_registration';
    const string TYPE_TEMPORARY_REGISTRATION = 'temporary_registration';

    /**
     * Error source, must be files
     *
     * @var string
     */
    protected ?string $source = self::SOURCE_FILES;

    /**
     * The section of the user's Telegram Passport which has the issue, one of “utility_bill”, “bank_statement”,
     * “rental_agreement”, “passport_registration”, “temporary_registration”
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * List of base64-encoded file hashes
     *
     * @var string[]
     */
    protected ?array $file_hashes = null;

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
     * @return string[]
     */
    public function getFileHashes(): ?array
    {
        return $this->file_hashes;
    }

    /**
     * @param string[] $file_hashes
     *
     * @return $this
     */
    public function setFileHashes(?array $file_hashes): static
    {
        $this->file_hashes = $file_hashes;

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
        $this->checkVarAndSet('file_hashes');
        $this->checkVarAndSet('message');
    }
}
