<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:00
 */

namespace Telegram\Type;

/**
 * Represents a link to a voice recording in an .ogg container encoded with OPUS. By default, this voice recording will be sent by the user. Alternatively, you can use input_message_content to send a message with the specified content instead of the the voice message.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultVoice extends InlineQueryResult
{
    /**
     * Type of the result, must be voice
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
     * A valid URL for the voice recording
     *
     * @var string
     */
    public $voice_url;

    /**
     * Recording title
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Caption, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * Optional. Recording duration in seconds
     *
     * @var integer
     */
    public $voice_duration;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the voice recording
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
        $this->checkVarAndSet('voice_url');
        $this->checkVarAndSet('title');

        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('voice_duration', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
