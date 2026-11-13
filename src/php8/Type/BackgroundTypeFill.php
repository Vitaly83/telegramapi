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
 * The background is automatically filled based on the selected colors.
 *
 * @see     https://core.telegram.org/bots/api#backgroundtypefill
 *
 * @package Telegram\Type
 */
class BackgroundTypeFill extends BackgroundType
{
    /**
     * Type of the background, always “fill”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_FILL;

    /**
     * The background fill
     *
     * @var BackgroundFill
     */
    protected BackgroundFill|stdClass|null $fill = null;

    /**
     * Dimming of the background in dark themes, as a percentage; 0-100
     *
     * @var integer
     */
    protected ?int $dark_theme_dimming = null;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('fill', false, BackgroundFill::class);
        $this->checkVarAndSet('dark_theme_dimming');
    }
}
