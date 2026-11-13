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
use Telegram\Exception;

/**
 * A hashtag.
 *
 * @see     https://core.telegram.org/bots/api#richtexthashtag
 *
 * @package Telegram\Type
 */
class RichTextHashtag extends RichText
{
    /**
     * Type of the rich text, always “hashtag”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_HASHTAG;

    /**
     * The text
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * The hashtag
     *
     * @var string
     */
    protected ?string $hashtag = null;

    /**
     * @return RichText
     */
    public function getText(): RichText|stdClass|null
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText(RichText|stdClass|null $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return string
     */
    public function getHashtag(): ?string
    {
        return $this->hashtag;
    }

    /**
     * @param string $hashtag
     *
     * @return $this
     */
    public function setHashtag(?string $hashtag): static
    {
        $this->hashtag = $hashtag;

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
        $this->checkVarAndSet('text', false, RichText::class);
        $this->checkVarAndSet('hashtag');
    }
}
