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
 * The background is a wallpaper in the JPEG format.
 *
 * @see     https://core.telegram.org/bots/api#backgroundtypewallpaper
 *
 * @package Telegram\Type
 */
class BackgroundTypeWallpaper extends BackgroundType
{
    /**
     * Type of the background, always “wallpaper”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_WALLPAPER;

    /**
     * Document with the wallpaper
     *
     * @var Document
     */
    protected ?Document $document = null;

    /**
     * Dimming of the background in dark themes, as a percentage; 0-100
     *
     * @var integer
     */
    protected ?int $dark_theme_dimming = null;

    /**
     * Optional. True, if the wallpaper is downscaled to fit in a 450x450 square and then box-blurred with radius 12
     *
     * @var boolean
     */
    protected ?bool $is_blurred = null;

    /**
     * Optional. True, if the background moves slightly when the device is tilted
     *
     * @var boolean
     */
    protected ?bool $is_moving = null;

    /**
     * @return Document
     */
    public function getDocument(): ?Document
    {
        return $this->document;
    }

    /**
     * @param Document $document
     *
     * @return $this
     */
    public function setDocument(?Document $document): static
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDarkThemeDimming(): ?int
    {
        return $this->dark_theme_dimming;
    }

    /**
     * @param integer $dark_theme_dimming
     *
     * @return $this
     */
    public function setDarkThemeDimming(?int $dark_theme_dimming): static
    {
        $this->dark_theme_dimming = $dark_theme_dimming;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBlurred(): ?bool
    {
        return $this->is_blurred;
    }

    /**
     * @param boolean $is_blurred
     *
     * @return $this
     */
    public function setIsBlurred(?bool $is_blurred): static
    {
        $this->is_blurred = $is_blurred;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsMoving(): ?bool
    {
        return $this->is_moving;
    }

    /**
     * @param boolean $is_moving
     *
     * @return $this
     */
    public function setIsMoving(?bool $is_moving): static
    {
        $this->is_moving = $is_moving;

        return $this;
    }

    /**
     * Alias of isIsBlurred()
     *
     * @return boolean
     */
    public function isBlurred(): ?bool
    {
        return $this->is_blurred;
    }

    /**
     * Alias of isIsMoving()
     *
     * @return boolean
     */
    public function isMoving(): ?bool
    {
        return $this->is_moving;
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
        $this->checkVarAndSet('document', false, Document::class);
        $this->checkVarAndSet('dark_theme_dimming');

        $this->checkVarAndSet('is_blurred', true);
        $this->checkVarAndSet('is_moving', true);
    }
}
