<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:04
 */

namespace Telegram\Type;

/**
 * Represents a venue. By default, the venue will be sent by the user. Alternatively, you can use input_message_content to send a message with the specified content instead of the venue.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultVenue extends InlineQueryResult
{
    /**
     * Type of the result, must be venue
     *
     * @var string
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    public $id;

    /**
     * Latitude of the venue location in degrees
     *
     * @var float
     */
    public $latitude;

    /**
     * Longitude of the venue location in degrees
     *
     * @var float
     */
    public $longitude;

    /**
     * Title of the venue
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
     * Optional. Foursquare identifier of the venue if known
     *
     * @var string
     */
    public $foursquare_id;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the venue
     *
     * @var InputMessageContent
     */
    public $input_message_content;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    public $thumb_url;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    public $thumb_width;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    public $thumb_height;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('latitude');
        $this->checkVarAndSet('longitude');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('address');

        $this->checkVarAndSet('foursquare_id', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('thumb_width', true);
        $this->checkVarAndSet('thumb_height', true);
    }
}
