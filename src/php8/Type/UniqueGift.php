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
 * This object describes a unique gift that was upgraded from a regular gift.
 *
 * @see     https://core.telegram.org/bots/api#uniquegift
 *
 * @package Telegram\Type
 */
class UniqueGift extends Generic
{
    /**
     * Identifier of the regular gift from which the gift was upgraded
     *
     * @var string
     */
    protected ?string $gift_id = null;

    /**
     * Human-readable name of the regular gift from which this unique gift was upgraded
     *
     * @var string
     */
    protected ?string $base_name = null;

    /**
     * Unique name of the gift. This name can be used in https://t.me/nft/... links and story areas.
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * Unique number of the upgraded gift among gifts upgraded from the same regular gift
     *
     * @var integer
     */
    protected ?int $number = null;

    /**
     * Model of the gift
     *
     * @var UniqueGiftModel
     */
    protected ?UniqueGiftModel $model = null;

    /**
     * Symbol of the gift
     *
     * @var UniqueGiftSymbol
     */
    protected ?UniqueGiftSymbol $symbol = null;

    /**
     * Backdrop of the gift
     *
     * @var UniqueGiftBackdrop
     */
    protected ?UniqueGiftBackdrop $backdrop = null;

    /**
     * Optional. True, if the original regular gift was exclusively purchaseable by Telegram Premium subscribers
     *
     * @var boolean
     */
    protected ?bool $is_premium = null;

    /**
     * Optional. True, if the gift was used to craft another gift and isn't available anymore
     *
     * @var boolean
     */
    protected ?bool $is_burned = null;

    /**
     * Optional. True, if the gift is assigned from the TON blockchain and can't be resold or transferred in Telegram
     *
     * @var boolean
     */
    protected ?bool $is_from_blockchain = null;

    /**
     * Optional. The color scheme that can be used by the gift's owner for the chat's name, replies to messages and link
     * previews; for business account gifts and gifts that are currently on sale only
     *
     * @var UniqueGiftColors
     */
    protected ?UniqueGiftColors $colors = null;

    /**
     * Optional. Information about the chat that published the gift
     *
     * @var Chat
     */
    protected ?Chat $publisher_chat = null;

    /**
     * @return string
     */
    public function getGiftId(): ?string
    {
        return $this->gift_id;
    }

    /**
     * @param string $gift_id
     *
     * @return $this
     */
    public function setGiftId(?string $gift_id): static
    {
        $this->gift_id = $gift_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getBaseName(): ?string
    {
        return $this->base_name;
    }

    /**
     * @param string $base_name
     *
     * @return $this
     */
    public function setBaseName(?string $base_name): static
    {
        $this->base_name = $base_name;

        return $this;
    }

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
     * @return integer
     */
    public function getNumber(): ?int
    {
        return $this->number;
    }

    /**
     * @param integer $number
     *
     * @return $this
     */
    public function setNumber(?int $number): static
    {
        $this->number = $number;

        return $this;
    }

    /**
     * @return UniqueGiftModel
     */
    public function getModel(): ?UniqueGiftModel
    {
        return $this->model;
    }

    /**
     * @param UniqueGiftModel $model
     *
     * @return $this
     */
    public function setModel(?UniqueGiftModel $model): static
    {
        $this->model = $model;

        return $this;
    }

    /**
     * @return UniqueGiftSymbol
     */
    public function getSymbol(): ?UniqueGiftSymbol
    {
        return $this->symbol;
    }

    /**
     * @param UniqueGiftSymbol $symbol
     *
     * @return $this
     */
    public function setSymbol(?UniqueGiftSymbol $symbol): static
    {
        $this->symbol = $symbol;

        return $this;
    }

    /**
     * @return UniqueGiftBackdrop
     */
    public function getBackdrop(): ?UniqueGiftBackdrop
    {
        return $this->backdrop;
    }

    /**
     * @param UniqueGiftBackdrop $backdrop
     *
     * @return $this
     */
    public function setBackdrop(?UniqueGiftBackdrop $backdrop): static
    {
        $this->backdrop = $backdrop;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPremium(): ?bool
    {
        return $this->is_premium;
    }

    /**
     * @param boolean $is_premium
     *
     * @return $this
     */
    public function setIsPremium(?bool $is_premium): static
    {
        $this->is_premium = $is_premium;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBurned(): ?bool
    {
        return $this->is_burned;
    }

    /**
     * @param boolean $is_burned
     *
     * @return $this
     */
    public function setIsBurned(?bool $is_burned): static
    {
        $this->is_burned = $is_burned;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsFromBlockchain(): ?bool
    {
        return $this->is_from_blockchain;
    }

    /**
     * @param boolean $is_from_blockchain
     *
     * @return $this
     */
    public function setIsFromBlockchain(?bool $is_from_blockchain): static
    {
        $this->is_from_blockchain = $is_from_blockchain;

        return $this;
    }

    /**
     * @return UniqueGiftColors
     */
    public function getColors(): ?UniqueGiftColors
    {
        return $this->colors;
    }

    /**
     * @param UniqueGiftColors $colors
     *
     * @return $this
     */
    public function setColors(?UniqueGiftColors $colors): static
    {
        $this->colors = $colors;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getPublisherChat(): ?Chat
    {
        return $this->publisher_chat;
    }

    /**
     * @param Chat $publisher_chat
     *
     * @return $this
     */
    public function setPublisherChat(?Chat $publisher_chat): static
    {
        $this->publisher_chat = $publisher_chat;

        return $this;
    }

    /**
     * Alias of isIsPremium()
     *
     * @return boolean
     */
    public function isPremium(): ?bool
    {
        return $this->is_premium;
    }

    /**
     * Alias of isIsBurned()
     *
     * @return boolean
     */
    public function isBurned(): ?bool
    {
        return $this->is_burned;
    }

    /**
     * Alias of isIsFromBlockchain()
     *
     * @return boolean
     */
    public function isFromBlockchain(): ?bool
    {
        return $this->is_from_blockchain;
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
        $this->checkVarAndSet('gift_id');
        $this->checkVarAndSet('base_name');
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('number');
        $this->checkVarAndSet('model', false, UniqueGiftModel::class);
        $this->checkVarAndSet('symbol', false, UniqueGiftSymbol::class);
        $this->checkVarAndSet('backdrop', false, UniqueGiftBackdrop::class);

        $this->checkVarAndSet('is_premium', true);
        $this->checkVarAndSet('is_burned', true);
        $this->checkVarAndSet('is_from_blockchain', true);
        $this->checkVarAndSet('colors', true, UniqueGiftColors::class);
        $this->checkVarAndSet('publisher_chat', true, Chat::class);
    }
}
