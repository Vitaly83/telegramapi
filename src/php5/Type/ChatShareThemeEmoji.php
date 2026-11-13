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
 * The theme with emoji placed on a background.
 *
 * @see     https://core.telegram.org/bots/api#chatsharethemeemoji
 *
 * @package Telegram\Type
 */
class ChatShareThemeEmoji extends ChatShareTheme
{
    /**
     * Type of the theme, always “emoji”
     *
     * @var string
     */
    protected $type = self::TYPE_EMOJI;

    /**
     * The emoji; 0-6 regular or custom emoji
     *
     * @var EmojiType[]
     */
    protected $emojis;

    /**
     * Optional. Identifier of the backdrop used as the background; omitted if the default background is used. Use
     * getChatShareThemeBackdrops to get details about the backdrop.
     *
     * @var integer
     */
    protected $background_backdrop_id;

    /**
     * @return EmojiType[]
     */
    public function getEmojis()
    {
        return $this->emojis;
    }

    /**
     * @param EmojiType[] $emojis
     *
     * @return $this
     */
    public function setEmojis($emojis)
    {
        $this->emojis = $emojis;

        return $this;
    }

    /**
     * @return integer
     */
    public function getBackgroundBackdropId()
    {
        return $this->background_backdrop_id;
    }

    /**
     * @param integer $background_backdrop_id
     *
     * @return $this
     */
    public function setBackgroundBackdropId($background_backdrop_id)
    {
        $this->background_backdrop_id = $background_backdrop_id;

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
        $this->checkVarArrayAndSet('emojis', false, EmojiType::class);

        $this->checkVarAndSet('background_backdrop_id', true);
    }
}
