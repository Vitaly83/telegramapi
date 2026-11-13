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
 * A table, corresponding to the HTML tag <table>.
 *
 * @see     https://core.telegram.org/bots/api#inputrichblocktable
 *
 * @package Telegram\Type
 */
class InputRichBlockTable extends InputRichBlock
{
    /**
     * Type of the block, always “table”
     *
     * @var string
     */
    protected $type = self::TYPE_TABLE;

    /**
     * Cells of the table
     *
     * @var RichBlockTableCell[][]
     */
    protected $cells;

    /**
     * Optional. Pass True if the table has borders
     *
     * @var boolean
     */
    protected $is_bordered;

    /**
     * Optional. Pass True if the table is striped
     *
     * @var boolean
     */
    protected $is_striped;

    /**
     * Optional. Pass True if table cells must have smaller indents
     *
     * @var boolean
     */
    protected $is_compact;

    /**
     * Optional. Caption of the table
     *
     * @var RichText
     */
    protected $caption;

    /**
     * @return RichBlockTableCell[][]
     */
    public function getCells()
    {
        return $this->cells;
    }

    /**
     * @param RichBlockTableCell[][] $cells
     *
     * @return $this
     */
    public function setCells($cells)
    {
        $this->cells = $cells;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBordered()
    {
        return $this->is_bordered;
    }

    /**
     * @param boolean $is_bordered
     *
     * @return $this
     */
    public function setIsBordered($is_bordered)
    {
        $this->is_bordered = $is_bordered;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsStriped()
    {
        return $this->is_striped;
    }

    /**
     * @param boolean $is_striped
     *
     * @return $this
     */
    public function setIsStriped($is_striped)
    {
        $this->is_striped = $is_striped;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsCompact()
    {
        return $this->is_compact;
    }

    /**
     * @param boolean $is_compact
     *
     * @return $this
     */
    public function setIsCompact($is_compact)
    {
        $this->is_compact = $is_compact;

        return $this;
    }

    /**
     * @return RichText
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param RichText $caption
     *
     * @return $this
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * Alias of isIsBordered()
     *
     * @return boolean
     */
    public function isBordered()
    {
        return $this->is_bordered;
    }

    /**
     * Alias of isIsStriped()
     *
     * @return boolean
     */
    public function isStriped()
    {
        return $this->is_striped;
    }

    /**
     * Alias of isIsCompact()
     *
     * @return boolean
     */
    public function isCompact()
    {
        return $this->is_compact;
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
        $this->checkVarArrayAndSet('cells', false, RichBlockTableCell::class, 2);

        $this->checkVarAndSet('is_bordered', true);
        $this->checkVarAndSet('is_striped', true);
        $this->checkVarAndSet('is_compact', true);
        $this->checkVarAndSet('caption', true, RichText::class);
    }
}
