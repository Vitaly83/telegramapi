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
 * This object describes a sticker to be added to a sticker set.
 *
 * @see     https://core.telegram.org/bots/api#inputsticker
 *
 * @package Telegram\Type
 */
class InputSticker extends Generic
{
    const FORMAT_STATIC   = 'static';
    const FORMAT_ANIMATED = 'animated';
    const FORMAT_VIDEO    = 'video';

    /**
     * The added sticker. Pass a file_id as a String to send a file that already exists on the Telegram servers, pass an
     * HTTP URL as a String for Telegram to get a file from the Internet, or pass “attach://<file_attach_name>” to
     * upload a new file using multipart/form-data under <file_attach_name> name. Animated and video stickers can't be
     * uploaded via HTTP URL. More information on Sending Files »
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $sticker = null;

    /**
     * Format of the added sticker, must be one of “static” for a .WEBP or .PNG image, “animated” for a .TGS animation,
     * “video” for a .WEBM video
     *
     * @var string
     */
    protected ?string $format = null;

    /**
     * List of 1-20 emoji associated with the sticker
     *
     * @var string[]
     */
    protected ?array $emoji_list = null;

    /**
     * Optional. Position where the mask should be placed on faces. For “mask” stickers only.
     *
     * @var MaskPosition
     */
    protected ?MaskPosition $mask_position = null;

    /**
     * Optional. List of 0-20 search keywords for the sticker with total length of up to 64 characters. For “regular”
     * and “custom_emoji” stickers only.
     *
     * @var string[]
     */
    protected ?array $keywords = null;

    /**
     * @return InputFile|string
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param InputFile|string $sticker
     *
     * @return $this
     */
    public function setSticker($sticker): self
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return string
     */
    public function getFormat(): ?string
    {
        return $this->format;
    }

    /**
     * @param string $format
     *
     * @return $this
     */
    public function setFormat(?string $format): self
    {
        $this->format = $format;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getEmojiList(): ?array
    {
        return $this->emoji_list;
    }

    /**
     * @param string[] $emoji_list
     *
     * @return $this
     */
    public function setEmojiList(?array $emoji_list): self
    {
        $this->emoji_list = $emoji_list;

        return $this;
    }

    /**
     * @return MaskPosition
     */
    public function getMaskPosition(): ?MaskPosition
    {
        return $this->mask_position;
    }

    /**
     * @param MaskPosition $mask_position
     *
     * @return $this
     */
    public function setMaskPosition(?MaskPosition $mask_position): self
    {
        $this->mask_position = $mask_position;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getKeywords(): ?array
    {
        return $this->keywords;
    }

    /**
     * @param string[] $keywords
     *
     * @return $this
     */
    public function setKeywords(?array $keywords): self
    {
        $this->keywords = $keywords;

        return $this;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check(): void
    {
        $this->checkVarAndSet('sticker');
        $this->checkVarAndSet('format');
        $this->checkVarAndSet('emoji_list');

        $this->checkVarAndSet('mask_position', true, MaskPosition::class);
        $this->checkVarAndSet('keywords', true);
    }
}
