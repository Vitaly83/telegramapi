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
 * Describes a service message about a unique gift that was sent or received.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftinfo
 *
 * @package Telegram\Type
 */
class UniqueGiftInfo extends Generic
{
    /**
     * Information about the gift
     *
     * @var UniqueGift
     */
    protected $gift;

    /**
     * Origin of the gift. Currently, either “upgrade” or “transfer”
     *
     * @var string
     */
    protected $origin;

    /**
     * Optional. Unique identifier of the received gift for the bot; only present for gifts received on behalf of
     * business accounts
     *
     * @var string
     */
    protected $owned_gift_id;

    /**
     * Optional. Number of Telegram Stars that must be paid to transfer the gift; omitted if the bot cannot transfer
     * the gift
     *
     * @var integer
     */
    protected $transfer_star_count;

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
     * @return string
     */
    public function getOrigin()
    {
        return $this->origin;
    }

    /**
     * @param string $origin
     *
     * @return $this
     */
    public function setOrigin($origin)
    {
        $this->origin = $origin;

        return $this;
    }

    /**
     * @return string
     */
    public function getOwnedGiftId()
    {
        return $this->owned_gift_id;
    }

    /**
     * @param string $owned_gift_id
     *
     * @return $this
     */
    public function setOwnedGiftId($owned_gift_id)
    {
        $this->owned_gift_id = $owned_gift_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTransferStarCount()
    {
        return $this->transfer_star_count;
    }

    /**
     * @param integer $transfer_star_count
     *
     * @return $this
     */
    public function setTransferStarCount($transfer_star_count)
    {
        $this->transfer_star_count = $transfer_star_count;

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
        $this->checkVarAndSet('gift', false, UniqueGift::class);
        $this->checkVarAndSet('origin');

        $this->checkVarAndSet('owned_gift_id', true);
        $this->checkVarAndSet('transfer_star_count', true);
    }
}
