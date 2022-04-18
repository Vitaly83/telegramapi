<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2022 Vitaly Khatlamadzhiyan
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
     * @var boolean
     */
    protected $is_video;

    /**
     * True, if the sticker set contains masks
     *
     * @var boolean
     */
    protected $contains_masks;

    /**
     * List of all set stickers
     *
     * @var Sticker[]
     */
    protected $stickers;

    /**
     * Optional. Sticker set thumbnail in the .WEBP or .TGS format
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
     * @return bool
     */
    public function isIsVideo()
    {
        return $this->is_video;
    }

    /**
     * @param bool $is_video
     *
     * @return $this
     */
    public function setIsVideo($is_video)
    {
        $this->is_video = $is_video;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isContainsMasks()
    {
        return $this->contains_masks;
    }

    /**
     * @param boolean $contains_masks
     *
     * @return $this
     */
    public function setContainsMasks($contains_masks)
    {
        $this->contains_masks = $contains_masks;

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
        $this->checkVarAndSet('is_animated');
        $this->checkVarAndSet('is_video');
        $this->checkVarAndSet('contains_masks');
        $this->checkVarArrayAndSet('stickers', false, Sticker::class);

        $this->checkVarAndSet('thumb', true, PhotoSize::class);
    }
}
