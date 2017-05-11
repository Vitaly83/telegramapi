<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:33
 */

namespace Telegram\Type;

/**
 * Represents the content of a venue message to be sent as the result of an inline query.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InputVenueMessageContent extends InputMessageContent
{
    /**
     * Latitude of the venue in degrees
     *
     * @var float
     */
    public $latitude;

    /**
     * Longitude of the venue in degrees
     *
     * @var float
     */
    public $longitude;

    /**
     * Name of the venue
     *
     * @var string
     */
    public $title;

    /**
     * Address of the venue
     *
     * @var string
     */
    public $address;

    /**
     * Optional. Foursquare identifier of the venue, if known
     *
     * @var string
     */
    public $foursquare_id;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('address');

        $this->checkVarAndSet('foursquare_id', true);
    }
}
