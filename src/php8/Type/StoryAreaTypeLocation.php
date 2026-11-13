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
 * Describes a story area pointing to a location. Currently, a story can have up to 10 location areas.
 *
 * @see     https://core.telegram.org/bots/api#storyareatypelocation
 *
 * @package Telegram\Type
 */
class StoryAreaTypeLocation extends StoryAreaType
{
    /**
     * Type of the area, always “location”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_LOCATION;

    /**
     * Location latitude in degrees
     *
     * @var float
     */
    protected ?float $latitude = null;

    /**
     * Location longitude in degrees
     *
     * @var float
     */
    protected ?float $longitude = null;

    /**
     * Optional. Address of the location
     *
     * @var LocationAddress
     */
    protected ?LocationAddress $address = null;

    /**
     * @return float
     */
    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    /**
     * @param float $latitude
     *
     * @return $this
     */
    public function setLatitude(?float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    /**
     * @return float
     */
    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    /**
     * @param float $longitude
     *
     * @return $this
     */
    public function setLongitude(?float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    /**
     * @return LocationAddress
     */
    public function getAddress(): ?LocationAddress
    {
        return $this->address;
    }

    /**
     * @param LocationAddress $address
     *
     * @return $this
     */
    public function setAddress(?LocationAddress $address): static
    {
        $this->address = $address;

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
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');

        $this->checkVarAndSet('address', true, LocationAddress::class);
    }
}
