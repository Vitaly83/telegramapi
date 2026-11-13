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
    protected $name;

    /**
     * Colors of the backdrop
     *
     * @var UniqueGiftBackdropColors
     */
    protected $colors;

    /**
     * The number of unique gifts that receive this backdrop for every 1000 gifts upgraded
     *
     * @var integer
     */
    protected $rarity_per_mille;

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return $this
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return UniqueGiftBackdropColors
     */
    public function getColors()
    {
        return $this->colors;
    }

    /**
     * @param UniqueGiftBackdropColors $colors
     *
     * @return $this
     */
    public function setColors($colors)
    {
        $this->colors = $colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRarityPerMille()
    {
        return $this->rarity_per_mille;
    }

    /**
     * @param integer $rarity_per_mille
     *
     * @return $this
     */
    public function setRarityPerMille($rarity_per_mille)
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
    protected function _check()
    {
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('colors', false, UniqueGiftBackdropColors::class);
        $this->checkVarAndSet('rarity_per_mille');
    }
}
