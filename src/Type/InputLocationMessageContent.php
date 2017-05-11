<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:30
 */

namespace Telegram\Type;

/**
 * Represents the content of a location message to be sent as the result of an inline query.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InputLocationMessageContent extends InputMessageContent
{
    /**
     * Latitude of the location in degrees
     *
     * @var float
     */
    public $latitude;

    /**
     * Longitude of the location in degrees
     *
     * @var float
     */
    public $longitude;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');
    }
}
