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
 * This object describes the position on faces where a mask should be placed by default.
 *
 * @see     https://core.telegram.org/bots/api#maskposition
 *
 * @package Telegram\Type
 */
class MaskPosition extends Generic
{
    const string POINT_FOREHEAD = 'forehead';
    const string POINT_EYES     = 'eyes';
    const string POINT_MOUTH    = 'mouth';
    const string POINT_CHIN     = 'chin';

    /**
     * The part of the face relative to which the mask should be placed. One of “forehead”, “eyes”, “mouth”, or “chin”.
     *
     * @var string
     */
    protected ?string $point = null;

    /**
     * Shift by X-axis measured in widths of the mask scaled to the face size, from left to right. For example, choosing
     * -1.0 will place mask just to the left of the default mask position.
     *
     * @var float
     */
    protected ?float $x_shift = null;

    /**
     * Shift by Y-axis measured in heights of the mask scaled to the face size, from top to bottom. For example, 1.0
     * will place the mask just below the default mask position.
     *
     * @var float
     */
    protected ?float $y_shift = null;

    /**
     * Mask scaling coefficient. For example, 2.0 means double size.
     *
     * @var float
     */
    protected ?float $scale = null;

    /**
     * @return string
     */
    public function getPoint(): ?string
    {
        return $this->point;
    }

    /**
     * @param string $point
     *
     * @return $this
     */
    public function setPoint(?string $point): static
    {
        $this->point = $point;

        return $this;
    }

    /**
     * @return float
     */
    public function getXShift(): ?float
    {
        return $this->x_shift;
    }

    /**
     * @param float $x_shift
     *
     * @return $this
     */
    public function setXShift(?float $x_shift): static
    {
        $this->x_shift = $x_shift;

        return $this;
    }

    /**
     * @return float
     */
    public function getYShift(): ?float
    {
        return $this->y_shift;
    }

    /**
     * @param float $y_shift
     *
     * @return $this
     */
    public function setYShift(?float $y_shift): static
    {
        $this->y_shift = $y_shift;

        return $this;
    }

    /**
     * @return float
     */
    public function getScale(): ?float
    {
        return $this->scale;
    }

    /**
     * @param float $scale
     *
     * @return $this
     */
    public function setScale(?float $scale): static
    {
        $this->scale = $scale;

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
        $this->checkVarAndSet('point');
        $this->checkVarAndSet('x_shift');
        $this->checkVarAndSet('y_shift');
        $this->checkVarAndSet('scale');
    }
}
