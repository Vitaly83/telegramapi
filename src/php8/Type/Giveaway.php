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
 * This object represents a message about a scheduled giveaway.
 *
 * @see     https://core.telegram.org/bots/api#giveaway
 *
 * @package Telegram\Type
 */
class Giveaway extends Generic
{
    /**
     * The list of chats which the user must join to participate in the giveaway
     *
     * @var Chat[]
     */
    protected ?array $chats = null;

    /**
     * Point in time (Unix timestamp) when winners of the giveaway will be selected
     *
     * @var integer
     */
    protected ?int $winners_selection_date = null;

    /**
     * The number of users which are supposed to be selected as winners of the giveaway
     *
     * @var integer
     */
    protected ?int $winner_count = null;

    /**
     * Optional. True, if only users who join the chats after the giveaway started should be eligible to win
     *
     * @var boolean
     */
    protected ?bool $only_new_members = null;

    /**
     * Optional. True, if the list of giveaway winners will be visible to everyone
     *
     * @var boolean
     */
    protected ?bool $has_public_winners = null;

    /**
     * Optional. Description of additional giveaway prize
     *
     * @var string
     */
    protected ?string $prize_description = null;

    /**
     * Optional. A list of two-letter ISO 3166-1 alpha-2 country codes indicating the countries from which eligible
     * users for the giveaway must come. If empty, then all users can participate in the giveaway. Users with a phone
     * number that was bought on Fragment can always participate in giveaways.
     *
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @var string[]
     */
    protected ?array $country_codes = null;

    /**
     * Optional. The number of Telegram Stars to be split between giveaway winners; for Telegram Star giveaways only
     *
     * @var integer
     */
    protected ?int $prize_star_count = null;

    /**
     * Optional. The number of months the Telegram Premium subscription won from the giveaway will be active for; for
     * Telegram Premium giveaways only
     *
     * @var integer
     */
    protected ?int $premium_subscription_month_count = null;

    /**
     * @return Chat[]
     */
    public function getChats(): ?array
    {
        return $this->chats;
    }

    /**
     * @param Chat[] $chats
     *
     * @return $this
     */
    public function setChats(?array $chats): static
    {
        $this->chats = $chats;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWinnersSelectionDate(): ?int
    {
        return $this->winners_selection_date;
    }

    /**
     * @param integer $winners_selection_date
     *
     * @return $this
     */
    public function setWinnersSelectionDate(?int $winners_selection_date): static
    {
        $this->winners_selection_date = $winners_selection_date;

        return $this;
    }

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
     * @return boolean
     */
    public function isOnlyNewMembers(): ?bool
    {
        return $this->only_new_members;
    }

    /**
     * @param boolean $only_new_members
     *
     * @return $this
     */
    public function setOnlyNewMembers(?bool $only_new_members): static
    {
        $this->only_new_members = $only_new_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasPublicWinners(): ?bool
    {
        return $this->has_public_winners;
    }

    /**
     * @param boolean $has_public_winners
     *
     * @return $this
     */
    public function setHasPublicWinners(?bool $has_public_winners): static
    {
        $this->has_public_winners = $has_public_winners;

        return $this;
    }

    /**
     * @return string
     */
    public function getPrizeDescription(): ?string
    {
        return $this->prize_description;
    }

    /**
     * @param string $prize_description
     *
     * @return $this
     */
    public function setPrizeDescription(?string $prize_description): static
    {
        $this->prize_description = $prize_description;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getCountryCodes(): ?array
    {
        return $this->country_codes;
    }

    /**
     * @param string[] $country_codes
     *
     * @return $this
     */
    public function setCountryCodes(?array $country_codes): static
    {
        $this->country_codes = $country_codes;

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
     * @return integer
     */
    public function getPremiumSubscriptionMonthCount(): ?int
    {
        return $this->premium_subscription_month_count;
    }

    /**
     * @param integer $premium_subscription_month_count
     *
     * @return $this
     */
    public function setPremiumSubscriptionMonthCount(?int $premium_subscription_month_count): static
    {
        $this->premium_subscription_month_count = $premium_subscription_month_count;

        return $this;
    }

    /**
     * Alias of isHasPublicWinners()
     *
     * @return boolean
     */
    public function hasPublicWinners(): ?bool
    {
        return $this->has_public_winners;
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
        $this->checkVarArrayAndSet('chats', false, Chat::class);
        $this->checkVarAndSet('winners_selection_date');
        $this->checkVarAndSet('winner_count');

        $this->checkVarAndSet('only_new_members', true);
        $this->checkVarAndSet('has_public_winners', true);
        $this->checkVarAndSet('prize_description', true);
        $this->checkVarAndSet('country_codes', true);
        $this->checkVarAndSet('prize_star_count', true);
        $this->checkVarAndSet('premium_subscription_month_count', true);
    }
}
