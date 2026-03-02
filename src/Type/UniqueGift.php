<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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
     * Human-readable name of the regular gift from which this unique gift was upgraded
     *
     * @var string
     */
    protected $base_name;

    /**
     * Unique name of the gift. This name can be used in https://t.me/nft/... links and story areas
     *
     * @var string
     */
    protected $name;

    /**
     * Unique number of the upgraded gift among gifts upgraded from the same regular gift
     *
     * @var integer
     */
    protected $number;

    /**
     * Model of the gift
     *
     * @var UniqueGiftModel
     */
    protected $model;

    /**
     * Symbol of the gift
     *
     * @var UniqueGiftSymbol
     */
    protected $symbol;

    /**
     * Backdrop of the gift
     *
     * @var UniqueGiftBackdrop
     */
    protected $backdrop;

    /**
     * Optional. Information about the chat that published the gift
     *
     * @var Chat
     */
    protected $publisher_chat;

    /**
     * @return string
     */
    public function getBaseName()
    {
        return $this->base_name;
    }

    /**
     * @param string $base_name
     *
     * @return $this
     */
    public function setBaseName($base_name)
    {
        $this->base_name = $base_name;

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
     * @return integer
     */
    public function getNumber()
    {
        return $this->number;
    }

    /**
     * @param integer $number
     *
     * @return $this
     */
    public function setNumber($number)
    {
        $this->number = $number;

        return $this;
    }

    /**
     * @return UniqueGiftModel
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * @param UniqueGiftModel $model
     *
     * @return $this
     */
    public function setModel($model)
    {
        $this->model = $model;

        return $this;
    }

    /**
     * @return UniqueGiftSymbol
     */
    public function getSymbol()
    {
        return $this->symbol;
    }

    /**
     * @param UniqueGiftSymbol $symbol
     *
     * @return $this
     */
    public function setSymbol($symbol)
    {
        $this->symbol = $symbol;

        return $this;
    }

    /**
     * @return UniqueGiftBackdrop
     */
    public function getBackdrop()
    {
        return $this->backdrop;
    }

    /**
     * @param UniqueGiftBackdrop $backdrop
     *
     * @return $this
     */
    public function setBackdrop($backdrop)
    {
        $this->backdrop = $backdrop;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getPublisherChat()
    {
        return $this->publisher_chat;
    }

    /**
     * @param Chat $publisher_chat
     *
     * @return $this
     */
    public function setPublisherChat($publisher_chat)
    {
        $this->publisher_chat = $publisher_chat;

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
        $this->checkVarAndSet('base_name');
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('number');
        $this->checkVarAndSet('model', false, UniqueGiftModel::class);
        $this->checkVarAndSet('symbol', false, UniqueGiftSymbol::class);
        $this->checkVarAndSet('backdrop', false, UniqueGiftBackdrop::class);

        $this->checkVarAndSet('publisher_chat', true, Chat::class);
    }
}
