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
 * This object represents a video file of a specific quality.
 *
 * @see     https://core.telegram.org/bots/api#videoquality
 *
 * @package Telegram\Type
 */
class VideoQuality extends Generic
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
     * Video width
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Video height
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * Codec that was used to encode the video, for example, “h264”, “h265”, or “av01”
     *
     * @var string
     */
    protected ?string $codec = null;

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
     * @return string
     */
    public function getCodec(): ?string
    {
        return $this->codec;
    }

    /**
     * @param string $codec
     *
     * @return $this
     */
    public function setCodec(?string $codec): static
    {
        $this->codec = $codec;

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
        $this->checkVarAndSet('codec');

        $this->checkVarAndSet('file_size', true);
    }
}
