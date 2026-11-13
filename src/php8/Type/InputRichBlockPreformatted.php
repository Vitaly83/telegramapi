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
 * A preformatted text block, corresponding to the nested HTML tags <pre> and <code>.
 *
 * @see     https://core.telegram.org/bots/api#inputrichblockpreformatted
 *
 * @package Telegram\Type
 */
class InputRichBlockPreformatted extends InputRichBlock
{
    /**
     * Type of the block, always “pre”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_PRE;

    /**
     * Text of the block
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * Optional. The programming language of the text
     *
     * @var string
     */
    protected ?string $language = null;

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
    public function getLanguage(): ?string
    {
        return $this->language;
    }

    /**
     * @param string $language
     *
     * @return $this
     */
    public function setLanguage(?string $language): static
    {
        $this->language = $language;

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

        $this->checkVarAndSet('language', true);
    }
}
