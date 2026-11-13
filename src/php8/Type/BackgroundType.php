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

/**
 * This object describes the type of a background. Currently, it can be one of
 *  - BackgroundTypeFill
 *  - BackgroundTypeWallpaper
 *  - BackgroundTypePattern
 *  - BackgroundTypeChatTheme
 *
 * @see     https://core.telegram.org/bots/api#backgroundtype
 *
 * @package Telegram\Type
 */
abstract class BackgroundType extends Generic
{
    const string TYPE_FILL       = 'fill';
    const string TYPE_WALLPAPER  = 'wallpaper';
    const string TYPE_PATTERN    = 'pattern';
    const string TYPE_CHAT_THEME = 'chat_theme';

    /**
     * Type of the background
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass || !isset($data->type)) {
            return null;
        }

        switch ($data->type) {
            case self::TYPE_FILL:
                return BackgroundTypeFill::class;
            case self::TYPE_WALLPAPER:
                return BackgroundTypeWallpaper::class;
            case self::TYPE_PATTERN:
                return BackgroundTypePattern::class;
            case self::TYPE_CHAT_THEME:
                return BackgroundTypeChatTheme::class;
            default:
                return null;
        }
    }
}
