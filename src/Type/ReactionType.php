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
 * This object describes the type of a reaction. Currently, it can be one of
 * - ReactionTypeEmoji
 * - ReactionTypeCustomEmoji
 * - ReactionTypePaid
 *
 * @see     https://core.telegram.org/bots/api#reactiontype
 * @see     https://core.telegram.org/bots/api#reactiontypeemoji
 * @see     https://core.telegram.org/bots/api#reactiontypecustomemoji
 * @see     https://core.telegram.org/bots/api#reactiontypepaid
 *
 * @package Telegram\Type
 */
abstract class ReactionType extends Generic
{
    const TYPE_EMOJI        = 'emoji';
    const TYPE_CUSTOM_EMOJI = 'custom_emoji';
    const TYPE_PAID         = 'paid';

    /**
     * Type of the reaction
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
            case self::TYPE_EMOJI:
                return ReactionTypeEmoji::class;
            case self::TYPE_CUSTOM_EMOJI:
                return ReactionTypeCustomEmoji::class;
            case self::TYPE_PAID:
                return ReactionTypePaid::class;
        }
    }
}
