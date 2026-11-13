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
 * Cell in a table.
 *
 * @see     https://core.telegram.org/bots/api#richblocktablecell
 *
 * @package Telegram\Type
 */
class RichBlockTableCell extends Generic
{
    const ALIGN_LEFT   = 'left';
    const ALIGN_CENTER = 'center';
    const ALIGN_RIGHT  = 'right';

    const VALIGN_TOP    = 'top';
    const VALIGN_MIDDLE = 'middle';
    const VALIGN_BOTTOM = 'bottom';

    /**
     * Optional. Text in the cell. If omitted, then the cell is invisible.
     *
     * @var RichText
     */
    protected $text;

    /**
     * Optional. True, if the cell is a header cell
     *
     * @var boolean
     */
    protected $is_header;

    /**
     * Optional. The number of columns the cell spans if it is bigger than 1
     *
     * @var integer
     */
    protected $colspan;

    /**
     * Optional. The number of rows the cell spans if it is bigger than 1
     *
     * @var integer
     */
    protected $rowspan;

    /**
     * Horizontal cell content alignment. Currently, must be one of “left”, “center”, or “right”.
     *
     * @var string
     */
    protected $align;

    /**
     * Vertical cell content alignment. Currently, must be one of “top”, “middle”, or “bottom”.
     *
     * @var string
     */
    protected $valign;

    /**
     * @return RichText
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText($text)
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsHeader()
    {
        return $this->is_header;
    }

    /**
     * @param boolean $is_header
     *
     * @return $this
     */
    public function setIsHeader($is_header)
    {
        $this->is_header = $is_header;

        return $this;
    }

    /**
     * @return integer
     */
    public function getColspan()
    {
        return $this->colspan;
    }

    /**
     * @param integer $colspan
     *
     * @return $this
     */
    public function setColspan($colspan)
    {
        $this->colspan = $colspan;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRowspan()
    {
        return $this->rowspan;
    }

    /**
     * @param integer $rowspan
     *
     * @return $this
     */
    public function setRowspan($rowspan)
    {
        $this->rowspan = $rowspan;

        return $this;
    }

    /**
     * @return string
     */
    public function getAlign()
    {
        return $this->align;
    }

    /**
     * @param string $align
     *
     * @return $this
     */
    public function setAlign($align)
    {
        $this->align = $align;

        return $this;
    }

    /**
     * @return string
     */
    public function getValign()
    {
        return $this->valign;
    }

    /**
     * @param string $valign
     *
     * @return $this
     */
    public function setValign($valign)
    {
        $this->valign = $valign;

        return $this;
    }

    /**
     * Alias of isIsHeader()
     *
     * @return boolean
     */
    public function isHeader()
    {
        return $this->is_header;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('align');
        $this->checkVarAndSet('valign');

        $this->checkVarAndSet('text', true, RichText::class);
        $this->checkVarAndSet('is_header', true);
        $this->checkVarAndSet('colspan', true);
        $this->checkVarAndSet('rowspan', true);
    }
}
