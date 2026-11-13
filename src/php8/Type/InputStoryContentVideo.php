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
 * Describes a video to post as a story.
 *
 * @see     https://core.telegram.org/bots/api#inputstorycontentvideo
 *
 * @package Telegram\Type
 */
class InputStoryContentVideo extends InputStoryContent
{
    /**
     * Type of the content, must be video
     *
     * @var string
     */
    protected ?string $type = self::TYPE_VIDEO;

    /**
     * The video to post as a story. The video must be of the size 720x1280, streamable, encoded with H.265 codec, with
     * key frames added each second in the MPEG4 format, and must not exceed 30 MB. The video can't be reused and can
     * only be uploaded as a new file, so you can pass “attach://<file_attach_name>” if the video was uploaded using
     * multipart/form-data under <file_attach_name>. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected CURLFile|string|null $video = null;

    /**
     * Optional. Precise duration of the video in seconds; 0-60
     *
     * @var float
     */
    protected ?float $duration = null;

    /**
     * Optional. Timestamp in seconds of the frame that will be used as the static cover for the story. Defaults to 0.0.
     *
     * @var float
     */
    protected ?float $cover_frame_timestamp = null;

    /**
     * Optional. Pass True if the video has no sound
     *
     * @var boolean
     */
    protected ?bool $is_animation = null;

    /**
     * @return InputFile|string
     */
    public function getVideo(): CURLFile|string|null
    {
        return $this->video;
    }

    /**
     * @param InputFile|string $video
     *
     * @return $this
     */
    public function setVideo(CURLFile|string|null $video): static
    {
        $this->video = $video;

        return $this;
    }

    /**
     * @return float
     */
    public function getDuration(): ?float
    {
        return $this->duration;
    }

    /**
     * @param float $duration
     *
     * @return $this
     */
    public function setDuration(?float $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    /**
     * @return float
     */
    public function getCoverFrameTimestamp(): ?float
    {
        return $this->cover_frame_timestamp;
    }

    /**
     * @param float $cover_frame_timestamp
     *
     * @return $this
     */
    public function setCoverFrameTimestamp(?float $cover_frame_timestamp): static
    {
        $this->cover_frame_timestamp = $cover_frame_timestamp;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAnimation(): ?bool
    {
        return $this->is_animation;
    }

    /**
     * @param boolean $is_animation
     *
     * @return $this
     */
    public function setIsAnimation(?bool $is_animation): static
    {
        $this->is_animation = $is_animation;

        return $this;
    }

    /**
     * Alias of isIsAnimation()
     *
     * @return boolean
     */
    public function isAnimation(): ?bool
    {
        return $this->is_animation;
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
        $this->checkVarAndSet('video');

        $this->checkVarAndSet('duration', true);
        $this->checkVarAndSet('cover_frame_timestamp', true);
        $this->checkVarAndSet('is_animation', true);
    }
}
