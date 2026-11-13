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
 * Represents an invite link for a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatinvitelink
 *
 * @package Telegram\Type
 */
class ChatInviteLink extends Generic
{
    /**
     * The invite link. If the link was created by another chat administrator, then the second part of the link will be
     * replaced with “…”.
     *
     * @var string
     */
    protected $invite_link;

    /**
     * Creator of the link
     *
     * @var User
     */
    protected $creator;

    /**
     * True, if users joining the chat via the link need to be approved by chat administrators
     *
     * @var boolean
     */
    protected $creates_join_request;

    /**
     * True, if the link is primary
     *
     * @var boolean
     */
    protected $is_primary;

    /**
     * True, if the link is revoked
     *
     * @var boolean
     */
    protected $is_revoked;

    /**
     * Optional. Invite link name
     *
     * @var string
     */
    protected $name;

    /**
     * Optional. Point in time (Unix timestamp) when the link will expire or has been expired
     *
     * @var integer
     */
    protected $expire_date;

    /**
     * Optional. The maximum number of users that can be members of the chat simultaneously after joining the chat via
     * this invite link; 1-99999
     *
     * @var integer
     */
    protected $member_limit;

    /**
     * Optional. Number of pending join requests created using this link
     *
     * @var integer
     */
    protected $pending_join_request_count;

    /**
     * Optional. The number of seconds the subscription will be active for before the next payment
     *
     * @var integer
     */
    protected $subscription_period;

    /**
     * Optional. The amount of Telegram Stars a user must pay initially and after each subsequent subscription period to
     * be a member of the chat using the link
     *
     * @var integer
     */
    protected $subscription_price;

    /**
     * @return string
     */
    public function getInviteLink()
    {
        return $this->invite_link;
    }

    /**
     * @param string $invite_link
     *
     * @return $this
     */
    public function setInviteLink($invite_link)
    {
        $this->invite_link = $invite_link;

        return $this;
    }

    /**
     * @return User
     */
    public function getCreator()
    {
        return $this->creator;
    }

    /**
     * @param User $creator
     *
     * @return $this
     */
    public function setCreator($creator)
    {
        $this->creator = $creator;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCreatesJoinRequest()
    {
        return $this->creates_join_request;
    }

    /**
     * @param boolean $creates_join_request
     *
     * @return $this
     */
    public function setCreatesJoinRequest($creates_join_request)
    {
        $this->creates_join_request = $creates_join_request;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPrimary()
    {
        return $this->is_primary;
    }

    /**
     * @param boolean $is_primary
     *
     * @return $this
     */
    public function setIsPrimary($is_primary)
    {
        $this->is_primary = $is_primary;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsRevoked()
    {
        return $this->is_revoked;
    }

    /**
     * @param boolean $is_revoked
     *
     * @return $this
     */
    public function setIsRevoked($is_revoked)
    {
        $this->is_revoked = $is_revoked;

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
    public function getExpireDate()
    {
        return $this->expire_date;
    }

    /**
     * @param integer $expire_date
     *
     * @return $this
     */
    public function setExpireDate($expire_date)
    {
        $this->expire_date = $expire_date;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMemberLimit()
    {
        return $this->member_limit;
    }

    /**
     * @param integer $member_limit
     *
     * @return $this
     */
    public function setMemberLimit($member_limit)
    {
        $this->member_limit = $member_limit;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPendingJoinRequestCount()
    {
        return $this->pending_join_request_count;
    }

    /**
     * @param integer $pending_join_request_count
     *
     * @return $this
     */
    public function setPendingJoinRequestCount($pending_join_request_count)
    {
        $this->pending_join_request_count = $pending_join_request_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSubscriptionPeriod()
    {
        return $this->subscription_period;
    }

    /**
     * @param integer $subscription_period
     *
     * @return $this
     */
    public function setSubscriptionPeriod($subscription_period)
    {
        $this->subscription_period = $subscription_period;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSubscriptionPrice()
    {
        return $this->subscription_price;
    }

    /**
     * @param integer $subscription_price
     *
     * @return $this
     */
    public function setSubscriptionPrice($subscription_price)
    {
        $this->subscription_price = $subscription_price;

        return $this;
    }

    /**
     * Alias of isIsPrimary()
     *
     * @return boolean
     */
    public function isPrimary()
    {
        return $this->is_primary;
    }

    /**
     * Alias of isIsRevoked()
     *
     * @return boolean
     */
    public function isRevoked()
    {
        return $this->is_revoked;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('invite_link');
        $this->checkVarAndSet('creator', false, User::class);
        $this->checkVarAndSet('creates_join_request');
        $this->checkVarAndSet('is_primary');
        $this->checkVarAndSet('is_revoked');

        $this->checkVarAndSet('name', true);
        $this->checkVarAndSet('expire_date', true);
        $this->checkVarAndSet('member_limit', true);
        $this->checkVarAndSet('pending_join_request_count', true);
        $this->checkVarAndSet('subscription_period', true);
        $this->checkVarAndSet('subscription_price', true);
    }
}
