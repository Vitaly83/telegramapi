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
    protected $text = null;

    /**
     * Optional. True, if the cell is a header cell
     *
     * @var boolean
     */
    protected ?bool $is_header = null;

    /**
     * Optional. The number of columns the cell spans if it is bigger than 1
     *
     * @var integer
     */
    protected ?int $colspan = null;

    /**
     * Optional. The number of rows the cell spans if it is bigger than 1
     *
     * @var integer
     */
    protected ?int $rowspan = null;

    /**
     * Horizontal cell content alignment. Currently, must be one of “left”, “center”, or “right”.
     *
     * @var string
     */
    protected ?string $align = null;

    /**
     * Vertical cell content alignment. Currently, must be one of “top”, “middle”, or “bottom”.
     *
     * @var string
     */
    protected ?string $valign = null;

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
    public function setText($text): self
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsHeader(): ?bool
    {
        return $this->is_header;
    }

    /**
     * @param boolean $is_header
     *
     * @return $this
     */
    public function setIsHeader(?bool $is_header): self
    {
        $this->is_header = $is_header;

        return $this;
    }

    /**
     * @return integer
     */
    public function getColspan(): ?int
    {
        return $this->colspan;
    }

    /**
     * @param integer $colspan
     *
     * @return $this
     */
    public function setColspan(?int $colspan): self
    {
        $this->colspan = $colspan;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRowspan(): ?int
    {
        return $this->rowspan;
    }

    /**
     * @param integer $rowspan
     *
     * @return $this
     */
    public function setRowspan(?int $rowspan): self
    {
        $this->rowspan = $rowspan;

        return $this;
    }

    /**
     * @return string
     */
    public function getAlign(): ?string
    {
        return $this->align;
    }

    /**
     * @param string $align
     *
     * @return $this
     */
    public function setAlign(?string $align): self
    {
        $this->align = $align;

        return $this;
    }

    /**
     * @return string
     */
    public function getValign(): ?string
    {
        return $this->valign;
    }

    /**
     * @param string $valign
     *
     * @return $this
     */
    public function setValign(?string $valign): self
    {
        $this->valign = $valign;

        return $this;
    }

    /**
     * Alias of isIsHeader()
     *
     * @return boolean
     */
    public function isHeader(): ?bool
    {
        return $this->is_header;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check(): void
    {
        $this->checkVarAndSet('align');
        $this->checkVarAndSet('valign');

        $this->checkVarAndSet('text', true, RichText::class);
        $this->checkVarAndSet('is_header', true);
        $this->checkVarAndSet('colspan', true);
        $this->checkVarAndSet('rowspan', true);
    }
}
