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
 * Represents the content of a location message to be sent as the result of an inline query.
 *
 * @see     https://core.telegram.org/bots/api#inputlocationmessagecontent
 *
 * @package Telegram\Type
 */
class InputLocationMessageContent extends InputMessageContent
{
    /**
     * Latitude of the location in degrees
     *
     * @var float
     */
    protected ?float $latitude = null;

    /**
     * Longitude of the location in degrees
     *
     * @var float
     */
    protected ?float $longitude = null;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');

        $this->checkVarAndSet('horizontal_accuracy', true);
        $this->checkVarAndSet('live_period', true);
        $this->checkVarAndSet('heading', true);
        $this->checkVarAndSet('proximity_alert_radius', true);
    }
}
