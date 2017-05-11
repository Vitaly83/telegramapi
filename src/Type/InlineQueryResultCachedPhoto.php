<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:07
 */

namespace Telegram\Type;

/**
 * Represents a link to a photo stored on the Telegram servers. By default, this photo will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the photo.
 *
 * @package Telegram
 */
class InlineQueryResultCachedPhoto extends InlineQueryResult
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
     * A valid file identifier of the photo
     *
     * @var string
     */
    public $photo_file_id;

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
        $this->checkVarAndSet('photo_file_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
