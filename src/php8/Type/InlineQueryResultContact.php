<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2026 Vitaly Khatlamadzhiyan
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

use stdClass;
use Telegram\Exception;

/**
 * Represents a contact with a phone number. By default, this contact will be sent by the user. Alternatively, you can
 * use input_message_content to send a message with the specified content instead of the contact.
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
    protected ?string $type = self::TYPE_CONTACT;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Contact's phone number
     *
     * @var string
     */
    protected ?string $phone_number = null;

    /**
     * Contact's first name
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Contact's last name
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. Additional data about the contact in the form of a vCard, 0-2048 bytes
     *
     * @see https://en.wikipedia.org/wiki/VCard
     *
     * @var string
     */
    protected ?string $vcard = null;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @var InlineKeyboardMarkup
     */
    protected ?InlineKeyboardMarkup $reply_markup = null;

    /**
     * Optional. Content of the message to be sent instead of the contact
     *
     * @var InputMessageContent
     */
    protected InputMessageContent|stdClass|null $input_message_content = null;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    protected ?string $thumbnail_url = null;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    protected ?int $thumbnail_width = null;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    protected ?int $thumbnail_height = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhoneNumber(): ?string
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return $this
     */
    public function setPhoneNumber(?string $phone_number): static
    {
        $this->phone_number = $phone_number;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName(?string $first_name): static
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName(?string $last_name): static
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getVcard(): ?string
    {
        return $this->vcard;
    }

    /**
     * @param string $vcard
     *
     * @return $this
     */
    public function setVcard(?string $vcard): static
    {
        $this->vcard = $vcard;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup(): ?InlineKeyboardMarkup
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return $this
     */
    public function setReplyMarkup(?InlineKeyboardMarkup $reply_markup): static
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent(): InputMessageContent|stdClass|null
    {
        return $this->input_message_content;
    }

    /**
     * @param InputMessageContent $input_message_content
     *
     * @return $this
     */
    public function setInputMessageContent(InputMessageContent|stdClass|null $input_message_content): static
    {
        $this->input_message_content = $input_message_content;

        return $this;
    }

    /**
     * @return string
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail_url;
    }

    /**
     * @param string $thumbnail_url
     *
     * @return $this
     */
    public function setThumbnailUrl(?string $thumbnail_url): static
    {
        $this->thumbnail_url = $thumbnail_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailWidth(): ?int
    {
        return $this->thumbnail_width;
    }

    /**
     * @param integer $thumbnail_width
     *
     * @return $this
     */
    public function setThumbnailWidth(?int $thumbnail_width): static
    {
        $this->thumbnail_width = $thumbnail_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getThumbnailHeight(): ?int
    {
        return $this->thumbnail_height;
    }

    /**
     * @param integer $thumbnail_height
     *
     * @return $this
     */
    public function setThumbnailHeight(?int $thumbnail_height): static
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
    #[\Override]
    protected function _check(): void
    {
        //$this->checkVarAndSet('type');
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
