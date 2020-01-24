<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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

/**
 * This object represents a sticker.
 *
 * @package Telegram\Type
 */
class Sticker extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    private $file_id;

    /**
     * Sticker width
     *
     * @var integer
     */
    private $width;

    /**
     * Sticker height
     *
     * @var integer
     */
    private $height;

    /**
     * Optional. Sticker thumbnail in .webp or .jpg format
     *
     * @var PhotoSize
     */
    private $thumb;

    /**
     * Optional. Emoji associated with the sticker
     *
     * @var string
     */
    private $emoji;

    /**
     * Optional. File size
     *
     * @var integer
     */
    private $file_size;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('file_id');
        $this->checkVarAndSet('width');
        $this->checkVarAndSet('height');

        $this->checkVarAndSet('thumb', true, 'PhotoSize');
        $this->checkVarAndSet('emoji', true);
        $this->checkVarAndSet('file_size', true);
    }
}
