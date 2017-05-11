<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 13.01.17
 * Time: 23:51
 */

namespace Telegram\Type;

/**
 * Represents a link to an animated GIF file. By default, this animated GIF file will be sent by the user with optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the animation.
 *
 * @package Telegram
 */
class InlineQueryResultGif extends InlineQueryResult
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
     * A valid URL for the GIF file. File size must not exceed 1MB
     *
     * @var string
     */
    public $gif_url;

    /**
     * Optional. Width of the GIF
     *
     * @var integer
     */
    public $gif_width;

    /**
     * Optional. Height of the GIF
     *
     * @var integer
     */
    public $gif_height;

    /**
     * URL of the static thumbnail for the result (jpeg or gif)
     *
     * @var string
     */
    public $thumb_url;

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
        $this->checkVarAndSet('gif_url');

        $this->checkVarAndSet('gif_width', true);
        $this->checkVarAndSet('gif_height', true);
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
