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
 * This object describes the colors of the backdrop of a unique gift.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftbackdropcolors
 *
 * @package Telegram\Type
 */
class UniqueGiftBackdropColors extends Generic
{
    /**
     * The color in the center of the backdrop in RGB format
     *
     * @var integer
     */
    protected ?int $center_color = null;

    /**
     * The color on the edges of the backdrop in RGB format
     *
     * @var integer
     */
    protected ?int $edge_color = null;

    /**
     * The color to be applied to the symbol in RGB format
     *
     * @var integer
     */
    protected ?int $symbol_color = null;

    /**
     * The color for the text on the backdrop in RGB format
     *
     * @var integer
     */
    protected ?int $text_color = null;

    /**
     * @return integer
     */
    public function getCenterColor(): ?int
    {
        return $this->center_color;
    }

    /**
     * @param integer $center_color
     *
     * @return $this
     */
    public function setCenterColor(?int $center_color): static
    {
        $this->center_color = $center_color;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEdgeColor(): ?int
    {
        return $this->edge_color;
    }

    /**
     * @param integer $edge_color
     *
     * @return $this
     */
    public function setEdgeColor(?int $edge_color): static
    {
        $this->edge_color = $edge_color;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSymbolColor(): ?int
    {
        return $this->symbol_color;
    }

    /**
     * @param integer $symbol_color
     *
     * @return $this
     */
    public function setSymbolColor(?int $symbol_color): static
    {
        $this->symbol_color = $symbol_color;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTextColor(): ?int
    {
        return $this->text_color;
    }

    /**
     * @param integer $text_color
     *
     * @return $this
     */
    public function setTextColor(?int $text_color): static
    {
        $this->text_color = $text_color;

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
        $this->checkVarAndSet('center_color');
        $this->checkVarAndSet('edge_color');
        $this->checkVarAndSet('symbol_color');
        $this->checkVarAndSet('text_color');
    }
}
