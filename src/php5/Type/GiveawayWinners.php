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
 * This object represents a message about the completion of a giveaway with public winners.
 *
 * @see     https://core.telegram.org/bots/api#giveawaywinners
 *
 * @package Telegram\Type
 */
class GiveawayWinners extends Generic
{
    /**
     * The chat that created the giveaway
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Identifier of the message with the giveaway in the chat
     *
     * @var integer
     */
    protected $giveaway_message_id;

    /**
     * Point in time (Unix timestamp) when winners of the giveaway were selected
     *
     * @var integer
     */
    protected $winners_selection_date;

    /**
     * Total number of winners in the giveaway
     *
     * @var integer
     */
    protected $winner_count;

    /**
     * List of up to 100 winners of the giveaway
     *
     * @var User[]
     */
    protected $winners;

    /**
     * Optional. The number of other chats the user had to join in order to be eligible for the giveaway
     *
     * @var integer
     */
    protected $additional_chat_count;

    /**
     * Optional. The number of Telegram Stars that were split between giveaway winners; for Telegram Star giveaways only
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
     * Optional. Number of undistributed prizes
     *
     * @var integer
     */
    protected $unclaimed_prize_count;

    /**
     * Optional. True, if only users who had joined the chats after the giveaway started were eligible to win
     *
     * @var boolean
     */
    protected $only_new_members;

    /**
     * Optional. True, if the giveaway was canceled because the payment for it was refunded
     *
     * @var boolean
     */
    protected $was_refunded;

    /**
     * Optional. Description of additional giveaway prize
     *
     * @var string
     */
    protected $prize_description;

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat($chat)
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getGiveawayMessageId()
    {
        return $this->giveaway_message_id;
    }

    /**
     * @param integer $giveaway_message_id
     *
     * @return $this
     */
    public function setGiveawayMessageId($giveaway_message_id)
    {
        $this->giveaway_message_id = $giveaway_message_id;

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
     * @return User[]
     */
    public function getWinners()
    {
        return $this->winners;
    }

    /**
     * @param User[] $winners
     *
     * @return $this
     */
    public function setWinners($winners)
    {
        $this->winners = $winners;

        return $this;
    }

    /**
     * @return integer
     */
    public function getAdditionalChatCount()
    {
        return $this->additional_chat_count;
    }

    /**
     * @param integer $additional_chat_count
     *
     * @return $this
     */
    public function setAdditionalChatCount($additional_chat_count)
    {
        $this->additional_chat_count = $additional_chat_count;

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
     * @return integer
     */
    public function getUnclaimedPrizeCount()
    {
        return $this->unclaimed_prize_count;
    }

    /**
     * @param integer $unclaimed_prize_count
     *
     * @return $this
     */
    public function setUnclaimedPrizeCount($unclaimed_prize_count)
    {
        $this->unclaimed_prize_count = $unclaimed_prize_count;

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
    public function isWasRefunded()
    {
        return $this->was_refunded;
    }

    /**
     * @param boolean $was_refunded
     *
     * @return $this
     */
    public function setWasRefunded($was_refunded)
    {
        $this->was_refunded = $was_refunded;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('chat', false, Chat::class);
        $this->checkVarAndSet('giveaway_message_id');
        $this->checkVarAndSet('winners_selection_date');
        $this->checkVarAndSet('winner_count');
        $this->checkVarArrayAndSet('winners', false, User::class);

        $this->checkVarAndSet('additional_chat_count', true);
        $this->checkVarAndSet('prize_star_count', true);
        $this->checkVarAndSet('premium_subscription_month_count', true);
        $this->checkVarAndSet('unclaimed_prize_count', true);
        $this->checkVarAndSet('only_new_members', true);
        $this->checkVarAndSet('was_refunded', true);
        $this->checkVarAndSet('prize_description', true);
    }
}
