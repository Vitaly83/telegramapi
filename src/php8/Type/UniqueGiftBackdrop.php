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
 * This object describes the backdrop of a unique gift.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftbackdrop
 *
 * @package Telegram\Type
 */
class UniqueGiftBackdrop extends Generic
{
    /**
     * Name of the backdrop
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * Colors of the backdrop
     *
     * @var UniqueGiftBackdropColors
     */
    protected ?UniqueGiftBackdropColors $colors = null;

    /**
     * The number of unique gifts that receive this backdrop for every 1000 gifts upgraded
     *
     * @var integer
     */
    protected ?int $rarity_per_mille = null;

    /**
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return $this
     */
    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return UniqueGiftBackdropColors
     */
    public function getColors(): ?UniqueGiftBackdropColors
    {
        return $this->colors;
    }

    /**
     * @param UniqueGiftBackdropColors $colors
     *
     * @return $this
     */
    public function setColors(?UniqueGiftBackdropColors $colors): static
    {
        $this->colors = $colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRarityPerMille(): ?int
    {
        return $this->rarity_per_mille;
    }

    /**
     * @param integer $rarity_per_mille
     *
     * @return $this
     */
    public function setRarityPerMille(?int $rarity_per_mille): static
    {
        $this->rarity_per_mille = $rarity_per_mille;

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
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('colors', false, UniqueGiftBackdropColors::class);
        $this->checkVarAndSet('rarity_per_mille');
    }
}
