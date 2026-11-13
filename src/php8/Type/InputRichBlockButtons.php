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
 * A block containing a list of buttons that are shown in one row, corresponding to the custom HTML tag <tg-button-row>.
 *
 * @see     https://core.telegram.org/bots/api#inputrichblockbuttons
 *
 * @package Telegram\Type
 */
class InputRichBlockButtons extends InputRichBlock
{
    const string ALIGN_LEFT   = 'left';
    const string ALIGN_CENTER = 'center';
    const string ALIGN_RIGHT  = 'right';

    /**
     * Type of the block, always “buttons”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_BUTTONS;

    /**
     * List of 1-8 buttons to send
     *
     * @var RichMessageButton[]
     */
    protected ?array $buttons = null;

    /**
     * Optional. Horizontal alignment of the buttons. Currently, must be one of “left”, “center”, or “right”.
     *
     * @var string
     */
    protected ?string $align = null;

    /**
     * @return RichMessageButton[]
     */
    public function getButtons(): ?array
    {
        return $this->buttons;
    }

    /**
     * @param RichMessageButton[] $buttons
     *
     * @return $this
     */
    public function setButtons(?array $buttons): static
    {
        $this->buttons = $buttons;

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
    public function setAlign(?string $align): static
    {
        $this->align = $align;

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
        $this->checkVarArrayAndSet('buttons', false, RichMessageButton::class);

        $this->checkVarAndSet('align', true);
    }
}
