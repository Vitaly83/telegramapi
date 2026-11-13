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
 * Describes a story area containing weather information. Currently, a story can have up to 3 weather areas.
 *
 * @see     https://core.telegram.org/bots/api#storyareatypeweather
 *
 * @package Telegram\Type
 */
class StoryAreaTypeWeather extends StoryAreaType
{
    /**
     * Type of the area, always “weather”
     *
     * @var string
     */
    protected $type = self::TYPE_WEATHER;

    /**
     * Temperature, in degree Celsius
     *
     * @var float
     */
    protected $temperature;

    /**
     * Emoji representing the weather
     *
     * @var string
     */
    protected $emoji;

    /**
     * A color of the area background in the ARGB format
     *
     * @var integer
     */
    protected $background_color;

    /**
     * @return float
     */
    public function getTemperature()
    {
        return $this->temperature;
    }

    /**
     * @param float $temperature
     *
     * @return $this
     */
    public function setTemperature($temperature)
    {
        $this->temperature = $temperature;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmoji()
    {
        return $this->emoji;
    }

    /**
     * @param string $emoji
     *
     * @return $this
     */
    public function setEmoji($emoji)
    {
        $this->emoji = $emoji;

        return $this;
    }

    /**
     * @return integer
     */
    public function getBackgroundColor()
    {
        return $this->background_color;
    }

    /**
     * @param integer $background_color
     *
     * @return $this
     */
    public function setBackgroundColor($background_color)
    {
        $this->background_color = $background_color;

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
        $this->checkVarAndSet('temperature');
        $this->checkVarAndSet('emoji');
        $this->checkVarAndSet('background_color');
    }
}
