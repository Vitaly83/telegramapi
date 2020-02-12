<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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

use Telegram\Exception;

/**
 * Represents a link to an animated GIF file. By default, this animated GIF file will be sent by the user with optional
 * caption. Alternatively, you can use input_message_content to send a message with the specified content instead of
 * the animation.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultgif
 *
 * @package Telegram\Type
 */
class InlineQueryResultGif extends InlineQueryResult
{
    /**
     * Type of the result, must be gif
     *
     * @var string
     */
    protected $type;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    protected $id;

    /**
     * A valid URL for the GIF file. File size must not exceed 1MB
     *
     * @var string
     */
    protected $gif_url;

    /**
     * Optional. Width of the GIF
     *
     * @var integer
     */
    protected $gif_width;

    /**
     * Optional. Height of the GIF
     *
     * @var integer
     */
    protected $gif_height;

    /**
     * Optional. Duration of the GIF
     *
     * @var integer
     */
    protected $gif_duration;

    /**
     * URL of the static thumbnail for the result (jpeg or gif)
     *
     * @var string
     */
    protected $thumb_url;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    protected $title;

    /**
     * Optional. Caption of the GIF file to be sent, 0-1024 characters
     *
     * @var string
     */
    protected $caption;

    /**
     * Optional. Send Markdown or HTML, if you want Telegram apps to show bold, italic, fixed-width text or inline URLs
     * in the media caption.
     *
     * @see https://core.telegram.org/bots/api#markdown-style
     * @see https://core.telegram.org/bots/api#html-style
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected $parse_mode;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the GIF animation
     *
     * @var InputMessageContent
     */
    protected $input_message_content;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getGifUrl()
    {
        return $this->gif_url;
    }

    /**
     * @return int
     */
    public function getGifWidth()
    {
        return $this->gif_width;
    }

    /**
     * @return int
     */
    public function getGifHeight()
    {
        return $this->gif_height;
    }

    /**
     * @return int
     */
    public function getGifDuration()
    {
        return $this->gif_duration;
    }

    /**
     * @return string
     */
    public function getThumbUrl()
    {
        return $this->thumb_url;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @return string
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @return string
     */
    public function getParseMode()
    {
        return $this->parse_mode;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent()
    {
        return $this->input_message_content;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('gif_url');

        $this->checkVarAndSet('gif_width', true);
        $this->checkVarAndSet('gif_height', true);
        $this->checkVarAndSet('gif_duration', true);
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
    }
}
