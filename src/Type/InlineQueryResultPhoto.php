<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:52
 */

namespace Telegram\Type;

/**
 * Represents a link to a photo. By default, this photo will be sent by the user with optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the photo.
 *
 * @package Telegram
 */
class InlineQueryResultPhoto extends InlineQueryResult
{
    /**
     * Type of the result, must be photo
     *
     * @var string
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    public $id;

    /**
     * A valid URL of the photo. Photo must be in jpeg format. Photo size must not exceed 5MB
     *
     * @var string
     */
    public $photo_url;

    /**
     * URL of the thumbnail for the photo
     *
     * @var string
     */
    public $thumb_url;

    /**
     * Optional. Width of the photo
     *
     * @var integer
     */
    public $photo_width;

    /**
     * Optional. Height of the photo
     *
     * @var integer
     */
    public $photo_height;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Short description of the result
     *
     * @var string
     */
    public $description;

    /**
     * Optional. Caption of the photo to be sent, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the photo
     *
     * @var InputMessageContent
     */
    public $input_message_content;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('photo_url');
        $this->checkVarAndSet('thumb_url');

        $this->checkVarAndSet('photo_width', true);
        $this->checkVarAndSet('photo_height', true);
        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
