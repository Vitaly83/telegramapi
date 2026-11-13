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
 * This object represents a shipping address.
 *
 * @see     https://core.telegram.org/bots/api#shippingaddress
 *
 * @package Telegram\Type
 */
class ShippingAddress extends Generic
{
    /**
     * Two-letter ISO 3166-1 alpha-2 country code
     *
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @var string
     */
    protected ?string $country_code = null;

    /**
     * State, if applicable
     *
     * @var string
     */
    protected ?string $state = null;

    /**
     * City
     *
     * @var string
     */
    protected ?string $city = null;

    /**
     * First line for the address
     *
     * @var string
     */
    protected ?string $street_line1 = null;

    /**
     * Second line for the address
     *
     * @var string
     */
    protected ?string $street_line2 = null;

    /**
     * Address post code
     *
     * @var string
     */
    protected ?string $post_code = null;

    /**
     * @return string
     */
    public function getCountryCode(): ?string
    {
        return $this->country_code;
    }

    /**
     * @param string $country_code
     *
     * @return $this
     */
    public function setCountryCode(?string $country_code): static
    {
        $this->country_code = $country_code;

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
     * @return string
     */
    public function getCity(): ?string
    {
        return $this->city;
    }

    /**
     * @param string $city
     *
     * @return $this
     */
    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    /**
     * @return string
     */
    public function getStreetLine1(): ?string
    {
        return $this->street_line1;
    }

    /**
     * @param string $street_line1
     *
     * @return $this
     */
    public function setStreetLine1(?string $street_line1): static
    {
        $this->street_line1 = $street_line1;

        return $this;
    }

    /**
     * @return string
     */
    public function getStreetLine2(): ?string
    {
        return $this->street_line2;
    }

    /**
     * @param string $street_line2
     *
     * @return $this
     */
    public function setStreetLine2(?string $street_line2): static
    {
        $this->street_line2 = $street_line2;

        return $this;
    }

    /**
     * @return string
     */
    public function getPostCode(): ?string
    {
        return $this->post_code;
    }

    /**
     * @param string $post_code
     *
     * @return $this
     */
    public function setPostCode(?string $post_code): static
    {
        $this->post_code = $post_code;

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
        $this->checkVarAndSet('country_code');
        $this->checkVarAndSet('state');
        $this->checkVarAndSet('city');
        $this->checkVarAndSet('street_line1');
        $this->checkVarAndSet('street_line2');
        $this->checkVarAndSet('post_code');
    }
}
