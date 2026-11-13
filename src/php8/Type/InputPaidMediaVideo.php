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

use CURLFile;
use Telegram\Exception;

/**
 * The paid media to send is a video.
 *
 * @see     https://core.telegram.org/bots/api#inputpaidmediavideo
 *
 * @package Telegram\Type
 */
class InputPaidMediaVideo extends InputPaidMedia
{
    /**
     * Type of the media, must be video
     *
     * @var string
     */
    protected ?string $type = self::TYPE_VIDEO;

    /**
     * File to send. Pass a file_id to send a file that exists on the Telegram servers (recommended), pass an HTTP URL
     * for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to upload a new one using
     * multipart/form-data under <file_attach_name> name. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $media = null;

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
    protected CURLFile|string|null $thumbnail = null;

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
    protected CURLFile|string|null $cover = null;

    /**
     * Optional. Start timestamp for the video in the message
     *
     * @var integer
     */
    protected ?int $start_timestamp = null;

    /**
     * Optional. Video width
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Optional. Video height
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * Optional. Video duration in seconds
     *
     * @var integer
     */
    protected ?int $duration = null;

    /**
     * Optional. Pass True if the uploaded video is suitable for streaming
     *
     * @var boolean
     */
    protected ?bool $supports_streaming = null;

    /**
     * @return InputFile|string
     */
    public function getMedia(): CURLFile|string|null
    {
        return $this->media;
    }

    /**
     * @param InputFile|string $media
     *
     * @return $this
     */
    public function setMedia(CURLFile|string|null $media): static
    {
        $this->media = $media;

        return $this;
    }

    /**
     * @return InputFile|string
     */
    public function getThumbnail(): CURLFile|string|null
    {
        return $this->thumbnail;
    }

    /**
     * @param InputFile|string $thumbnail
     *
     * @return $this
     */
    public function setThumbnail(CURLFile|string|null $thumbnail): static
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * @return InputFile|string
     */
    public function getCover(): CURLFile|string|null
    {
        return $this->cover;
    }

    /**
     * @param InputFile|string $cover
     *
     * @return $this
     */
    public function setCover(CURLFile|string|null $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    /**
     * @return integer
     */
    public function getStartTimestamp(): ?int
    {
        return $this->start_timestamp;
    }

    /**
     * @param integer $start_timestamp
     *
     * @return $this
     */
    public function setStartTimestamp(?int $start_timestamp): static
    {
        $this->start_timestamp = $start_timestamp;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWidth(): ?int
    {
        return $this->width;
    }

    /**
     * @param integer $width
     *
     * @return $this
     */
    public function setWidth(?int $width): static
    {
        $this->width = $width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeight(): ?int
    {
        return $this->height;
    }

    /**
     * @param integer $height
     *
     * @return $this
     */
    public function setHeight(?int $height): static
    {
        $this->height = $height;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDuration(): ?int
    {
        return $this->duration;
    }

    /**
     * @param integer $duration
     *
     * @return $this
     */
    public function setDuration(?int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSupportsStreaming(): ?bool
    {
        return $this->supports_streaming;
    }

    /**
     * @param boolean $supports_streaming
     *
     * @return $this
     */
    public function setSupportsStreaming(?bool $supports_streaming): static
    {
        $this->supports_streaming = $supports_streaming;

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
        $this->checkVarAndSet('media');

        $this->checkVarAndSet('thumbnail', true);
        $this->checkVarAndSet('cover', true);
        $this->checkVarAndSet('start_timestamp', true);
        $this->checkVarAndSet('width', true);
        $this->checkVarAndSet('height', true);
        $this->checkVarAndSet('duration', true);
        $this->checkVarAndSet('supports_streaming', true);
    }
}
