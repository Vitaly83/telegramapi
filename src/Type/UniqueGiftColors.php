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
 * This object contains information about the color scheme for a user's name, message replies and link previews based
 * on a unique gift.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftcolors
 *
 * @package Telegram\Type
 */
class UniqueGiftColors extends Generic
{
    /**
     * Custom emoji identifier of the unique gift's model
     *
     * @var string
     */
    protected $model_custom_emoji_id;

    /**
     * Custom emoji identifier of the unique gift's symbol
     *
     * @var string
     */
    protected $symbol_custom_emoji_id;

    /**
     * Main color used in light themes; RGB format
     *
     * @var integer
     */
    protected $light_theme_main_color;

    /**
     * List of 1-3 additional colors used in light themes; RGB format
     *
     * @var integer[]
     */
    protected $light_theme_other_colors;

    /**
     * Main color used in dark themes; RGB format
     *
     * @var integer
     */
    protected $dark_theme_main_color;

    /**
     * List of 1-3 additional colors used in dark themes; RGB format
     *
     * @var integer[]
     */
    protected $dark_theme_other_colors;

    /**
     * @return string
     */
    public function getModelCustomEmojiId()
    {
        return $this->model_custom_emoji_id;
    }

    /**
     * @param string $model_custom_emoji_id
     *
     * @return $this
     */
    public function setModelCustomEmojiId($model_custom_emoji_id)
    {
        $this->model_custom_emoji_id = $model_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getSymbolCustomEmojiId()
    {
        return $this->symbol_custom_emoji_id;
    }

    /**
     * @param string $symbol_custom_emoji_id
     *
     * @return $this
     */
    public function setSymbolCustomEmojiId($symbol_custom_emoji_id)
    {
        $this->symbol_custom_emoji_id = $symbol_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLightThemeMainColor()
    {
        return $this->light_theme_main_color;
    }

    /**
     * @param integer $light_theme_main_color
     *
     * @return $this
     */
    public function setLightThemeMainColor($light_theme_main_color)
    {
        $this->light_theme_main_color = $light_theme_main_color;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getLightThemeOtherColors()
    {
        return $this->light_theme_other_colors;
    }

    /**
     * @param integer[] $light_theme_other_colors
     *
     * @return $this
     */
    public function setLightThemeOtherColors($light_theme_other_colors)
    {
        $this->light_theme_other_colors = $light_theme_other_colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDarkThemeMainColor()
    {
        return $this->dark_theme_main_color;
    }

    /**
     * @param integer $dark_theme_main_color
     *
     * @return $this
     */
    public function setDarkThemeMainColor($dark_theme_main_color)
    {
        $this->dark_theme_main_color = $dark_theme_main_color;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getDarkThemeOtherColors()
    {
        return $this->dark_theme_other_colors;
    }

    /**
     * @param integer[] $dark_theme_other_colors
     *
     * @return $this
     */
    public function setDarkThemeOtherColors($dark_theme_other_colors)
    {
        $this->dark_theme_other_colors = $dark_theme_other_colors;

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
        $this->checkVarAndSet('model_custom_emoji_id');
        $this->checkVarAndSet('symbol_custom_emoji_id');
        $this->checkVarAndSet('light_theme_main_color');
        $this->checkVarArrayAndSet('light_theme_other_colors');
        $this->checkVarAndSet('dark_theme_main_color');
        $this->checkVarArrayAndSet('dark_theme_other_colors');
    }
}
