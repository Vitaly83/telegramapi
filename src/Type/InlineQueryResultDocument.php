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
 * Represents a link to a file. By default, this file will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the file. Currently, only .PDF and .ZIP files can be sent using this method.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultDocument extends InlineQueryResult
{
    const MIME_TYPE_PDF = 'application/pdf';
    const MIME_TYPE_ZIP = 'application/zip';

    /**
     * Type of the result, must be document
     *
     * @var
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    public $id;

    /**
     * Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * Optional. Caption of the document to be sent, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * A valid URL for the file
     *
     * @var string
     */
    public $document_url;

    /**
     * Mime type of the content of the file, either “application/pdf” or “application/zip”
     *
     * @var string
     */
    public $mime_type;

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
     * Optional. Content of the message to be sent instead of the file
     *
     * @var InputMessageContent
     */
    public $input_message_content;

    /**
     * Optional. URL of the thumbnail (jpeg only) for the file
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

        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('document_url', true);
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('thumb_width', true);
        $this->checkVarAndSet('thumb_height', true);
    }
}
