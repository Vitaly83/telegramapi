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
 * An animated profile photo in the MPEG4 format.
 *
 * @see     https://core.telegram.org/bots/api#inputprofilephotoanimated
 *
 * @package Telegram\Type
 */
class InputProfilePhotoAnimated extends InputProfilePhoto
{
    /**
     * Type of the profile photo, must be animated
     *
     * @var string
     */
    protected ?string $type = self::TYPE_ANIMATED;

    /**
     * The animated profile photo. Profile photos can't be reused and can only be uploaded as a new file, so you can
     * pass “attach://<file_attach_name>” if the photo was uploaded using multipart/form-data under <file_attach_name>.
     * More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $animation = null;

    /**
     * Optional. Timestamp in seconds of the frame that will be used as the static profile photo. Defaults to 0.0.
     *
     * @var float
     */
    protected ?float $main_frame_timestamp = null;

    /**
     * @return InputFile|string
     */
    public function getAnimation(): CURLFile|string|null
    {
        return $this->animation;
    }

    /**
     * @param InputFile|string $animation
     *
     * @return $this
     */
    public function setAnimation(CURLFile|string|null $animation): static
    {
        $this->animation = $animation;

        return $this;
    }

    /**
     * @return float
     */
    public function getMainFrameTimestamp(): ?float
    {
        return $this->main_frame_timestamp;
    }

    /**
     * @param float $main_frame_timestamp
     *
     * @return $this
     */
    public function setMainFrameTimestamp(?float $main_frame_timestamp): static
    {
        $this->main_frame_timestamp = $main_frame_timestamp;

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
        $this->checkVarAndSet('animation');

        $this->checkVarAndSet('main_frame_timestamp', true);
    }
}
