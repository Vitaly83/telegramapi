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
    protected ?string $type = self::TYPE_TABLE;

    /**
     * Cells of the table
     *
     * @var RichBlockTableCell[][]
     */
    protected ?array $cells = null;

    /**
     * Optional. Pass True if the table has borders
     *
     * @var boolean
     */
    protected ?bool $is_bordered = null;

    /**
     * Optional. Pass True if the table is striped
     *
     * @var boolean
     */
    protected ?bool $is_striped = null;

    /**
     * Optional. Pass True if table cells must have smaller indents
     *
     * @var boolean
     */
    protected ?bool $is_compact = null;

    /**
     * Optional. Caption of the table
     *
     * @var RichText
     */
    protected RichText|stdClass|null $caption = null;

    /**
     * @return RichBlockTableCell[][]
     */
    public function getCells(): ?array
    {
        return $this->cells;
    }

    /**
     * @param RichBlockTableCell[][] $cells
     *
     * @return $this
     */
    public function setCells(?array $cells): static
    {
        $this->cells = $cells;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBordered(): ?bool
    {
        return $this->is_bordered;
    }

    /**
     * @param boolean $is_bordered
     *
     * @return $this
     */
    public function setIsBordered(?bool $is_bordered): static
    {
        $this->is_bordered = $is_bordered;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsStriped(): ?bool
    {
        return $this->is_striped;
    }

    /**
     * @param boolean $is_striped
     *
     * @return $this
     */
    public function setIsStriped(?bool $is_striped): static
    {
        $this->is_striped = $is_striped;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsCompact(): ?bool
    {
        return $this->is_compact;
    }

    /**
     * @param boolean $is_compact
     *
     * @return $this
     */
    public function setIsCompact(?bool $is_compact): static
    {
        $this->is_compact = $is_compact;

        return $this;
    }

    /**
     * @return RichText
     */
    public function getCaption(): RichText|stdClass|null
    {
        return $this->caption;
    }

    /**
     * @param RichText $caption
     *
     * @return $this
     */
    public function setCaption(RichText|stdClass|null $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * Alias of isIsBordered()
     *
     * @return boolean
     */
    public function isBordered(): ?bool
    {
        return $this->is_bordered;
    }

    /**
     * Alias of isIsStriped()
     *
     * @return boolean
     */
    public function isStriped(): ?bool
    {
        return $this->is_striped;
    }

    /**
     * Alias of isIsCompact()
     *
     * @return boolean
     */
    public function isCompact(): ?bool
    {
        return $this->is_compact;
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
        $this->checkVarArrayAndSet('cells', false, RichBlockTableCell::class, 2);

        $this->checkVarAndSet('is_bordered', true);
        $this->checkVarAndSet('is_striped', true);
        $this->checkVarAndSet('is_compact', true);
        $this->checkVarAndSet('caption', true, RichText::class);
    }
}
