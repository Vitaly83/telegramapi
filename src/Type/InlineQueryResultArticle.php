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
 * Represents a link to an article or web page.
 *
 * @package Telegram
 */
class InlineQueryResultArticle extends InlineQueryResult
{
    /**
     * Type of the result, must be article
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
     * Title of the result
     *
     * @var string
     */
    public $title;

    /**
     * Content of the message to be sent
     *
     * @var InputMessageContent
     */
    public $input_message_content;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. URL of the result
     *
     * @var string
     */
    public $url;

    /**
     * Optional. Pass True, if you don't want the URL to be shown in the message
     *
     * @var boolean
     */
    public $hide_url;

    /**
     * Optional. Short description of the result
     *
     * @var string
     */
    public $description;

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
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('input_message_content', false, 'InputMessageContent');

        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('hide_url', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('thumb_width', true);
        $this->checkVarAndSet('thumb_height', true);
    }
}
