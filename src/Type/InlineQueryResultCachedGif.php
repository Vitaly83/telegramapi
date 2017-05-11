<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:07
 */

namespace Telegram\Type;

/**
 * Represents a link to an animated GIF file stored on the Telegram servers. By default, this animated GIF file will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with specified content instead of the animation.
 *
 * @package Telegram
 */
class InlineQueryResultCachedGif extends InlineQueryResult
{
    /**
     * Type of the result, must be gif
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
     * A valid file identifier for the GIF file
     *
     * @var string
     */
    public $gif_file_id;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Caption of the GIF file to be sent, 0-200 characters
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
     * Optional. Content of the message to be sent instead of the GIF animation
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
        $this->checkVarAndSet('gif_file_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
