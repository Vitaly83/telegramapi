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
 * Represents a link to a video animation (H.264/MPEG-4 AVC video without sound). By default, this animated MPEG-4 file
 * will be sent by the user with optional caption. Alternatively, you can use input_message_content to send a message
 * with the specified content instead of the animation.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultmpeg4gif
 *
 * @package Telegram\Type
 */
class InlineQueryResultMpeg4Gif extends InlineQueryResult
{
    const string THUMBNAIL_MIME_TYPE_IMAGE_JPEG = 'image/jpeg';
    const string THUMBNAIL_MIME_TYPE_IMAGE_GIF  = 'image/gif';
    const string THUMBNAIL_MIME_TYPE_VIDEO_MP4  = 'video/mp4';

    /**
     * Type of the result, must be mpeg4_gif
     *
     * @var string
     */
    protected ?string $type = self::TYPE_MPEG4_GIF;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * A valid URL for the MPEG4 file
     *
     * @var string
     */
    protected ?string $mpeg4_url = null;

    /**
     * Optional. Video width
     *
     * @var integer
     */
    protected ?int $mpeg4_width = null;

    /**
     * Optional. Video height
     *
     * @var integer
     */
    protected ?int $mpeg4_height = null;

    /**
     * Optional. Video duration in seconds
     *
     * @var integer
     */
    protected ?int $mpeg4_duration = null;

    /**
     * URL of the static (JPEG or GIF) or animated (MPEG4) thumbnail for the result
     *
     * @var string
     */
    protected ?string $thumbnail_url = null;

    /**
     * Optional. MIME type of the thumbnail, must be one of “image/jpeg”, “image/gif”, or “video/mp4”. Defaults to
     * “image/jpeg”.
     *
     * @var string
     */
    protected ?string $thumbnail_mime_type = null;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. Caption of the MPEG-4 file to be sent, 0-1024 characters after entities parsing
     *
     * @var string
     */
    protected ?string $caption = null;

    /**
     * Optional. Mode for parsing entities in the caption. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $parse_mode = null;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var MessageEntity[]
     */
    protected ?array $caption_entities = null;

    /**
     * Optional. Pass True if the caption must be shown above the message media
     *
     * @var boolean
     */
    protected ?bool $show_caption_above_media = null;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots/features#inline-keyboards
     *
     * @var InlineKeyboardMarkup
     */
    protected ?InlineKeyboardMarkup $reply_markup = null;

    /**
     * Optional. Content of the message to be sent instead of the video animation
     *
     * @var InputMessageContent
     */
    protected InputMessageContent|stdClass|null $input_message_content = null;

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
    public function getMpeg4Url(): ?string
    {
        return $this->mpeg4_url;
    }

    /**
     * @param string $mpeg4_url
     *
     * @return $this
     */
    public function setMpeg4Url(?string $mpeg4_url): static
    {
        $this->mpeg4_url = $mpeg4_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMpeg4Width(): ?int
    {
        return $this->mpeg4_width;
    }

    /**
     * @param integer $mpeg4_width
     *
     * @return $this
     */
    public function setMpeg4Width(?int $mpeg4_width): static
    {
        $this->mpeg4_width = $mpeg4_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMpeg4Height(): ?int
    {
        return $this->mpeg4_height;
    }

    /**
     * @param integer $mpeg4_height
     *
     * @return $this
     */
    public function setMpeg4Height(?int $mpeg4_height): static
    {
        $this->mpeg4_height = $mpeg4_height;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMpeg4Duration(): ?int
    {
        return $this->mpeg4_duration;
    }

    /**
     * @param integer $mpeg4_duration
     *
     * @return $this
     */
    public function setMpeg4Duration(?int $mpeg4_duration): static
    {
        $this->mpeg4_duration = $mpeg4_duration;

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
     * @return string
     */
    public function getThumbnailMimeType(): ?string
    {
        return $this->thumbnail_mime_type;
    }

    /**
     * @param string $thumbnail_mime_type
     *
     * @return $this
     */
    public function setThumbnailMimeType(?string $thumbnail_mime_type): static
    {
        $this->thumbnail_mime_type = $thumbnail_mime_type;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption(?string $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode(): ?string
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return $this
     */
    public function setParseMode(?string $parse_mode): static
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities(): ?array
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities(?array $caption_entities): static
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia(): ?bool
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia(?bool $show_caption_above_media): static
    {
        $this->show_caption_above_media = $show_caption_above_media;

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
        $this->checkVarAndSet('mpeg4_url');
        $this->checkVarAndSet('thumbnail_url');

        $this->checkVarAndSet('mpeg4_width', true);
        $this->checkVarAndSet('mpeg4_height', true);
        $this->checkVarAndSet('mpeg4_duration', true);
        $this->checkVarAndSet('thumbnail_mime_type', true);
        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
    }
}
