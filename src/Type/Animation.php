<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
 * This object represents an animation file (GIF or H.264/MPEG-4 AVC video without sound).
 *
 * @see     https://core.telegram.org/bots/api#animation
 *
 * @package Telegram\Type
 */
class Animation extends Generic
{
    /**
     * Identifier for this file, which can be used to download or reuse the file
     *
     * @var string
     */
    protected $file_id;

    /**
     * Unique identifier for this file, which is supposed to be the same over time and for different bots. Can't be
     * used to download or reuse the file.
     *
     * @var string
     */
    protected $file_unique_id;

    /**
     * Video width as defined by sender
     *
     * @var integer
     */
    protected $width;

    /**
     * Video height as defined by sender
     *
     * @var integer
     */
    protected $height;

    /**
     * Duration of the video in seconds as defined by sender
     *
     * @var integer
     */
    protected $duration;

    /**
     * Optional. Animation thumbnail as defined by sender
     *
     * @var PhotoSize
     */
    protected $thumb;

    /**
     * Optional. Original animation filename as defined by sender
     *
     * @var string
     */
    protected $file_name;

    /**
     * Optional. MIME type of the file as defined by sender
     *
     * @var string
     */
    protected $mime_type;

    /**
     * Optional. File size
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
     * @return string
     */
    public function getFileUniqueId()
    {
        return $this->file_unique_id;
    }

    /**
     * @return int
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * @return int
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * @return int
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * @return PhotoSize
     */
    public function getThumb()
    {
        return $this->thumb;
    }

    /**
     * @return string
     */
    public function getFileName()
    {
        return $this->file_name;
    }

    /**
     * @return string
     */
    public function getMimeType()
    {
        return $this->mime_type;
    }

    /**
     * @return int
     */
    public function getFileSize()
    {
        return $this->file_size;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    public function _check()
    {
        $this->checkVarAndSet('file_id');
        $this->checkVarAndSet('file_unique_id');
        $this->checkVarAndSet('width');
        $this->checkVarAndSet('height');
        $this->checkVarAndSet('duration');

        $this->checkVarAndSet('thumb', true, PhotoSize::class);
        $this->checkVarAndSet('file_name', true);
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
