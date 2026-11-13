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
    protected $chats;

    /**
     * Point in time (Unix timestamp) when winners of the giveaway will be selected
     *
     * @var integer
     */
    protected $winners_selection_date;

    /**
     * The number of users which are supposed to be selected as winners of the giveaway
     *
     * @var integer
     */
    protected $winner_count;

    /**
     * Optional. True, if only users who join the chats after the giveaway started should be eligible to win
     *
     * @var boolean
     */
    protected $only_new_members;

    /**
     * Optional. True, if the list of giveaway winners will be visible to everyone
     *
     * @var boolean
     */
    protected $has_public_winners;

    /**
     * Optional. Description of additional giveaway prize
     *
     * @var string
     */
    protected $prize_description;

    /**
     * Optional. A list of two-letter ISO 3166-1 alpha-2 country codes indicating the countries from which eligible
     * users for the giveaway must come. If empty, then all users can participate in the giveaway. Users with a phone
     * number that was bought on Fragment can always participate in giveaways.
     *
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @var string[]
     */
    protected $country_codes;

    /**
     * Optional. The number of Telegram Stars to be split between giveaway winners; for Telegram Star giveaways only
     *
     * @var integer
     */
    protected $prize_star_count;

    /**
     * Optional. The number of months the Telegram Premium subscription won from the giveaway will be active for; for
     * Telegram Premium giveaways only
     *
     * @var integer
     */
    protected $premium_subscription_month_count;

    /**
     * @return Chat[]
     */
    public function getChats()
    {
        return $this->chats;
    }

    /**
     * @param Chat[] $chats
     *
     * @return $this
     */
    public function setChats($chats)
    {
        $this->chats = $chats;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWinnersSelectionDate()
    {
        return $this->winners_selection_date;
    }

    /**
     * @param integer $winners_selection_date
     *
     * @return $this
     */
    public function setWinnersSelectionDate($winners_selection_date)
    {
        $this->winners_selection_date = $winners_selection_date;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWinnerCount()
    {
        return $this->winner_count;
    }

    /**
     * @param integer $winner_count
     *
     * @return $this
     */
    public function setWinnerCount($winner_count)
    {
        $this->winner_count = $winner_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOnlyNewMembers()
    {
        return $this->only_new_members;
    }

    /**
     * @param boolean $only_new_members
     *
     * @return $this
     */
    public function setOnlyNewMembers($only_new_members)
    {
        $this->only_new_members = $only_new_members;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasPublicWinners()
    {
        return $this->has_public_winners;
    }

    /**
     * @param boolean $has_public_winners
     *
     * @return $this
     */
    public function setHasPublicWinners($has_public_winners)
    {
        $this->has_public_winners = $has_public_winners;

        return $this;
    }

    /**
     * @return string
     */
    public function getPrizeDescription()
    {
        return $this->prize_description;
    }

    /**
     * @param string $prize_description
     *
     * @return $this
     */
    public function setPrizeDescription($prize_description)
    {
        $this->prize_description = $prize_description;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getCountryCodes()
    {
        return $this->country_codes;
    }

    /**
     * @param string[] $country_codes
     *
     * @return $this
     */
    public function setCountryCodes($country_codes)
    {
        $this->country_codes = $country_codes;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPrizeStarCount()
    {
        return $this->prize_star_count;
    }

    /**
     * @param integer $prize_star_count
     *
     * @return $this
     */
    public function setPrizeStarCount($prize_star_count)
    {
        $this->prize_star_count = $prize_star_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPremiumSubscriptionMonthCount()
    {
        return $this->premium_subscription_month_count;
    }

    /**
     * @param integer $premium_subscription_month_count
     *
     * @return $this
     */
    public function setPremiumSubscriptionMonthCount($premium_subscription_month_count)
    {
        $this->premium_subscription_month_count = $premium_subscription_month_count;

        return $this;
    }

    /**
     * Alias of isHasPublicWinners()
     *
     * @return boolean
     */
    public function hasPublicWinners()
    {
        return $this->has_public_winners;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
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
