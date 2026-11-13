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
 * Describes a photo to post as a story.
 *
 * @see     https://core.telegram.org/bots/api#inputstorycontentphoto
 *
 * @package Telegram\Type
 */
class InputStoryContentPhoto extends InputStoryContent
{
    /**
     * Type of the content, must be photo
     *
     * @var string
     */
    protected ?string $type = self::TYPE_PHOTO;

    /**
     * The photo to post as a story. The photo must be of the size 1080x1920 and must not exceed 10 MB. The photo can't
     * be reused and can only be uploaded as a new file, so you can pass “attach://<file_attach_name>” if the photo was
     * uploaded using multipart/form-data under <file_attach_name>. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $photo = null;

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
        $this->checkVarAndSet('photo');
    }
}
