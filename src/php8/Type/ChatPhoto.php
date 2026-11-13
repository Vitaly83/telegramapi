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
 * This object represents a chat photo.
 *
 * @see     https://core.telegram.org/bots/api#chatphoto
 *
 * @package Telegram\Type
 */
class ChatPhoto extends Generic
{
    /**
     * File identifier of small (160x160) chat photo. This file_id can be used only for photo download and only for as
     * long as the photo is not changed.
     *
     * @var string
     */
    protected ?string $small_file_id = null;

    /**
     * Unique file identifier of small (160x160) chat photo, which is supposed to be the same over time and for
     * different bots. Can't be used to download or reuse the file.
     *
     * @var string
     */
    protected ?string $small_file_unique_id = null;

    /**
     * File identifier of big (640x640) chat photo. This file_id can be used only for photo download and only for as
     * long as the photo is not changed.
     *
     * @var string
     */
    protected ?string $big_file_id = null;

    /**
     * Unique file identifier of big (640x640) chat photo, which is supposed to be the same over time and for different
     * bots. Can't be used to download or reuse the file.
     *
     * @var string
     */
    protected ?string $big_file_unique_id = null;

    /**
     * @return string
     */
    public function getSmallFileId(): ?string
    {
        return $this->small_file_id;
    }

    /**
     * @param string $small_file_id
     *
     * @return $this
     */
    public function setSmallFileId(?string $small_file_id): static
    {
        $this->small_file_id = $small_file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getSmallFileUniqueId(): ?string
    {
        return $this->small_file_unique_id;
    }

    /**
     * @param string $small_file_unique_id
     *
     * @return $this
     */
    public function setSmallFileUniqueId(?string $small_file_unique_id): static
    {
        $this->small_file_unique_id = $small_file_unique_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBigFileId(): ?string
    {
        return $this->big_file_id;
    }

    /**
     * @param string $big_file_id
     *
     * @return $this
     */
    public function setBigFileId(?string $big_file_id): static
    {
        $this->big_file_id = $big_file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBigFileUniqueId(): ?string
    {
        return $this->big_file_unique_id;
    }

    /**
     * @param string $big_file_unique_id
     *
     * @return $this
     */
    public function setBigFileUniqueId(?string $big_file_unique_id): static
    {
        $this->big_file_unique_id = $big_file_unique_id;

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
        $this->checkVarAndSet('small_file_id');
        $this->checkVarAndSet('small_file_unique_id');
        $this->checkVarAndSet('big_file_id');
        $this->checkVarAndSet('big_file_unique_id');
    }
}
