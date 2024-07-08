<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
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
 * The background is a gradient fill.
 *
 * @see     https://core.telegram.org/bots/api#backgroundfillgradient
 *
 * @package Telegram\Type
 */
class BackgroundFillGradient extends BackgroundFill
{
    /**
     * Type of the background fill, always “gradient”
     *
     * @var string
     */
    protected $type = self::TYPE_GRADIENT;

    /**
     * Top color of the gradient in the RGB24 format
     *
     * @var integer
     */
    protected $top_color;

    /**
     * Bottom color of the gradient in the RGB24 format
     *
     * @var integer
     */
    protected $bottom_color;

    /**
     * Clockwise rotation angle of the background fill in degrees; 0-359
     *
     * @var integer
     */
    protected $rotation_angle;

    /**
     * @return integer
     */
    public function getTopColor()
    {
        return $this->top_color;
    }

    /**
     * @param integer $top_color
     *
     * @return $this
     */
    public function setTopColor($top_color)
    {
        $this->top_color = $top_color;

        return $this;
    }

    /**
     * @return integer
     */
    public function getBottomColor()
    {
        return $this->bottom_color;
    }

    /**
     * @param integer $bottom_color
     *
     * @return $this
     */
    public function setBottomColor($bottom_color)
    {
        $this->bottom_color = $bottom_color;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRotationAngle()
    {
        return $this->rotation_angle;
    }

    /**
     * @param integer $rotation_angle
     *
     * @return $this
     */
    public function setRotationAngle($rotation_angle)
    {
        $this->rotation_angle = $rotation_angle;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('top_color');
        $this->checkVarAndSet('bottom_color');
        $this->checkVarAndSet('rotation_angle');
    }
}
