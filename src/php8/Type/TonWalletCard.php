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
 * This object describes a TON wallet card, which is shown on the profile page of a user to everyone.
 *
 * @see     https://core.telegram.org/bots/api#tonwalletcard
 *
 * @package Telegram\Type
 */
class TonWalletCard extends Generic
{
    /**
     * Address of the wallet
     *
     * @var string
     */
    protected ?string $address = null;

    /**
     * Balance of the wallet, in the smallest units of the cryptocurrency, as a decimal number
     *
     * @var string
     */
    protected ?string $amount = null;

    /**
     * Stickers placed on the card
     *
     * @var TonWalletCardSticker[]
     */
    protected ?array $stickers = null;

    /**
     * Optional. Address of the NFT of one of the stickers, whose colors must be used for the card background; omitted
     * if the default background must be used
     *
     * @var string
     */
    protected ?string $background_nft_address = null;

    /**
     * @return string
     */
    public function getAddress(): ?string
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }

    /**
     * @param string $amount
     *
     * @return $this
     */
    public function setAmount(?string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return TonWalletCardSticker[]
     */
    public function getStickers(): ?array
    {
        return $this->stickers;
    }

    /**
     * @param TonWalletCardSticker[] $stickers
     *
     * @return $this
     */
    public function setStickers(?array $stickers): static
    {
        $this->stickers = $stickers;

        return $this;
    }

    /**
     * @return string
     */
    public function getBackgroundNftAddress(): ?string
    {
        return $this->background_nft_address;
    }

    /**
     * @param string $background_nft_address
     *
     * @return $this
     */
    public function setBackgroundNftAddress(?string $background_nft_address): static
    {
        $this->background_nft_address = $background_nft_address;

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
        $this->checkVarAndSet('address');
        $this->checkVarAndSet('amount');
        $this->checkVarArrayAndSet('stickers', false, TonWalletCardSticker::class);

        $this->checkVarAndSet('background_nft_address', true);
    }
}
