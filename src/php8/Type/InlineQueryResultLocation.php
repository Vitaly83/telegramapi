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

use stdClass;
use Telegram\Exception;

/**
 * Represents a location on a map. By default, the location will be sent by the user. Alternatively, you can use
 * input_message_content to send a message with the specified content instead of the location.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultlocation
 *
 * @package Telegram\Type
 */
class InlineQueryResultLocation extends InlineQueryResult
{
    /**
     * Type of the result, must be location
     *
     * @var string
     */
    protected ?string $type = self::TYPE_LOCATION;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    protected ?string $id = null;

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
     * Location title
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. The radius of uncertainty for the location, measured in meters; 0-1500
     *
     * @var float
     */
    protected ?float $horizontal_accuracy = null;

    /**
     * Optional. Period in seconds during which the location can be updated, must be between 60 and 86400, or 0x7FFFFFFF
     * for live locations that can be edited indefinitely
     *
     * @var integer
     */
    protected ?int $live_period = null;

    /**
     * Optional. For live locations, a direction in which the user is moving, in degrees. Must be between 1 and 360 if
     * specified.
     *
     * @var integer
     */
    protected ?int $heading = null;

    /**
     * Optional. For live locations, a maximum distance for proximity alerts about approaching another chat member, in
     * meters. Must be between 1 and 100000 if specified.
     *
     * @var integer
     */
    protected ?int $proximity_alert_radius = null;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @var InlineKeyboardMarkup
     */
    protected ?InlineKeyboardMarkup $reply_markup = null;

    /**
     * Optional. Content of the message to be sent instead of the location
     *
     * @var InputMessageContent
     */
    protected InputMessageContent|stdClass|null $input_message_content = null;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    protected ?string $thumbnail_url = null;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    protected ?int $thumbnail_width = null;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    protected ?int $thumbnail_height = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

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
     * @return float
     */
    public function getHorizontalAccuracy(): ?float
    {
        return $this->horizontal_accuracy;
    }

    /**
     * @param float $horizontal_accuracy
     *
     * @return $this
     */
    public function setHorizontalAccuracy(?float $horizontal_accuracy): static
    {
        $this->horizontal_accuracy = $horizontal_accuracy;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLivePeriod(): ?int
    {
        return $this->live_period;
    }

    /**
     * @param integer $live_period
     *
     * @return $this
     */
    public function setLivePeriod(?int $live_period): static
    {
        $this->live_period = $live_period;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeading(): ?int
    {
        return $this->heading;
    }

    /**
     * @param integer $heading
     *
     * @return $this
     */
    public function setHeading(?int $heading): static
    {
        $this->heading = $heading;

        return $this;
    }

    /**
     * @return integer
     */
    public function getProximityAlertRadius(): ?int
    {
        return $this->proximity_alert_radius;
    }

    /**
     * @param integer $proximity_alert_radius
     *
     * @return $this
     */
    public function setProximityAlertRadius(?int $proximity_alert_radius): static
    {
        $this->proximity_alert_radius = $proximity_alert_radius;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup(): ?InlineKeyboardMarkup
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup(?InlineKeyboardMarkup $reply_markup): static
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent(): InputMessageContent|stdClass|null
    {
        return $this->input_message_content;
    }

    /**
     * @param InputMessageContent $input_message_content
     *
     * @return $this
     */
    public function setInputMessageContent(InputMessageContent|stdClass|null $input_message_content): static
    {
        $this->input_message_content = $input_message_content;

        return $this;
    }

    /**
     * @return string
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail_url;
    }

    /**
     * @param string $thumbnail_url
     *
     * @return $this
     */
    public function setThumbnailUrl(?string $thumbnail_url): static
    {
        $this->thumbnail_url = $thumbnail_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailWidth(): ?int
    {
        return $this->thumbnail_width;
    }

    /**
     * @param integer $thumbnail_width
     *
     * @return $this
     */
    public function setThumbnailWidth(?int $thumbnail_width): static
    {
        $this->thumbnail_width = $thumbnail_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailHeight(): ?int
    {
        return $this->thumbnail_height;
    }

    /**
     * @param integer $thumbnail_height
     *
     * @return $this
     */
    public function setThumbnailHeight(?int $thumbnail_height): static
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
    #[\Override]
    protected function _check(): void
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');
        $this->checkVarAndSet('title');

        $this->checkVarAndSet('horizontal_accuracy', true);
        $this->checkVarAndSet('live_period', true);
        $this->checkVarAndSet('heading', true);
        $this->checkVarAndSet('proximity_alert_radius', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
        $this->checkVarAndSet('thumbnail_url', true);
        $this->checkVarAndSet('thumbnail_width', true);
        $this->checkVarAndSet('thumbnail_height', true);
    }
}
