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

use Telegram\Exception;

/**
 * Represents a video to be sent.
 *
 * @see     https://core.telegram.org/bots/api#inputmediavideo
 *
 * @package Telegram\Type
 */
class InputMediaVideo extends InputMedia
{
    /**
     * Type of the media, must be video
     *
     * @var string
     */
    protected $type = self::TYPE_VIDEO;

    /**
     * File to send. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL
     * for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using
     * multipart/form-data under <file_attach_name> name. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $media;

    /**
     * Optional. Thumbnail of the file sent; can be ignored if thumbnail generation for the file is supported
     * server-side. The thumbnail should be in JPEG format and less than 200 kB in size. A thumbnail's width and height
     * should not exceed 320. Ignored if the file is not uploaded using multipart/form-data. Thumbnails can't be reused
     * and can be only uploaded as a new file, so you can pass “attach://<file_attach_name>” if the thumbnail was
     * uploaded using multipart/form-data under <file_attach_name>. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $thumbnail;

    /**
     * Optional. Cover for the video in the message. Pass a file_id to send a file that exists on the Telegram servers
     * (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass
     * “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More
     * information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $cover;

    /**
     * Optional. Start timestamp for the video in the message
     *
     * @var integer
     */
    protected $start_timestamp;

    /**
     * Optional. Caption of the video to be sent, 0-1024 characters after entities parsing
     *
     * @var string
     */
    protected $caption;

    /**
     * Optional. Mode for parsing entities in the video caption. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected $parse_mode;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var MessageEntity[]
     */
    protected $caption_entities;

    /**
     * Optional. Pass True if the caption must be shown above the message media
     *
     * @var boolean
     */
    protected $show_caption_above_media;

    /**
     * Optional. Video width
     *
     * @var integer
     */
    protected $width;

    /**
     * Optional. Video height
     *
     * @var integer
     */
    protected $height;

    /**
     * Optional. Video duration in seconds
     *
     * @var integer
     */
    protected $duration;

    /**
     * Optional. Pass True if the uploaded video is suitable for streaming
     *
     * @var boolean
     */
    protected $supports_streaming;

    /**
     * Optional. Pass True if the video needs to be covered with a spoiler animation
     *
     * @var boolean
     */
    protected $has_spoiler;

    /**
     * @return InputFile|string
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param InputFile|string $media
     *
     * @return $this
     */
    public function setMedia($media)
    {
        $this->media = $media;

        return $this;
    }

    /**
     * @return InputFile|string
     */
    public function getThumbnail()
    {
        return $this->thumbnail;
    }

    /**
     * @param InputFile|string $thumbnail
     *
     * @return $this
     */
    public function setThumbnail($thumbnail)
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * @return InputFile|string
     */
    public function getCover()
    {
        return $this->cover;
    }

    /**
     * @param InputFile|string $cover
     *
     * @return $this
     */
    public function setCover($cover)
    {
        $this->cover = $cover;

        return $this;
    }

    /**
     * @return integer
     */
    public function getStartTimestamp()
    {
        return $this->start_timestamp;
    }

    /**
     * @param integer $start_timestamp
     *
     * @return $this
     */
    public function setStartTimestamp($start_timestamp)
    {
        $this->start_timestamp = $start_timestamp;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode()
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return $this
     */
    public function setParseMode($parse_mode)
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities()
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities($caption_entities)
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia()
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia($show_caption_above_media)
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * @param integer $width
     *
     * @return $this
     */
    public function setWidth($width)
    {
        $this->width = $width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * @param integer $height
     *
     * @return $this
     */
    public function setHeight($height)
    {
        $this->height = $height;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * @param integer $duration
     *
     * @return $this
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsStreaming()
    {
        return $this->supports_streaming;
    }

    /**
     * @param boolean $supports_streaming
     *
     * @return $this
     */
    public function setSupportsStreaming($supports_streaming)
    {
        $this->supports_streaming = $supports_streaming;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasSpoiler()
    {
        return $this->has_spoiler;
    }

    /**
     * @param boolean $has_spoiler
     *
     * @return $this
     */
    public function setHasSpoiler($has_spoiler)
    {
        $this->has_spoiler = $has_spoiler;

        return $this;
    }

    /**
     * Alias of isHasSpoiler()
     *
     * @return boolean
     */
    public function hasSpoiler()
    {
        return $this->has_spoiler;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('media');

        $this->checkVarAndSet('thumbnail', true);
        $this->checkVarAndSet('cover', true);
        $this->checkVarAndSet('start_timestamp', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('width', true);
        $this->checkVarAndSet('height', true);
        $this->checkVarAndSet('duration', true);
        $this->checkVarAndSet('supports_streaming', true);
        $this->checkVarAndSet('has_spoiler', true);
    }
}
