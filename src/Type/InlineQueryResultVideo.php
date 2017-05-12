<?php
/*
 * MIT License
 *
 * Copyright (c) 2017 Vitaly Khatlamadzhiyan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */

namespace Telegram\Type;

/**
 * Represents a link to a page containing an embedded video player or a video file. By default, this video file will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the video.
 *
 * @package Telegram
 */
class InlineQueryResultVideo extends InlineQueryResult
{
    const MIME_TYPE_HTML = 'text/html';
    const MIME_TYPE_MP4  = 'video/mp4';

    /**
     * Type of the result, must be video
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
     * A valid URL for the embedded video player or video file
     *
     * @var string
     */
    public $video_url;

    /**
     * Mime type of the content of video url, “text/html” or “video/mp4”
     *
     * @var string
     */
    public $mime_type;

    /**
     * URL of the thumbnail (jpeg only) for the video
     *
     * @var string
     */
    public $thumb_url;

    /**
     * Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Caption of the video to be sent, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * Optional. Video width
     *
     * @var integer
     */
    public $video_width;

    /**
     * Optional. Video height
     *
     * @var integer
     */
    public $video_height;

    /**
     * Optional. Video duration in seconds
     *
     * @var integer
     */
    public $video_duration;

    /**
     * Optional. Short description of the result
     *
     * @var string
     */
    public $description;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the video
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
        $this->checkVarAndSet('video_url');
        $this->checkVarAndSet('mime_type');
        $this->checkVarAndSet('thumb_url');
        $this->checkVarAndSet('title');

        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('video_width', true);
        $this->checkVarAndSet('video_height', true);
        $this->checkVarAndSet('video_duration', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
