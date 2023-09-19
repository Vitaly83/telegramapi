<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
 * Represents a contact with a phone number. By default, this contact will be sent by the user. Alternatively, you can
 * use input_message_content to send a message with the specified content instead of the contact.
 *
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultcontact
 *
 * @package Telegram\Type
 */
class InlineQueryResultContact extends InlineQueryResult
{
    /**
     * Type of the result, must be contact
     *
     * @var string
     */
    protected $type;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    protected $id;

    /**
     * Contact's phone number
     *
     * @var string
     */
    protected $phone_number;

    /**
     * Contact's first name
     *
     * @var string
     */
    protected $first_name;

    /**
     * Optional. Contact's last name
     *
     * @var string
     */
    protected $last_name;

    /**
     * Optional. Additional data about the contact in the form of a vCard, 0-2048 bytes
     *
     * @var string
     */
    protected $vcard;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the contact
     *
     * @var InputMessageContent
     */
    protected $input_message_content;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    protected $thumbnail_url;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    protected $thumbnail_width;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    protected $thumbnail_height;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhoneNumber()
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return $this
     */
    public function setPhoneNumber($phone_number)
    {
        $this->phone_number = $phone_number;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName()
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName($first_name)
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName()
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName($last_name)
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getVcard()
    {
        return $this->vcard;
    }

    /**
     * @param string $vcard
     *
     * @return $this
     */
    public function setVcard($vcard)
    {
        $this->vcard = $vcard;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup($reply_markup)
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent()
    {
        return $this->input_message_content;
    }

    /**
     * @param InputMessageContent $input_message_content
     *
     * @return $this
     */
    public function setInputMessageContent($input_message_content)
    {
        $this->input_message_content = $input_message_content;

        return $this;
    }

    /**
     * @return string
     */
    public function getThumbnailUrl()
    {
        return $this->thumbnail_url;
    }

    /**
     * @param string $thumbnail_url
     *
     * @return $this
     */
    public function setThumbnailUrl($thumbnail_url)
    {
        $this->thumbnail_url = $thumbnail_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailWidth()
    {
        return $this->thumbnail_width;
    }

    /**
     * @param integer $thumbnail_width
     *
     * @return $this
     */
    public function setThumbnailWidth($thumbnail_width)
    {
        $this->thumbnail_width = $thumbnail_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailHeight()
    {
        return $this->thumbnail_height;
    }

    /**
     * @param integer $thumbnail_height
     *
     * @return $this
     */
    public function setThumbnailHeight($thumbnail_height)
    {
        $this->thumbnail_height = $thumbnail_height;

        return $this;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('phone_number');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('vcard', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
        $this->checkVarAndSet('thumbnail_url', true);
        $this->checkVarAndSet('thumbnail_width', true);
        $this->checkVarAndSet('thumbnail_height', true);
    }
}
