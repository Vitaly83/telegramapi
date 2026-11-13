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
    const string RARITY_UNCOMMON  = 'uncommon';
    const string RARITY_RARE      = 'rare';
    const string RARITY_EPIC      = 'epic';
    const string RARITY_LEGENDARY = 'legendary';

    /**
     * Name of the model
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * The sticker that represents the unique gift
     *
     * @var Sticker
     */
    protected ?Sticker $sticker = null;

    /**
     * The number of unique gifts that receive this model for every 1000 gift upgrades. Always 0 for crafted gifts.
     *
     * @var integer
     */
    protected ?int $rarity_per_mille = null;

    /**
     * Optional. Rarity of the model if it is a crafted model. Currently, can be “uncommon”, “rare”, “epic”, or
     * “legendary”.
     *
     * @var string
     */
    protected ?string $rarity = null;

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
     * @return Sticker
     */
    public function getSticker(): ?Sticker
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker(?Sticker $sticker): static
    {
        $this->sticker = $sticker;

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
     * @return string
     */
    public function getRarity(): ?string
    {
        return $this->rarity;
    }

    /**
     * @param string $rarity
     *
     * @return $this
     */
    public function setRarity(?string $rarity): static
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
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('sticker', false, Sticker::class);
        $this->checkVarAndSet('rarity_per_mille');

        $this->checkVarAndSet('rarity', true);
    }
}
