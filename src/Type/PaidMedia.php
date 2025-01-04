<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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
 * This object describes paid media. Currently, it can be one of
 *  - PaidMediaPreview
 *  - PaidMediaPhoto
 *  - PaidMediaVideo
 *
 * @see     https://core.telegram.org/bots/api#paidmedia
 *
 * @package Telegram\Type
 */
abstract class PaidMedia extends Generic
{
    const TYPE_PREVIEW = 'preview';
    const TYPE_PHOTO   = 'photo';
    const TYPE_VIDEO   = 'video';

    /**
     * Type of the paid media
     *
     * @var string
     */
    protected $type;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static final function getClass(stdClass $data = null)
    {
        switch ($data->type) {
            default:
                return null;
            case self::TYPE_PREVIEW:
                return PaidMediaPreview::class;
            case self::TYPE_PHOTO:
                return PaidMediaPhoto::class;
            case self::TYPE_VIDEO:
                return PaidMediaVideo::class;
        }
    }
}
