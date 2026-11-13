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
 * Represents an issue with the translated version of a document. The error is considered resolved when a file with the
 * document translation change.
 *
 * @see     https://core.telegram.org/bots/api#passportelementerrortranslationfiles
 *
 * @package Telegram\Type
 */
class PassportElementErrorTranslationFiles extends PassportElementError
{
    const TYPE_PASSPORT               = 'passport';
    const TYPE_DRIVER_LICENSE         = 'driver_license';
    const TYPE_IDENTITY_CARD          = 'identity_card';
    const TYPE_INTERNAL_PASSPORT      = 'internal_passport';
    const TYPE_UTILITY_BILL           = 'utility_bill';
    const TYPE_BANK_STATEMENT         = 'bank_statement';
    const TYPE_RENTAL_AGREEMENT       = 'rental_agreement';
    const TYPE_PASSPORT_REGISTRATION  = 'passport_registration';
    const TYPE_TEMPORARY_REGISTRATION = 'temporary_registration';

    /**
     * Error source, must be translation_files
     *
     * @var string
     */
    protected $source = self::SOURCE_TRANSLATION_FILES;

    /**
     * Type of element of the user's Telegram Passport which has the issue, one of “passport”, “driver_license”,
     * “identity_card”, “internal_passport”, “utility_bill”, “bank_statement”, “rental_agreement”,
     * “passport_registration”, “temporary_registration”
     *
     * @var string
     */
    protected $type;

    /**
     * List of base64-encoded file hashes
     *
     * @var string[]
     */
    protected $file_hashes;

    /**
     * Error message
     *
     * @var string
     */
    protected $message;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getFileHashes()
    {
        return $this->file_hashes;
    }

    /**
     * @param string[] $file_hashes
     *
     * @return $this
     */
    public function setFileHashes($file_hashes)
    {
        $this->file_hashes = $file_hashes;

        return $this;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * @param string $message
     *
     * @return $this
     */
    public function setMessage($message)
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
    protected function _check()
    {
        //$this->checkVarAndSet('source');
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('file_hashes');
        $this->checkVarAndSet('message');
    }
}
