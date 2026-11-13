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
 * Represents a venue to be sent.
 *
 * @see     https://core.telegram.org/bots/api#inputmediavenue
 *
 * @package Telegram\Type
 */
class InputMediaVenue extends InputPollMedia
{
    /**
     * Type of the media, must be venue
     *
     * @var string
     */
    protected ?string $type = self::TYPE_VENUE;

    /**
     * Latitude of the location
     *
     * @var float
     */
    protected ?float $latitude = null;

    /**
     * Longitude of the location
     *
     * @var float
     */
    protected ?float $longitude = null;

    /**
     * Name of the venue
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Address of the venue
     *
     * @var string
     */
    protected ?string $address = null;

    /**
     * Optional. Foursquare identifier of the venue
     *
     * @var string
     */
    protected ?string $foursquare_id = null;

    /**
     * Optional. Foursquare type of the venue, if known. (For example, “arts_entertainment/default”,
     * “arts_entertainment/aquarium” or “food/icecream”.)
     *
     * @var string
     */
    protected ?string $foursquare_type = null;

    /**
     * Optional. Google Places identifier of the venue
     *
     * @var string
     */
    protected ?string $google_place_id = null;

    /**
     * Optional. Google Places type of the venue. (See supported types.)
     *
     * @see https://developers.google.com/places/web-service/supported_types
     *
     * @var string
     */
    protected ?string $google_place_type = null;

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
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getAddress(): ?string
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getFoursquareId(): ?string
    {
        return $this->foursquare_id;
    }

    /**
     * @param string $foursquare_id
     *
     * @return $this
     */
    public function setFoursquareId(?string $foursquare_id): static
    {
        $this->foursquare_id = $foursquare_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFoursquareType(): ?string
    {
        return $this->foursquare_type;
    }

    /**
     * @param string $foursquare_type
     *
     * @return $this
     */
    public function setFoursquareType(?string $foursquare_type): static
    {
        $this->foursquare_type = $foursquare_type;

        return $this;
    }

    /**
     * @return string
     */
    public function getGooglePlaceId(): ?string
    {
        return $this->google_place_id;
    }

    /**
     * @param string $google_place_id
     *
     * @return $this
     */
    public function setGooglePlaceId(?string $google_place_id): static
    {
        $this->google_place_id = $google_place_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getGooglePlaceType(): ?string
    {
        return $this->google_place_type;
    }

    /**
     * @param string $google_place_type
     *
     * @return $this
     */
    public function setGooglePlaceType(?string $google_place_type): static
    {
        $this->google_place_type = $google_place_type;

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
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('address');

        $this->checkVarAndSet('foursquare_id', true);
        $this->checkVarAndSet('foursquare_type', true);
        $this->checkVarAndSet('google_place_id', true);
        $this->checkVarAndSet('google_place_type', true);
    }
}
