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
 * Represents an issue in one of the data fields that was provided by the user. The error is considered resolved when
 * the field's value changes.
 *
 * @see     https://core.telegram.org/bots/api#passportelementerrordatafield
 *
 * @package Telegram\Type
 */
class PassportElementErrorDataField extends PassportElementError
{
    const string TYPE_PERSONAL_DETAILS  = 'personal_details';
    const string TYPE_PASSPORT          = 'passport';
    const string TYPE_DRIVER_LICENSE    = 'driver_license';
    const string TYPE_IDENTITY_CARD     = 'identity_card';
    const string TYPE_INTERNAL_PASSPORT = 'internal_passport';
    const string TYPE_ADDRESS           = 'address';

    /**
     * Error source, must be data
     *
     * @var string
     */
    protected ?string $source = self::SOURCE_DATA;

    /**
     * The section of the user's Telegram Passport which has the error, one of “personal_details”, “passport”,
     * “driver_license”, “identity_card”, “internal_passport”, “address”
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Name of the data field which has the error
     *
     * @var string
     */
    protected ?string $field_name = null;

    /**
     * Base64-encoded data hash
     *
     * @var string
     */
    protected ?string $data_hash = null;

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
    public function getFieldName(): ?string
    {
        return $this->field_name;
    }

    /**
     * @param string $field_name
     *
     * @return $this
     */
    public function setFieldName(?string $field_name): static
    {
        $this->field_name = $field_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getDataHash(): ?string
    {
        return $this->data_hash;
    }

    /**
     * @param string $data_hash
     *
     * @return $this
     */
    public function setDataHash(?string $data_hash): static
    {
        $this->data_hash = $data_hash;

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
        $this->checkVarAndSet('field_name');
        $this->checkVarAndSet('data_hash');
        $this->checkVarAndSet('message');
    }
}
