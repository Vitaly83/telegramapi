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
 * This object contains information about the color scheme for a user's name, message replies and link previews based on
 * a unique gift.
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
    protected ?string $model_custom_emoji_id = null;

    /**
     * Custom emoji identifier of the unique gift's symbol
     *
     * @var string
     */
    protected ?string $symbol_custom_emoji_id = null;

    /**
     * Main color used in light themes; RGB format
     *
     * @var integer
     */
    protected ?int $light_theme_main_color = null;

    /**
     * List of 1-3 additional colors used in light themes; RGB format
     *
     * @var integer[]
     */
    protected ?array $light_theme_other_colors = null;

    /**
     * Main color used in dark themes; RGB format
     *
     * @var integer
     */
    protected ?int $dark_theme_main_color = null;

    /**
     * List of 1-3 additional colors used in dark themes; RGB format
     *
     * @var integer[]
     */
    protected ?array $dark_theme_other_colors = null;

    /**
     * @return string
     */
    public function getModelCustomEmojiId(): ?string
    {
        return $this->model_custom_emoji_id;
    }

    /**
     * @param string $model_custom_emoji_id
     *
     * @return $this
     */
    public function setModelCustomEmojiId(?string $model_custom_emoji_id): static
    {
        $this->model_custom_emoji_id = $model_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getSymbolCustomEmojiId(): ?string
    {
        return $this->symbol_custom_emoji_id;
    }

    /**
     * @param string $symbol_custom_emoji_id
     *
     * @return $this
     */
    public function setSymbolCustomEmojiId(?string $symbol_custom_emoji_id): static
    {
        $this->symbol_custom_emoji_id = $symbol_custom_emoji_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLightThemeMainColor(): ?int
    {
        return $this->light_theme_main_color;
    }

    /**
     * @param integer $light_theme_main_color
     *
     * @return $this
     */
    public function setLightThemeMainColor(?int $light_theme_main_color): static
    {
        $this->light_theme_main_color = $light_theme_main_color;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getLightThemeOtherColors(): ?array
    {
        return $this->light_theme_other_colors;
    }

    /**
     * @param integer[] $light_theme_other_colors
     *
     * @return $this
     */
    public function setLightThemeOtherColors(?array $light_theme_other_colors): static
    {
        $this->light_theme_other_colors = $light_theme_other_colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDarkThemeMainColor(): ?int
    {
        return $this->dark_theme_main_color;
    }

    /**
     * @param integer $dark_theme_main_color
     *
     * @return $this
     */
    public function setDarkThemeMainColor(?int $dark_theme_main_color): static
    {
        $this->dark_theme_main_color = $dark_theme_main_color;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getDarkThemeOtherColors(): ?array
    {
        return $this->dark_theme_other_colors;
    }

    /**
     * @param integer[] $dark_theme_other_colors
     *
     * @return $this
     */
    public function setDarkThemeOtherColors(?array $dark_theme_other_colors): static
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
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('model_custom_emoji_id');
        $this->checkVarAndSet('symbol_custom_emoji_id');
        $this->checkVarAndSet('light_theme_main_color');
        $this->checkVarAndSet('light_theme_other_colors');
        $this->checkVarAndSet('dark_theme_main_color');
        $this->checkVarAndSet('dark_theme_other_colors');
    }
}
