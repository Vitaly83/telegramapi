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
 * A block quotation, corresponding to the HTML tag <blockquote> with custom attribute "expandable".
 *
 * @see     https://core.telegram.org/bots/api#inputrichblockexpandableblockquotation
 *
 * @package Telegram\Type
 */
class InputRichBlockExpandableBlockQuotation extends InputRichBlock
{
    /**
     * Type of the block, always “expandable_blockquote”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_EXPANDABLE_BLOCKQUOTE;

    /**
     * Content of the block
     *
     * @var InputRichBlock[]
     */
    protected ?array $blocks = null;

    /**
     * Optional. Credit of the block
     *
     * @var RichText
     */
    protected RichText|stdClass|null $credit = null;

    /**
     * @return InputRichBlock[]
     */
    public function getBlocks(): ?array
    {
        return $this->blocks;
    }

    /**
     * @param InputRichBlock[] $blocks
     *
     * @return $this
     */
    public function setBlocks(?array $blocks): static
    {
        $this->blocks = $blocks;

        return $this;
    }

    /**
     * @return RichText
     */
    public function getCredit(): RichText|stdClass|null
    {
        return $this->credit;
    }

    /**
     * @param RichText $credit
     *
     * @return $this
     */
    public function setCredit(RichText|stdClass|null $credit): static
    {
        $this->credit = $credit;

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
        $this->checkVarArrayAndSet('blocks', false, InputRichBlock::class);

        $this->checkVarAndSet('credit', true, RichText::class);
    }
}
