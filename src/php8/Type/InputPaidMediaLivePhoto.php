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
 * The paid media to send is a live photo.
 *
 * @see     https://core.telegram.org/bots/api#inputpaidmedialivephoto
 *
 * @package Telegram\Type
 */
class InputPaidMediaLivePhoto extends InputPaidMedia
{
    /**
     * Type of the media, must be live_photo
     *
     * @var string
     */
    protected ?string $type = self::TYPE_LIVE_PHOTO;

    /**
     * Video of the live photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended)
     * or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name>
     * name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $media = null;

    /**
     * The static photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass
     * “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More
     * information on Sending Files ». Sending live photos by a URL is currently unsupported.
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $photo = null;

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
    public function getPhoto(): CURLFile|string|null
    {
        return $this->photo;
    }

    /**
     * @param InputFile|string $photo
     *
     * @return $this
     */
    public function setPhoto(CURLFile|string|null $photo): static
    {
        $this->photo = $photo;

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
        $this->checkVarAndSet('photo');
    }
}
