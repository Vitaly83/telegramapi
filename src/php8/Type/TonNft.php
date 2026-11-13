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
 * This object represents an NFT in the TON blockchain.
 *
 * @see     https://core.telegram.org/bots/api#tonnft
 *
 * @package Telegram\Type
 */
class TonNft extends Generic
{
    /**
     * Address of the NFT
     *
     * @var string
     */
    protected ?string $address = null;

    /**
     * Optional. Address of the collection to which the NFT belongs; omitted if unknown
     *
     * @var string
     */
    protected ?string $collection_address = null;

    /**
     * Index of the NFT among all NFTs from the collection as a decimal number
     *
     * @var string
     */
    protected ?string $index = null;

    /**
     * Name of the NFT
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * Description of the NFT
     *
     * @var string
     */
    protected ?string $description = null;

    /**
     * Optional. Attributes of the NFT
     *
     * @var TonNftAttribute[]
     */
    protected ?array $attributes = null;

    /**
     * Optional. The unique gift corresponding to the NFT
     *
     * @var UniqueGift
     */
    protected ?UniqueGift $gift = null;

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
    public function getCollectionAddress(): ?string
    {
        return $this->collection_address;
    }

    /**
     * @param string $collection_address
     *
     * @return $this
     */
    public function setCollectionAddress(?string $collection_address): static
    {
        $this->collection_address = $collection_address;

        return $this;
    }

    /**
     * @return string
     */
    public function getIndex(): ?string
    {
        return $this->index;
    }

    /**
     * @param string $index
     *
     * @return $this
     */
    public function setIndex(?string $index): static
    {
        $this->index = $index;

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
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return TonNftAttribute[]
     */
    public function getAttributes(): ?array
    {
        return $this->attributes;
    }

    /**
     * @param TonNftAttribute[] $attributes
     *
     * @return $this
     */
    public function setAttributes(?array $attributes): static
    {
        $this->attributes = $attributes;

        return $this;
    }

    /**
     * @return UniqueGift
     */
    public function getGift(): ?UniqueGift
    {
        return $this->gift;
    }

    /**
     * @param UniqueGift $gift
     *
     * @return $this
     */
    public function setGift(?UniqueGift $gift): static
    {
        $this->gift = $gift;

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
        $this->checkVarAndSet('index');
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('description');

        $this->checkVarAndSet('collection_address', true);
        $this->checkVarArrayAndSet('attributes', true, TonNftAttribute::class);
        $this->checkVarAndSet('gift', true, UniqueGift::class);
    }
}
