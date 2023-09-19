<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
 * Represents a venue. By default, the venue will be sent by the user. Alternatively, you can use input_message_content
 * to send a message with the specified content instead of the venue.
 *
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultvenue
 *
 * @package Telegram\Type
 */
class InlineQueryResultVenue extends InlineQueryResult
{
    /**
     * Type of the result, must be venue
     *
     * @var string
     */
    protected $type;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    protected $id;

    /**
     * Latitude of the venue location in degrees
     *
     * @var float
     */
    protected $latitude;

    /**
     * Longitude of the venue location in degrees
     *
     * @var float
     */
    protected $longitude;

    /**
     * Title of the venue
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
     * Optional. Foursquare identifier of the venue if known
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
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the venue
     *
     * @var InputMessageContent
     */
    protected $input_message_content;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    protected $thumbnail_url;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    protected $thumbnail_width;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    protected $thumbnail_height;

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
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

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
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup($reply_markup)
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent()
    {
        return $this->input_message_content;
    }

    /**
     * @param InputMessageContent $input_message_content
     *
     * @return $this
     */
    public function setInputMessageContent($input_message_content)
    {
        $this->input_message_content = $input_message_content;

        return $this;
    }

    /**
     * @return string
     */
    public function getThumbnailUrl()
    {
        return $this->thumbnail_url;
    }

    /**
     * @param string $thumbnail_url
     *
     * @return $this
     */
    public function setThumbnailUrl($thumbnail_url)
    {
        $this->thumbnail_url = $thumbnail_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailWidth()
    {
        return $this->thumbnail_width;
    }

    /**
     * @param integer $thumbnail_width
     *
     * @return $this
     */
    public function setThumbnailWidth($thumbnail_width)
    {
        $this->thumbnail_width = $thumbnail_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailHeight()
    {
        return $this->thumbnail_height;
    }

    /**
     * @param integer $thumbnail_height
     *
     * @return $this
     */
    public function setThumbnailHeight($thumbnail_height)
    {
        $this->thumbnail_height = $thumbnail_height;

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
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('address');

        $this->checkVarAndSet('foursquare_id', true);
        $this->checkVarAndSet('foursquare_type', true);
        $this->checkVarAndSet('google_place_id', true);
        $this->checkVarAndSet('google_place_type', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
        $this->checkVarAndSet('thumbnail_url', true);
        $this->checkVarAndSet('thumbnail_width', true);
        $this->checkVarAndSet('thumbnail_height', true);
    }
}
