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
 * This object describes the source of a chat boost. It can be one of
 *  - ChatBoostSourcePremium
 *  - ChatBoostSourceGiftCode
 *  - ChatBoostSourceGiveaway
 *
 * @see     https://core.telegram.org/bots/api#chatboostsource
 *
 * @package Telegram\Type
 */
abstract class ChatBoostSource extends Generic
{
    const string SOURCE_PREMIUM   = 'premium';
    const string SOURCE_GIFT_CODE = 'gift_code';
    const string SOURCE_GIVEAWAY  = 'giveaway';

    /**
     * Source of the boost
     *
     * @var string
     */
    protected ?string $source = null;

    /**
     * @return string
     */
    public function getSource(): ?string
    {
        return $this->source;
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
        if (!$data instanceof stdClass || !isset($data->source)) {
            return null;
        }

        switch ($data->source) {
            case self::SOURCE_PREMIUM:
                return ChatBoostSourcePremium::class;
            case self::SOURCE_GIFT_CODE:
                return ChatBoostSourceGiftCode::class;
            case self::SOURCE_GIVEAWAY:
                return ChatBoostSourceGiveaway::class;
            default:
                return null;
        }
    }
}
