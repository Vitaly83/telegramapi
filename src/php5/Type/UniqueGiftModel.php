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
 * This object describes the model of a unique gift.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftmodel
 *
 * @package Telegram\Type
 */
class UniqueGiftModel extends Generic
{
    const RARITY_UNCOMMON  = 'uncommon';
    const RARITY_RARE      = 'rare';
    const RARITY_EPIC      = 'epic';
    const RARITY_LEGENDARY = 'legendary';

    /**
     * Name of the model
     *
     * @var string
     */
    protected $name;

    /**
     * The sticker that represents the unique gift
     *
     * @var Sticker
     */
    protected $sticker;

    /**
     * The number of unique gifts that receive this model for every 1000 gift upgrades. Always 0 for crafted gifts.
     *
     * @var integer
     */
    protected $rarity_per_mille;

    /**
     * Optional. Rarity of the model if it is a crafted model. Currently, can be “uncommon”, “rare”, “epic”, or
     * “legendary”.
     *
     * @var string
     */
    protected $rarity;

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
     * @return Sticker
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker($sticker)
    {
        $this->sticker = $sticker;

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
     * @return string
     */
    public function getRarity()
    {
        return $this->rarity;
    }

    /**
     * @param string $rarity
     *
     * @return $this
     */
    public function setRarity($rarity)
    {
        $this->rarity = $rarity;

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
        $this->checkVarAndSet('sticker', false, Sticker::class);
        $this->checkVarAndSet('rarity_per_mille');

        $this->checkVarAndSet('rarity', true);
    }
}
