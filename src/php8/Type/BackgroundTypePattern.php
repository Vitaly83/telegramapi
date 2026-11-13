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

use stdClass;
use Telegram\Exception;

/**
 * The background is a .PNG or .TGV (gzipped subset of SVG with MIME type “application/x-tgwallpattern”) pattern to be
 * combined with the background fill chosen by the user.
 *
 * @see     https://core.telegram.org/bots/api#backgroundtypepattern
 *
 * @package Telegram\Type
 */
class BackgroundTypePattern extends BackgroundType
{
    /**
     * Type of the background, always “pattern”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_PATTERN;

    /**
     * Document with the pattern
     *
     * @var Document
     */
    protected ?Document $document = null;

    /**
     * The background fill that is combined with the pattern
     *
     * @var BackgroundFill
     */
    protected BackgroundFill|stdClass|null $fill = null;

    /**
     * Intensity of the pattern when it is shown above the filled background; 0-100
     *
     * @var integer
     */
    protected ?int $intensity = null;

    /**
     * Optional. True, if the background fill must be applied only to the pattern itself. All other pixels are black in
     * this case. For dark themes only.
     *
     * @var boolean
     */
    protected ?bool $is_inverted = null;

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
     * @return BackgroundFill
     */
    public function getFill(): BackgroundFill|stdClass|null
    {
        return $this->fill;
    }

    /**
     * @param BackgroundFill $fill
     *
     * @return $this
     */
    public function setFill(BackgroundFill|stdClass|null $fill): static
    {
        $this->fill = $fill;

        return $this;
    }

    /**
     * @return integer
     */
    public function getIntensity(): ?int
    {
        return $this->intensity;
    }

    /**
     * @param integer $intensity
     *
     * @return $this
     */
    public function setIntensity(?int $intensity): static
    {
        $this->intensity = $intensity;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsInverted(): ?bool
    {
        return $this->is_inverted;
    }

    /**
     * @param boolean $is_inverted
     *
     * @return $this
     */
    public function setIsInverted(?bool $is_inverted): static
    {
        $this->is_inverted = $is_inverted;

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
     * Alias of isIsInverted()
     *
     * @return boolean
     */
    public function isInverted(): ?bool
    {
        return $this->is_inverted;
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
        $this->checkVarAndSet('fill', false, BackgroundFill::class);
        $this->checkVarAndSet('intensity');

        $this->checkVarAndSet('is_inverted', true);
        $this->checkVarAndSet('is_moving', true);
    }
}
