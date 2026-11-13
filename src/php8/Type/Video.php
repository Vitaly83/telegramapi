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
 * This object represents a video file.
 *
 * @see     https://core.telegram.org/bots/api#video
 *
 * @package Telegram\Type
 */
class Video extends Generic
{
    /**
     * Identifier for this file, which can be used to download or reuse the file
     *
     * @var string
     */
    protected ?string $file_id = null;

    /**
     * Unique identifier for this file, which is supposed to be the same over time and for different bots. Can't be used
     * to download or reuse the file.
     *
     * @var string
     */
    protected ?string $file_unique_id = null;

    /**
     * Video width as defined by the sender
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Video height as defined by the sender
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * Duration of the video in seconds as defined by the sender
     *
     * @var integer
     */
    protected ?int $duration = null;

    /**
     * Optional. Video thumbnail
     *
     * @var PhotoSize
     */
    protected ?PhotoSize $thumbnail = null;

    /**
     * Optional. Available sizes of the cover of the video in the message
     *
     * @var PhotoSize[]
     */
    protected ?array $cover = null;

    /**
     * Optional. Timestamp in seconds from which the video will play in the message
     *
     * @var integer
     */
    protected ?int $start_timestamp = null;

    /**
     * Optional. List of available qualities of the video
     *
     * @var VideoQuality[]
     */
    protected ?array $qualities = null;

    /**
     * Optional. Original filename as defined by the sender
     *
     * @var string
     */
    protected ?string $file_name = null;

    /**
     * Optional. MIME type of the file as defined by the sender
     *
     * @var string
     */
    protected ?string $mime_type = null;

    /**
     * Optional. File size in bytes. It can be bigger than 2^31 and some programming languages may have
     * difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a signed 64-bit integer
     * or double-precision float type are safe for storing this value.
     *
     * @var integer
     */
    protected ?int $file_size = null;

    /**
     * @return string
     */
    public function getFileId(): ?string
    {
        return $this->file_id;
    }

    /**
     * @param string $file_id
     *
     * @return $this
     */
    public function setFileId(?string $file_id): static
    {
        $this->file_id = $file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFileUniqueId(): ?string
    {
        return $this->file_unique_id;
    }

    /**
     * @param string $file_unique_id
     *
     * @return $this
     */
    public function setFileUniqueId(?string $file_unique_id): static
    {
        $this->file_unique_id = $file_unique_id;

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
     * @return PhotoSize
     */
    public function getThumbnail(): ?PhotoSize
    {
        return $this->thumbnail;
    }

    /**
     * @param PhotoSize $thumbnail
     *
     * @return $this
     */
    public function setThumbnail(?PhotoSize $thumbnail): static
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getCover(): ?array
    {
        return $this->cover;
    }

    /**
     * @param PhotoSize[] $cover
     *
     * @return $this
     */
    public function setCover(?array $cover): static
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
     * @return VideoQuality[]
     */
    public function getQualities(): ?array
    {
        return $this->qualities;
    }

    /**
     * @param VideoQuality[] $qualities
     *
     * @return $this
     */
    public function setQualities(?array $qualities): static
    {
        $this->qualities = $qualities;

        return $this;
    }

    /**
     * @return string
     */
    public function getFileName(): ?string
    {
        return $this->file_name;
    }

    /**
     * @param string $file_name
     *
     * @return $this
     */
    public function setFileName(?string $file_name): static
    {
        $this->file_name = $file_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getMimeType(): ?string
    {
        return $this->mime_type;
    }

    /**
     * @param string $mime_type
     *
     * @return $this
     */
    public function setMimeType(?string $mime_type): static
    {
        $this->mime_type = $mime_type;

        return $this;
    }

    /**
     * @return integer
     */
    public function getFileSize(): ?int
    {
        return $this->file_size;
    }

    /**
     * @param integer $file_size
     *
     * @return $this
     */
    public function setFileSize(?int $file_size): static
    {
        $this->file_size = $file_size;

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
        $this->checkVarAndSet('file_id');
        $this->checkVarAndSet('file_unique_id');
        $this->checkVarAndSet('width');
        $this->checkVarAndSet('height');
        $this->checkVarAndSet('duration');

        $this->checkVarAndSet('thumbnail', true, PhotoSize::class);
        $this->checkVarArrayAndSet('cover', true, PhotoSize::class);
        $this->checkVarAndSet('start_timestamp', true);
        $this->checkVarArrayAndSet('qualities', true, VideoQuality::class);
        $this->checkVarAndSet('file_name', true);
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
