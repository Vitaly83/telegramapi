<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:21
 */

namespace Telegram\Type;

/**
 * This object represents a point on the map.
 *
 * @package Telegram
 */
class Location extends Generic
{
    /**
     * Longitude as defined by sender
     *
     * @var float
     */
    public $longitude;

    /**
     * Latitude as defined by sender
     *
     * @var float
     */
    public $latitude;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('longitude');
        $this->checkVarAndSet('latitude');
    }
}
