<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:22
 */

namespace Telegram\Type;

/**
 * This object represents a venue.
 *
 * @package Telegram
 */
class Venue extends Generic
{
    /**
     * Venue location
     *
     * @var Location
     */
    public $location;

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
     * Optional. Foursquare identifier of the venue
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
        $this->checkVarAndSet('location', false, 'Location');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('address');

        $this->checkVarAndSet('foursquare_id', true);
    }
}
