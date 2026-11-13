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
 * This object represents a point on the map.
 *
 * @see     https://core.telegram.org/bots/api#location
 *
 * @package Telegram\Type
 */
class Location extends Generic
{
    /**
     * Latitude as defined by the sender
     *
     * @var float
     */
    protected $latitude;

    /**
     * Longitude as defined by the sender
     *
     * @var float
     */
    protected $longitude;

    /**
     * Optional. The radius of uncertainty for the location, measured in meters; 0-1500
     *
     * @var float
     */
    protected $horizontal_accuracy;

    /**
     * Optional. Time relative to the message sending date, during which the location can be updated; in seconds. For
     * active live locations only.
     *
     * @var integer
     */
    protected $live_period;

    /**
     * Optional. The direction in which user is moving, in degrees; 1-360. For active live locations only.
     *
     * @var integer
     */
    protected $heading;

    /**
     * Optional. The maximum distance for proximity alerts about approaching another chat member, in meters. For sent
     * live locations only.
     *
     * @var integer
     */
    protected $proximity_alert_radius;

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
     * @return float
     */
    public function getHorizontalAccuracy()
    {
        return $this->horizontal_accuracy;
    }

    /**
     * @param float $horizontal_accuracy
     *
     * @return $this
     */
    public function setHorizontalAccuracy($horizontal_accuracy)
    {
        $this->horizontal_accuracy = $horizontal_accuracy;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLivePeriod()
    {
        return $this->live_period;
    }

    /**
     * @param integer $live_period
     *
     * @return $this
     */
    public function setLivePeriod($live_period)
    {
        $this->live_period = $live_period;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeading()
    {
        return $this->heading;
    }

    /**
     * @param integer $heading
     *
     * @return $this
     */
    public function setHeading($heading)
    {
        $this->heading = $heading;

        return $this;
    }

    /**
     * @return integer
     */
    public function getProximityAlertRadius()
    {
        return $this->proximity_alert_radius;
    }

    /**
     * @param integer $proximity_alert_radius
     *
     * @return $this
     */
    public function setProximityAlertRadius($proximity_alert_radius)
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
    protected function _check()
    {
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');

        $this->checkVarAndSet('horizontal_accuracy', true);
        $this->checkVarAndSet('live_period', true);
        $this->checkVarAndSet('heading', true);
        $this->checkVarAndSet('proximity_alert_radius', true);
    }
}
