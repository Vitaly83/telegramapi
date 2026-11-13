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
 * An item of a list.
 *
 * @see     https://core.telegram.org/bots/api#richblocklistitem
 *
 * @package Telegram\Type
 */
class RichBlockListItem extends Generic
{
    const string TYPE_A = 'A';
    const string TYPE_I = 'I';
    const string TYPE_1 = '1';

    /**
     * Label of the item
     *
     * @var string
     */
    protected ?string $label = null;

    /**
     * The content of the item
     *
     * @var RichBlock[]
     */
    protected ?array $blocks = null;

    /**
     * Optional. True, if the item has a checkbox
     *
     * @var boolean
     */
    protected ?bool $has_checkbox = null;

    /**
     * Optional. True, if the item has a checked checkbox
     *
     * @var boolean
     */
    protected ?bool $is_checked = null;

    /**
     * Optional. For ordered lists, the numeric value of the item label
     *
     * @var integer
     */
    protected ?int $value = null;

    /**
     * Optional. For ordered lists, the type of the item label; must be one of “a” for lowercase letters, “A” for
     * uppercase letters, “i” for lowercase Roman numerals, “I” for uppercase Roman numerals, or “1” for decimal numbers
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * @return string
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }

    /**
     * @param string $label
     *
     * @return $this
     */
    public function setLabel(?string $label): static
    {
        $this->label = $label;

        return $this;
    }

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
    public function isHasCheckbox(): ?bool
    {
        return $this->has_checkbox;
    }

    /**
     * @param boolean $has_checkbox
     *
     * @return $this
     */
    public function setHasCheckbox(?bool $has_checkbox): static
    {
        $this->has_checkbox = $has_checkbox;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsChecked(): ?bool
    {
        return $this->is_checked;
    }

    /**
     * @param boolean $is_checked
     *
     * @return $this
     */
    public function setIsChecked(?bool $is_checked): static
    {
        $this->is_checked = $is_checked;

        return $this;
    }

    /**
     * @return integer
     */
    public function getValue(): ?int
    {
        return $this->value;
    }

    /**
     * @param integer $value
     *
     * @return $this
     */
    public function setValue(?int $value): static
    {
        $this->value = $value;

        return $this;
    }

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Alias of isHasCheckbox()
     *
     * @return boolean
     */
    public function hasCheckbox(): ?bool
    {
        return $this->has_checkbox;
    }

    /**
     * Alias of isIsChecked()
     *
     * @return boolean
     */
    public function isChecked(): ?bool
    {
        return $this->is_checked;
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
        $this->checkVarAndSet('label');
        $this->checkVarArrayAndSet('blocks', false, RichBlock::class);

        $this->checkVarAndSet('has_checkbox', true);
        $this->checkVarAndSet('is_checked', true);
        $this->checkVarAndSet('value', true);
        $this->checkVarAndSet('type', true);
    }
}
