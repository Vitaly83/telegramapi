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
 * This object represents a phone contact.
 *
 * @see     https://core.telegram.org/bots/api#contact
 *
 * @package Telegram\Type
 */
class Contact extends Generic
{
    /**
     * Contact's phone number
     *
     * @var string
     */
    protected ?string $phone_number = null;

    /**
     * Contact's first name
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Contact's last name
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. Contact's user identifier in Telegram. This number may have more than 32 significant bits and some
     * programming languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant
     * bits, so a 64-bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected ?int $user_id = null;

    /**
     * Optional. Additional data about the contact in the form of a vCard
     *
     * @see https://en.wikipedia.org/wiki/VCard
     *
     * @var string
     */
    protected ?string $vcard = null;

    /**
     * @return string
     */
    public function getPhoneNumber(): ?string
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return $this
     */
    public function setPhoneNumber(?string $phone_number): static
    {
        $this->phone_number = $phone_number;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName(?string $first_name): static
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName(?string $last_name): static
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    /**
     * @param integer $user_id
     *
     * @return $this
     */
    public function setUserId(?int $user_id): static
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getVcard(): ?string
    {
        return $this->vcard;
    }

    /**
     * @param string $vcard
     *
     * @return $this
     */
    public function setVcard(?string $vcard): static
    {
        $this->vcard = $vcard;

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
        $this->checkVarAndSet('phone_number');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('user_id', true);
        $this->checkVarAndSet('vcard', true);
    }
}
