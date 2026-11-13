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
 * This object represents a service message about the completion of a giveaway without public winners.
 *
 * @see     https://core.telegram.org/bots/api#giveawaycompleted
 *
 * @package Telegram\Type
 */
class GiveawayCompleted extends Generic
{
    /**
     * Number of winners in the giveaway
     *
     * @var integer
     */
    protected ?int $winner_count = null;

    /**
     * Optional. Number of undistributed prizes
     *
     * @var integer
     */
    protected ?int $unclaimed_prize_count = null;

    /**
     * Optional. Message with the giveaway that was completed, if it wasn't deleted
     *
     * @var Message
     */
    protected ?Message $giveaway_message = null;

    /**
     * Optional. True, if the giveaway is a Telegram Star giveaway. Otherwise, currently, the giveaway is a Telegram
     * Premium giveaway.
     *
     * @var boolean
     */
    protected ?bool $is_star_giveaway = null;

    /**
     * @return integer
     */
    public function getWinnerCount(): ?int
    {
        return $this->winner_count;
    }

    /**
     * @param integer $winner_count
     *
     * @return $this
     */
    public function setWinnerCount(?int $winner_count): static
    {
        $this->winner_count = $winner_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUnclaimedPrizeCount(): ?int
    {
        return $this->unclaimed_prize_count;
    }

    /**
     * @param integer $unclaimed_prize_count
     *
     * @return $this
     */
    public function setUnclaimedPrizeCount(?int $unclaimed_prize_count): static
    {
        $this->unclaimed_prize_count = $unclaimed_prize_count;

        return $this;
    }

    /**
     * @return Message
     */
    public function getGiveawayMessage(): ?Message
    {
        return $this->giveaway_message;
    }

    /**
     * @param Message $giveaway_message
     *
     * @return $this
     */
    public function setGiveawayMessage(?Message $giveaway_message): static
    {
        $this->giveaway_message = $giveaway_message;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsStarGiveaway(): ?bool
    {
        return $this->is_star_giveaway;
    }

    /**
     * @param boolean $is_star_giveaway
     *
     * @return $this
     */
    public function setIsStarGiveaway(?bool $is_star_giveaway): static
    {
        $this->is_star_giveaway = $is_star_giveaway;

        return $this;
    }

    /**
     * Alias of isIsStarGiveaway()
     *
     * @return boolean
     */
    public function isStarGiveaway(): ?bool
    {
        return $this->is_star_giveaway;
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
        $this->checkVarAndSet('winner_count');

        $this->checkVarAndSet('unclaimed_prize_count', true);
        $this->checkVarAndSet('giveaway_message', true, Message::class);
        $this->checkVarAndSet('is_star_giveaway', true);
    }
}
