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
 * This object represents the content of a poll option to be sent. It should be one of
 *  - InputMediaAnimation
 *  - InputMediaLink
 *  - InputMediaLivePhoto
 *  - InputMediaLocation
 *  - InputMediaPhoto
 *  - InputMediaSticker
 *  - InputMediaVenue
 *  - InputMediaVideo
 *
 * @see     https://core.telegram.org/bots/api#inputpolloptionmedia
 *
 * @package Telegram\Type
 */
abstract class InputPollOptionMedia extends Generic
{
    const string TYPE_ANIMATION  = 'animation';
    const string TYPE_LINK       = 'link';
    const string TYPE_LIVE_PHOTO = 'live_photo';
    const string TYPE_LOCATION   = 'location';
    const string TYPE_PHOTO      = 'photo';
    const string TYPE_STICKER    = 'sticker';
    const string TYPE_VENUE      = 'venue';
    const string TYPE_VIDEO      = 'video';

    /**
     * Type of the media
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
            case self::TYPE_ANIMATION:
                return InputMediaAnimation::class;
            case self::TYPE_LINK:
                return InputMediaLink::class;
            case self::TYPE_LIVE_PHOTO:
                return InputMediaLivePhoto::class;
            case self::TYPE_LOCATION:
                return InputMediaLocation::class;
            case self::TYPE_PHOTO:
                return InputMediaPhoto::class;
            case self::TYPE_STICKER:
                return InputMediaSticker::class;
            case self::TYPE_VENUE:
                return InputMediaVenue::class;
            case self::TYPE_VIDEO:
                return InputMediaVideo::class;
            default:
                return null;
        }
    }
}
