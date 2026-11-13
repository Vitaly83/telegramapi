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
 * An expandable block for details disclosure, corresponding to the HTML tag <details>.
 *
 * @see     https://core.telegram.org/bots/api#inputrichblockdetails
 *
 * @package Telegram\Type
 */
class InputRichBlockDetails extends InputRichBlock
{
    /**
     * Type of the block, always “details”
     *
     * @var string
     */
    protected $type = self::TYPE_DETAILS;

    /**
     * Always shown summary of the block
     *
     * @var RichText
     */
    protected $summary;

    /**
     * Content of the block
     *
     * @var InputRichBlock[]
     */
    protected $blocks;

    /**
     * Optional. Pass True if the content of the block is visible by default
     *
     * @var boolean
     */
    protected $is_open;

    /**
     * @return RichText
     */
    public function getSummary()
    {
        return $this->summary;
    }

    /**
     * @param RichText $summary
     *
     * @return $this
     */
    public function setSummary($summary)
    {
        $this->summary = $summary;

        return $this;
    }

    /**
     * @return InputRichBlock[]
     */
    public function getBlocks()
    {
        return $this->blocks;
    }

    /**
     * @param InputRichBlock[] $blocks
     *
     * @return $this
     */
    public function setBlocks($blocks)
    {
        $this->blocks = $blocks;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsOpen()
    {
        return $this->is_open;
    }

    /**
     * @param boolean $is_open
     *
     * @return $this
     */
    public function setIsOpen($is_open)
    {
        $this->is_open = $is_open;

        return $this;
    }

    /**
     * Alias of isIsOpen()
     *
     * @return boolean
     */
    public function isOpen()
    {
        return $this->is_open;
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
        $this->checkVarAndSet('summary', false, RichText::class);
        $this->checkVarArrayAndSet('blocks', false, InputRichBlock::class);

        $this->checkVarAndSet('is_open', true);
    }
}
