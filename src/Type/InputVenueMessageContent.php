<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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
 * Represents the content of a venue message to be sent as the result of an inline query.
 *
 * @see     https://core.telegram.org/bots/api#inputvenuemessagecontent
 * @see     https://core.telegram.org/bots/api#inputmessagecontent
 *
 * @package Telegram\Type
 */
class InputVenueMessageContent extends InputMessageContent
{
    /**
     * Latitude of the venue in degrees
     *
     * @var float
     */
    protected $latitude;

    /**
     * Longitude of the venue in degrees
     *
     * @var float
     */
    protected $longitude;

    /**
     * Name of the venue
     *
     * @var string
     */
    protected $title;

    /**
     * Address of the venue
     *
     * @var string
     */
    protected $address;

    /**
     * Optional. Foursquare identifier of the venue, if known
     *
     * @var string
     */
    protected $foursquare_id;

    /**
     * Optional. Foursquare type of the venue, if known. (For example, “arts_entertainment/default”,
     * “arts_entertainment/aquarium” or “food/icecream”.)
     *
     * @var string
     */
    protected $foursquare_type;

    /**
     * Optional. Google Places identifier of the venue
     *
     * @var string
     */
    protected $google_place_id;

    /**
     * Optional. Google Places type of the venue. (See supported types.)
     *
     * @see https://developers.google.com/places/web-service/supported_types
     *
     * @var string
     */
    protected $google_place_type;

    /**
     * @return float
     */
    public function getLatitude()
    {
        return $this->latitude;
    }

    /**
     * @param float $latitude
     *
     * @return $this
     */
    public function setLatitude($latitude)
    {
        $this->latitude = $latitude;

        return $this;
    }

    /**
     * @return float
     */
    public function getLongitude()
    {
        return $this->longitude;
    }

    /**
     * @param float $longitude
     *
     * @return $this
     */
    public function setLongitude($longitude)
    {
        $this->longitude = $longitude;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress($address)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getFoursquareId()
    {
        return $this->foursquare_id;
    }

    /**
     * @param string $foursquare_id
     *
     * @return $this
     */
    public function setFoursquareId($foursquare_id)
    {
        $this->foursquare_id = $foursquare_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFoursquareType()
    {
        return $this->foursquare_type;
    }

    /**
     * @param string $foursquare_type
     *
     * @return $this
     */
    public function setFoursquareType($foursquare_type)
    {
        $this->foursquare_type = $foursquare_type;

        return $this;
    }

    /**
     * @return string
     */
    public function getGooglePlaceId()
    {
        return $this->google_place_id;
    }

    /**
     * @param string $google_place_id
     *
     * @return $this
     */
    public function setGooglePlaceId($google_place_id)
    {
        $this->google_place_id = $google_place_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getGooglePlaceType()
    {
        return $this->google_place_type;
    }

    /**
     * @param string $google_place_type
     *
     * @return $this
     */
    public function setGooglePlaceType($google_place_type)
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
    protected function _check()
    {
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
