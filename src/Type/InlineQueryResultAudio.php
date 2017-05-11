<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 13.01.17
 * Time: 23:59
 */

namespace Telegram\Type;

/**
 * Represents a link to an mp3 audio file. By default, this audio file will be sent by the user. Alternatively, you can use input_message_content to send a message with the specified content instead of the audio.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultAudio extends InlineQueryResult
{
    /**
     * Type of the result, must be audio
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
     * A valid URL for the audio file
     *
     * @var string
     */
    public $audio_url;

    /**
     * Title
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
     * Optional. Performer
     *
     * @var string
     */
    public $performer;

    /**
     * Optional. Audio duration in seconds
     *
     * @var integer
     */
    public $audio_duration;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the audio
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
        $this->checkVarAndSet('audio_url');
        $this->checkVarAndSet('title');

        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('performer', true);
        $this->checkVarAndSet('audio_duration', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
