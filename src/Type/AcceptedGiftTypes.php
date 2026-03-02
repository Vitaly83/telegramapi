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
 * This object describes the types of gifts that can be gifted to a user or a chat.
 *
 * @see     https://core.telegram.org/bots/api#acceptedgifttypes
 *
 * @package Telegram\Type
 */
class AcceptedGiftTypes extends Generic
{
    /**
     * True, if unlimited regular gifts are accepted
     *
     * @var boolean
     */
    protected $unlimited_gifts;

    /**
     * True, if limited regular gifts are accepted
     *
     * @var boolean
     */
    protected $limited_gifts;

    /**
     * True, if unique gifts or gifts that can be upgraded to unique for free are accepted
     *
     * @var boolean
     */
    protected $unique_gifts;

    /**
     * True, if a Telegram Premium subscription is accepted
     *
     * @var boolean
     */
    protected $premium_subscription;

    /**
     * True, if transfers of unique gifts from channels are accepted
     *
     * @var boolean
     */
    protected $gifts_from_channels;

    /**
     * @return boolean
     */
    public function isUnlimitedGifts()
    {
        return $this->unlimited_gifts;
    }

    /**
     * @param boolean $unlimited_gifts
     *
     * @return $this
     */
    public function setUnlimitedGifts($unlimited_gifts)
    {
        $this->unlimited_gifts = $unlimited_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isLimitedGifts()
    {
        return $this->limited_gifts;
    }

    /**
     * @param boolean $limited_gifts
     *
     * @return $this
     */
    public function setLimitedGifts($limited_gifts)
    {
        $this->limited_gifts = $limited_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isUniqueGifts()
    {
        return $this->unique_gifts;
    }

    /**
     * @param boolean $unique_gifts
     *
     * @return $this
     */
    public function setUniqueGifts($unique_gifts)
    {
        $this->unique_gifts = $unique_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPremiumSubscription()
    {
        return $this->premium_subscription;
    }

    /**
     * @param boolean $premium_subscription
     *
     * @return $this
     */
    public function setPremiumSubscription($premium_subscription)
    {
        $this->premium_subscription = $premium_subscription;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isGiftsFromChannels()
    {
        return $this->gifts_from_channels;
    }

    /**
     * @param boolean $gifts_from_channels
     *
     * @return $this
     */
    public function setGiftsFromChannels($gifts_from_channels)
    {
        $this->gifts_from_channels = $gifts_from_channels;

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
        $this->checkVarAndSet('unlimited_gifts');
        $this->checkVarAndSet('limited_gifts');
        $this->checkVarAndSet('unique_gifts');
        $this->checkVarAndSet('premium_subscription');
        $this->checkVarAndSet('gifts_from_channels');
    }
}
