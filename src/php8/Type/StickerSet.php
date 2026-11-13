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
 * This object represents a sticker set.
 *
 * @see     https://core.telegram.org/bots/api#stickerset
 *
 * @package Telegram\Type
 */
class StickerSet extends Generic
{
    const string STICKER_TYPE_REGULAR      = 'regular';
    const string STICKER_TYPE_MASK         = 'mask';
    const string STICKER_TYPE_CUSTOM_EMOJI = 'custom_emoji';

    /**
     * Sticker set name
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * Sticker set title
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Type of stickers in the set, currently one of “regular”, “mask”, “custom_emoji”
     *
     * @var string
     */
    protected ?string $sticker_type = null;

    /**
     * List of all set stickers
     *
     * @var Sticker[]
     */
    protected ?array $stickers = null;

    /**
     * Optional. Sticker set thumbnail in the .WEBP, .TGS, or .WEBM format
     *
     * @var PhotoSize
     */
    protected ?PhotoSize $thumbnail = null;

    /**
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return $this
     */
    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getStickerType(): ?string
    {
        return $this->sticker_type;
    }

    /**
     * @param string $sticker_type
     *
     * @return $this
     */
    public function setStickerType(?string $sticker_type): static
    {
        $this->sticker_type = $sticker_type;

        return $this;
    }

    /**
     * @return Sticker[]
     */
    public function getStickers(): ?array
    {
        return $this->stickers;
    }

    /**
     * @param Sticker[] $stickers
     *
     * @return $this
     */
    public function setStickers(?array $stickers): static
    {
        $this->stickers = $stickers;

        return $this;
    }

    /**
     * @return PhotoSize
     */
    public function getThumbnail(): ?PhotoSize
    {
        return $this->thumbnail;
    }

    /**
     * @param PhotoSize $thumbnail
     *
     * @return $this
     */
    public function setThumbnail(?PhotoSize $thumbnail): static
    {
        $this->thumbnail = $thumbnail;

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
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('sticker_type');
        $this->checkVarArrayAndSet('stickers', false, Sticker::class);

        $this->checkVarAndSet('thumbnail', true, PhotoSize::class);
    }
}
