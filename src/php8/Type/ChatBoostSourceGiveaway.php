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
 * The boost was obtained by the creation of a Telegram Premium or a Telegram Star giveaway. This boosts the chat 4
 * times for the duration of the corresponding Telegram Premium subscription for Telegram Premium giveaways and
 * prize_star_count / 500 times for one year for Telegram Star giveaways.
 *
 * @see     https://core.telegram.org/bots/api#chatboostsourcegiveaway
 *
 * @package Telegram\Type
 */
class ChatBoostSourceGiveaway extends ChatBoostSource
{
    /**
     * Source of the boost, always “giveaway”
     *
     * @var string
     */
    protected ?string $source = self::SOURCE_GIVEAWAY;

    /**
     * Identifier of a message in the chat with the giveaway; the message could have been deleted already. May be 0 if
     * the message isn't sent yet.
     *
     * @var integer
     */
    protected ?int $giveaway_message_id = null;

    /**
     * Optional. User that won the prize in the giveaway if any; for Telegram Premium giveaways only
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Optional. The number of Telegram Stars to be split between giveaway winners; for Telegram Star giveaways only
     *
     * @var integer
     */
    protected ?int $prize_star_count = null;

    /**
     * Optional. True, if the giveaway was completed, but there was no user to win the prize
     *
     * @var boolean
     */
    protected ?bool $is_unclaimed = null;

    /**
     * @return integer
     */
    public function getGiveawayMessageId(): ?int
    {
        return $this->giveaway_message_id;
    }

    /**
     * @param integer $giveaway_message_id
     *
     * @return $this
     */
    public function setGiveawayMessageId(?int $giveaway_message_id): static
    {
        $this->giveaway_message_id = $giveaway_message_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPrizeStarCount(): ?int
    {
        return $this->prize_star_count;
    }

    /**
     * @param integer $prize_star_count
     *
     * @return $this
     */
    public function setPrizeStarCount(?int $prize_star_count): static
    {
        $this->prize_star_count = $prize_star_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsUnclaimed(): ?bool
    {
        return $this->is_unclaimed;
    }

    /**
     * @param boolean $is_unclaimed
     *
     * @return $this
     */
    public function setIsUnclaimed(?bool $is_unclaimed): static
    {
        $this->is_unclaimed = $is_unclaimed;

        return $this;
    }

    /**
     * Alias of isIsUnclaimed()
     *
     * @return boolean
     */
    public function isUnclaimed(): ?bool
    {
        return $this->is_unclaimed;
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
        //$this->checkVarAndSet('source');
        $this->checkVarAndSet('giveaway_message_id');

        $this->checkVarAndSet('user', true, User::class);
        $this->checkVarAndSet('prize_star_count', true);
        $this->checkVarAndSet('is_unclaimed', true);
    }
}
