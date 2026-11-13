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
    protected $file_id;

    /**
     * Unique identifier for this file, which is supposed to be the same over time and for different bots. Can't be used
     * to download or reuse the file.
     *
     * @var string
     */
    protected $file_unique_id;

    /**
     * Video width as defined by the sender
     *
     * @var integer
     */
    protected $width;

    /**
     * Video height as defined by the sender
     *
     * @var integer
     */
    protected $height;

    /**
     * Duration of the video in seconds as defined by the sender
     *
     * @var integer
     */
    protected $duration;

    /**
     * Optional. Video thumbnail
     *
     * @var PhotoSize
     */
    protected $thumbnail;

    /**
     * Optional. Available sizes of the cover of the video in the message
     *
     * @var PhotoSize[]
     */
    protected $cover;

    /**
     * Optional. Timestamp in seconds from which the video will play in the message
     *
     * @var integer
     */
    protected $start_timestamp;

    /**
     * Optional. List of available qualities of the video
     *
     * @var VideoQuality[]
     */
    protected $qualities;

    /**
     * Optional. Original filename as defined by the sender
     *
     * @var string
     */
    protected $file_name;

    /**
     * Optional. MIME type of the file as defined by the sender
     *
     * @var string
     */
    protected $mime_type;

    /**
     * Optional. File size in bytes. It can be bigger than 2^31 and some programming languages may have
     * difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a signed 64-bit integer
     * or double-precision float type are safe for storing this value.
     *
     * @var integer
     */
    protected $file_size;

    /**
     * @return string
     */
    public function getFileId()
    {
        return $this->file_id;
    }

    /**
     * @param string $file_id
     *
     * @return $this
     */
    public function setFileId($file_id)
    {
        $this->file_id = $file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFileUniqueId()
    {
        return $this->file_unique_id;
    }

    /**
     * @param string $file_unique_id
     *
     * @return $this
     */
    public function setFileUniqueId($file_unique_id)
    {
        $this->file_unique_id = $file_unique_id;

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
     * @return PhotoSize
     */
    public function getThumbnail()
    {
        return $this->thumbnail;
    }

    /**
     * @param PhotoSize $thumbnail
     *
     * @return $this
     */
    public function setThumbnail($thumbnail)
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getCover()
    {
        return $this->cover;
    }

    /**
     * @param PhotoSize[] $cover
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
     * @return VideoQuality[]
     */
    public function getQualities()
    {
        return $this->qualities;
    }

    /**
     * @param VideoQuality[] $qualities
     *
     * @return $this
     */
    public function setQualities($qualities)
    {
        $this->qualities = $qualities;

        return $this;
    }

    /**
     * @return string
     */
    public function getFileName()
    {
        return $this->file_name;
    }

    /**
     * @param string $file_name
     *
     * @return $this
     */
    public function setFileName($file_name)
    {
        $this->file_name = $file_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getMimeType()
    {
        return $this->mime_type;
    }

    /**
     * @param string $mime_type
     *
     * @return $this
     */
    public function setMimeType($mime_type)
    {
        $this->mime_type = $mime_type;

        return $this;
    }

    /**
     * @return integer
     */
    public function getFileSize()
    {
        return $this->file_size;
    }

    /**
     * @param integer $file_size
     *
     * @return $this
     */
    public function setFileSize($file_size)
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
    protected function _check()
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
