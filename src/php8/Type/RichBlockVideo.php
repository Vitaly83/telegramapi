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
 * A block with a video, corresponding to the HTML tag <video>.
 *
 * @see     https://core.telegram.org/bots/api#richblockvideo
 *
 * @package Telegram\Type
 */
class RichBlockVideo extends RichBlock
{
    /**
     * Type of the block, always “video”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_VIDEO;

    /**
     * The video
     *
     * @var Video
     */
    protected ?Video $video = null;

    /**
     * Optional. True, if the media preview is covered by a spoiler animation
     *
     * @var boolean
     */
    protected ?bool $has_spoiler = null;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption
     */
    protected ?RichBlockCaption $caption = null;

    /**
     * @return Video
     */
    public function getVideo(): ?Video
    {
        return $this->video;
    }

    /**
     * @param Video $video
     *
     * @return $this
     */
    public function setVideo(?Video $video): static
    {
        $this->video = $video;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasSpoiler(): ?bool
    {
        return $this->has_spoiler;
    }

    /**
     * @param boolean $has_spoiler
     *
     * @return $this
     */
    public function setHasSpoiler(?bool $has_spoiler): static
    {
        $this->has_spoiler = $has_spoiler;

        return $this;
    }

    /**
     * @return RichBlockCaption
     */
    public function getCaption(): ?RichBlockCaption
    {
        return $this->caption;
    }

    /**
     * @param RichBlockCaption $caption
     *
     * @return $this
     */
    public function setCaption(?RichBlockCaption $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * Alias of isHasSpoiler()
     *
     * @return boolean
     */
    public function hasSpoiler(): ?bool
    {
        return $this->has_spoiler;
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
        $this->checkVarAndSet('video', false, Video::class);

        $this->checkVarAndSet('has_spoiler', true);
        $this->checkVarAndSet('caption', true, RichBlockCaption::class);
    }
}
