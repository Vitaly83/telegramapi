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
    protected $address;

    /**
     * Optional. Address of the collection to which the NFT belongs; omitted if unknown
     *
     * @var string
     */
    protected $collection_address;

    /**
     * Index of the NFT among all NFTs from the collection as a decimal number
     *
     * @var string
     */
    protected $index;

    /**
     * Name of the NFT
     *
     * @var string
     */
    protected $name;

    /**
     * Description of the NFT
     *
     * @var string
     */
    protected $description;

    /**
     * Optional. Attributes of the NFT
     *
     * @var TonNftAttribute[]
     */
    protected $attributes;

    /**
     * Optional. The unique gift corresponding to the NFT
     *
     * @var UniqueGift
     */
    protected $gift;

    /**
     * @return string
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    public function setAddress($address)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return string
     */
    public function getCollectionAddress()
    {
        return $this->collection_address;
    }

    /**
     * @param string $collection_address
     *
     * @return $this
     */
    public function setCollectionAddress($collection_address)
    {
        $this->collection_address = $collection_address;

        return $this;
    }

    /**
     * @return string
     */
    public function getIndex()
    {
        return $this->index;
    }

    /**
     * @param string $index
     *
     * @return $this
     */
    public function setIndex($index)
    {
        $this->index = $index;

        return $this;
    }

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
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return TonNftAttribute[]
     */
    public function getAttributes()
    {
        return $this->attributes;
    }

    /**
     * @param TonNftAttribute[] $attributes
     *
     * @return $this
     */
    public function setAttributes($attributes)
    {
        $this->attributes = $attributes;

        return $this;
    }

    /**
     * @return UniqueGift
     */
    public function getGift()
    {
        return $this->gift;
    }

    /**
     * @param UniqueGift $gift
     *
     * @return $this
     */
    public function setGift($gift)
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
    protected function _check()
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
