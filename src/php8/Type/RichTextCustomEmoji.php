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
 * A custom emoji.
 *
 * @see     https://core.telegram.org/bots/api#richtextcustomemoji
 *
 * @package Telegram\Type
 */
class RichTextCustomEmoji extends RichText
{
    /**
     * Type of the rich text, always “custom_emoji”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_CUSTOM_EMOJI;

    /**
     * Unique identifier of the custom emoji. Use getCustomEmojiStickers to get full information about the sticker.
     *
     * @var string
     */
    protected ?string $custom_emoji_id = null;

    /**
     * Alternative emoji for the custom emoji
     *
     * @var string
     */
    protected ?string $alternative_text = null;

    /**
     * @return string
     */
    public function getCustomEmojiId(): ?string
    {
        return $this->custom_emoji_id;
    }

    /**
     * @param string $custom_emoji_id
     *
     * @return $this
     */
    public function setCustomEmojiId(?string $custom_emoji_id): static
    {
        $this->custom_emoji_id = $custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getAlternativeText(): ?string
    {
        return $this->alternative_text;
    }

    /**
     * @param string $alternative_text
     *
     * @return $this
     */
    public function setAlternativeText(?string $alternative_text): static
    {
        $this->alternative_text = $alternative_text;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('custom_emoji_id');
        $this->checkVarAndSet('alternative_text');
    }
}
