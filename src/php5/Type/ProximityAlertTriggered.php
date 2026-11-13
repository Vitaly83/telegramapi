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
 * This object represents the content of a service message, sent whenever a user in the chat triggers a proximity alert
 * set by another user.
 *
 * @see     https://core.telegram.org/bots/api#proximityalerttriggered
 *
 * @package Telegram\Type
 */
class ProximityAlertTriggered extends Generic
{
    /**
     * User that triggered the alert
     *
     * @var User
     */
    protected $traveler;

    /**
     * User that set the alert
     *
     * @var User
     */
    protected $watcher;

    /**
     * The distance between the users
     *
     * @var integer
     */
    protected $distance;

    /**
     * @return User
     */
    public function getTraveler()
    {
        return $this->traveler;
    }

    /**
     * @param User $traveler
     *
     * @return $this
     */
    public function setTraveler($traveler)
    {
        $this->traveler = $traveler;

        return $this;
    }

    /**
     * @return User
     */
    public function getWatcher()
    {
        return $this->watcher;
    }

    /**
     * @param User $watcher
     *
     * @return $this
     */
    public function setWatcher($watcher)
    {
        $this->watcher = $watcher;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDistance()
    {
        return $this->distance;
    }

    /**
     * @param integer $distance
     *
     * @return $this
     */
    public function setDistance($distance)
    {
        $this->distance = $distance;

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
        $this->checkVarAndSet('traveler', false, User::class);
        $this->checkVarAndSet('watcher', false, User::class);
        $this->checkVarAndSet('distance');
    }
}
