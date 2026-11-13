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
 * This object represents a video message.
 *
 * @see     https://core.telegram.org/bots/api#videonote
 * @see     https://telegram.org/blog/video-messages-and-telescope
 *
 * @package Telegram\Type
 */
class VideoNote extends Generic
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
     * Video width and height (diameter of the video message) as defined by the sender
     *
     * @var integer
     */
    protected ?int $length = null;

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
     * Optional. File size in bytes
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
    public function getLength(): ?int
    {
        return $this->length;
    }

    /**
     * @param integer $length
     *
     * @return $this
     */
    public function setLength(?int $length): static
    {
        $this->length = $length;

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
        $this->checkVarAndSet('length');
        $this->checkVarAndSet('duration');

        $this->checkVarAndSet('thumbnail', true, PhotoSize::class);
        $this->checkVarAndSet('file_size', true);
    }
}
