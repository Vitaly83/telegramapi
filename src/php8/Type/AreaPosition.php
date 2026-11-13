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
 * Describes the position of a rectangle area on a story media or a TON wallet card.
 *
 * @see     https://core.telegram.org/bots/api#areaposition
 *
 * @package Telegram\Type
 */
class AreaPosition extends Generic
{
    /**
     * The abscissa of the area's center, as a percentage of the media or the card width
     *
     * @var float
     */
    protected ?float $x_percentage = null;

    /**
     * The ordinate of the area's center, as a percentage of the media or the card height
     *
     * @var float
     */
    protected ?float $y_percentage = null;

    /**
     * The width of the area's rectangle, as a percentage of the media or the card width
     *
     * @var float
     */
    protected ?float $width_percentage = null;

    /**
     * The height of the area's rectangle, as a percentage of the media or the card height
     *
     * @var float
     */
    protected ?float $height_percentage = null;

    /**
     * The clockwise rotation angle of the rectangle, in degrees; 0-360
     *
     * @var float
     */
    protected ?float $rotation_angle = null;

    /**
     * The radius of the rectangle corner rounding, as a percentage of the media or the card width
     *
     * @var float
     */
    protected ?float $corner_radius_percentage = null;

    /**
     * @return float
     */
    public function getXPercentage(): ?float
    {
        return $this->x_percentage;
    }

    /**
     * @param float $x_percentage
     *
     * @return $this
     */
    public function setXPercentage(?float $x_percentage): static
    {
        $this->x_percentage = $x_percentage;

        return $this;
    }

    /**
     * @return float
     */
    public function getYPercentage(): ?float
    {
        return $this->y_percentage;
    }

    /**
     * @param float $y_percentage
     *
     * @return $this
     */
    public function setYPercentage(?float $y_percentage): static
    {
        $this->y_percentage = $y_percentage;

        return $this;
    }

    /**
     * @return float
     */
    public function getWidthPercentage(): ?float
    {
        return $this->width_percentage;
    }

    /**
     * @param float $width_percentage
     *
     * @return $this
     */
    public function setWidthPercentage(?float $width_percentage): static
    {
        $this->width_percentage = $width_percentage;

        return $this;
    }

    /**
     * @return float
     */
    public function getHeightPercentage(): ?float
    {
        return $this->height_percentage;
    }

    /**
     * @param float $height_percentage
     *
     * @return $this
     */
    public function setHeightPercentage(?float $height_percentage): static
    {
        $this->height_percentage = $height_percentage;

        return $this;
    }

    /**
     * @return float
     */
    public function getRotationAngle(): ?float
    {
        return $this->rotation_angle;
    }

    /**
     * @param float $rotation_angle
     *
     * @return $this
     */
    public function setRotationAngle(?float $rotation_angle): static
    {
        $this->rotation_angle = $rotation_angle;

        return $this;
    }

    /**
     * @return float
     */
    public function getCornerRadiusPercentage(): ?float
    {
        return $this->corner_radius_percentage;
    }

    /**
     * @param float $corner_radius_percentage
     *
     * @return $this
     */
    public function setCornerRadiusPercentage(?float $corner_radius_percentage): static
    {
        $this->corner_radius_percentage = $corner_radius_percentage;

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
        $this->checkVarAndSet('x_percentage');
        $this->checkVarAndSet('y_percentage');
        $this->checkVarAndSet('width_percentage');
        $this->checkVarAndSet('height_percentage');
        $this->checkVarAndSet('rotation_angle');
        $this->checkVarAndSet('corner_radius_percentage');
    }
}
