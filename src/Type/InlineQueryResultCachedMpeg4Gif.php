<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:08
 */

namespace Telegram\Type;

/**
 * Represents a link to a video animation (H.264/MPEG-4 AVC video without sound) stored on the Telegram servers. By default, this animated MPEG-4 file will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the animation.
 *
 * @package Telegram
 */
class InlineQueryResultCachedMpeg4Gif extends InlineQueryResult
{
    /**
     * Type of the result, must be mpeg4_gif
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
     * A valid file identifier for the MP4 file
     *
     * @var string
     */
    public $mpeg4_file_id;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Caption of the MPEG-4 file to be sent, 0-200 characters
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
     * Optional. Content of the message to be sent instead of the video animation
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
        $this->checkVarAndSet('mpeg4_file_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
