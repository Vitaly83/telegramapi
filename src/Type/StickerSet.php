<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
 * This object represents a sticker set.
 *
 * @see     https://core.telegram.org/bots/api#stickerset
 *
 * @package Telegram\Type
 */
class StickerSet extends Generic
{
    /**
     *
     */
    const STICKER_TYPE_REGULAR = 'regular';

    /**
     *
     */
    const STICKER_TYPE_MASK = 'mask';

    /**
     *
     */
    const STICKER_TYPE_CUSTOM_EMOJI = 'custom_emoji';

    /**
     * Sticker set name
     *
     * @var string
     */
    protected $name;

    /**
     * Sticker set title
     *
     * @var string
     */
    protected $title;

    /**
     * Type of stickers in the set, currently one of “regular”, “mask”, “custom_emoji”
     *
     * @var string
     */
    protected $sticker_type;

    /**
     * True, if the sticker set contains animated stickers
     *
     * @see https://telegram.org/blog/animated-stickers
     *
     * @var boolean
     */
    protected $is_animated;

    /**
     * True, if the sticker set contains video stickers
     *
     * @see https://telegram.org/blog/video-stickers-better-reactions
     *
     * @var boolean
     */
    protected $is_video;

    /**
     * List of all set stickers
     *
     * @var Sticker[]
     */
    protected $stickers;

    /**
     * Optional. Sticker set thumbnail in the .WEBP, .TGS, or .WEBM format
     *
     * @var PhotoSize
     */
    protected $thumb;

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return $this
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getStickerType()
    {
        return $this->sticker_type;
    }

    /**
     * @param string $sticker_type
     *
     * @return $this
     */
    public function setStickerType($sticker_type)
    {
        $this->sticker_type = $sticker_type;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAnimated()
    {
        return $this->is_animated;
    }

    /**
     * @param boolean $is_animated
     *
     * @return $this
     */
    public function setIsAnimated($is_animated)
    {
        $this->is_animated = $is_animated;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsVideo()
    {
        return $this->is_video;
    }

    /**
     * @param boolean $is_video
     *
     * @return $this
     */
    public function setIsVideo($is_video)
    {
        $this->is_video = $is_video;

        return $this;
    }

    /**
     * @return Sticker[]
     */
    public function getStickers()
    {
        return $this->stickers;
    }

    /**
     * @param Sticker[] $stickers
     *
     * @return $this
     */
    public function setStickers($stickers)
    {
        $this->stickers = $stickers;

        return $this;
    }

    /**
     * @return PhotoSize
     */
    public function getThumb()
    {
        return $this->thumb;
    }

    /**
     * @param PhotoSize $thumb
     *
     * @return $this
     */
    public function setThumb($thumb)
    {
        $this->thumb = $thumb;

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
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('sticker_type');
        $this->checkVarAndSet('is_animated');
        $this->checkVarAndSet('is_video');
        $this->checkVarArrayAndSet('stickers', false, Sticker::class);

        $this->checkVarAndSet('thumb', true, PhotoSize::class);
    }
}
