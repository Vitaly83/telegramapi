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
 * This object describes paid media. Currently, it can be one of
 *  - PaidMediaLivePhoto
 *  - PaidMediaPhoto
 *  - PaidMediaPreview
 *  - PaidMediaVideo
 *
 * @see     https://core.telegram.org/bots/api#paidmedia
 *
 * @package Telegram\Type
 */
abstract class PaidMedia extends Generic
{
    const string TYPE_LIVE_PHOTO = 'live_photo';
    const string TYPE_PHOTO      = 'photo';
    const string TYPE_PREVIEW    = 'preview';
    const string TYPE_VIDEO      = 'video';

    /**
     * Type of the paid media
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
            case self::TYPE_LIVE_PHOTO:
                return PaidMediaLivePhoto::class;
            case self::TYPE_PHOTO:
                return PaidMediaPhoto::class;
            case self::TYPE_PREVIEW:
                return PaidMediaPreview::class;
            case self::TYPE_VIDEO:
                return PaidMediaVideo::class;
            default:
                return null;
        }
    }
}
