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
    protected ?bool $unlimited_gifts = null;

    /**
     * True, if limited regular gifts are accepted
     *
     * @var boolean
     */
    protected ?bool $limited_gifts = null;

    /**
     * True, if unique gifts or gifts that can be upgraded to unique for free are accepted
     *
     * @var boolean
     */
    protected ?bool $unique_gifts = null;

    /**
     * True, if a Telegram Premium subscription is accepted
     *
     * @var boolean
     */
    protected ?bool $premium_subscription = null;

    /**
     * True, if transfers of unique gifts from channels are accepted
     *
     * @var boolean
     */
    protected ?bool $gifts_from_channels = null;

    /**
     * @return boolean
     */
    public function isUnlimitedGifts(): ?bool
    {
        return $this->unlimited_gifts;
    }

    /**
     * @param boolean $unlimited_gifts
     *
     * @return $this
     */
    public function setUnlimitedGifts(?bool $unlimited_gifts): static
    {
        $this->unlimited_gifts = $unlimited_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isLimitedGifts(): ?bool
    {
        return $this->limited_gifts;
    }

    /**
     * @param boolean $limited_gifts
     *
     * @return $this
     */
    public function setLimitedGifts(?bool $limited_gifts): static
    {
        $this->limited_gifts = $limited_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isUniqueGifts(): ?bool
    {
        return $this->unique_gifts;
    }

    /**
     * @param boolean $unique_gifts
     *
     * @return $this
     */
    public function setUniqueGifts(?bool $unique_gifts): static
    {
        $this->unique_gifts = $unique_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPremiumSubscription(): ?bool
    {
        return $this->premium_subscription;
    }

    /**
     * @param boolean $premium_subscription
     *
     * @return $this
     */
    public function setPremiumSubscription(?bool $premium_subscription): static
    {
        $this->premium_subscription = $premium_subscription;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isGiftsFromChannels(): ?bool
    {
        return $this->gifts_from_channels;
    }

    /**
     * @param boolean $gifts_from_channels
     *
     * @return $this
     */
    public function setGiftsFromChannels(?bool $gifts_from_channels): static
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
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('unlimited_gifts');
        $this->checkVarAndSet('limited_gifts');
        $this->checkVarAndSet('unique_gifts');
        $this->checkVarAndSet('premium_subscription');
        $this->checkVarAndSet('gifts_from_channels');
    }
}
