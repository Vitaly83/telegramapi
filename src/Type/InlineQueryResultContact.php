<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:05
 */

namespace Telegram\Type;

/**
 * Represents a contact with a phone number. By default, this contact will be sent by the user. Alternatively, you can use input_message_content to send a message with the specified content instead of the contact.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultContact extends InlineQueryResult
{
    /**
     * Type of the result, must be contact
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
     * Contact's phone number
     *
     * @var string
     */
    public $phone_number;

    /**
     * Contact's first name
     *
     * @var string
     */
    public $first_name;

    /**
     * Optional. Contact's last name
     *
     * @var string
     */
    public $last_name;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the contact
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
        $this->checkVarAndSet('phone_number');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('thumb_width', true);
        $this->checkVarAndSet('thumb_height', true);
    }
}
