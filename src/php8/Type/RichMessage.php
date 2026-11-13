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
 * Rich formatted message.
 *
 * @see     https://core.telegram.org/bots/api#richmessage
 *
 * @package Telegram\Type
 */
class RichMessage extends Generic
{
    /**
     * Content of the message
     *
     * @var RichBlock[]
     */
    protected ?array $blocks = null;

    /**
     * Optional. True, if the rich message must be shown right-to-left
     *
     * @var boolean
     */
    protected ?bool $is_rtl = null;

    /**
     * @return RichBlock[]
     */
    public function getBlocks(): ?array
    {
        return $this->blocks;
    }

    /**
     * @param RichBlock[] $blocks
     *
     * @return $this
     */
    public function setBlocks(?array $blocks): static
    {
        $this->blocks = $blocks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsRtl(): ?bool
    {
        return $this->is_rtl;
    }

    /**
     * @param boolean $is_rtl
     *
     * @return $this
     */
    public function setIsRtl(?bool $is_rtl): static
    {
        $this->is_rtl = $is_rtl;

        return $this;
    }

    /**
     * Alias of isIsRtl()
     *
     * @return boolean
     */
    public function isRtl(): ?bool
    {
        return $this->is_rtl;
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
        $this->checkVarArrayAndSet('blocks', false, RichBlock::class);

        $this->checkVarAndSet('is_rtl', true);
    }
}
