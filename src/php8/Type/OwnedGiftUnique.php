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
 * Describes a unique gift received and owned by a user or a chat.
 *
 * @see     https://core.telegram.org/bots/api#ownedgiftunique
 *
 * @package Telegram\Type
 */
class OwnedGiftUnique extends OwnedGift
{
    /**
     * Type of the gift, always “unique”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_UNIQUE;

    /**
     * Information about the unique gift
     *
     * @var UniqueGift
     */
    protected ?UniqueGift $gift = null;

    /**
     * Optional. Unique identifier of the received gift for the bot; for gifts received on behalf of business accounts
     * only
     *
     * @var string
     */
    protected ?string $owned_gift_id = null;

    /**
     * Optional. Sender of the gift if it is a known user
     *
     * @var User
     */
    protected ?User $sender_user = null;

    /**
     * Date the gift was sent in Unix time
     *
     * @var integer
     */
    protected ?int $send_date = null;

    /**
     * Optional. True, if the gift is displayed on the account's profile page; for gifts received on behalf of business
     * accounts only
     *
     * @var boolean
     */
    protected ?bool $is_saved = null;

    /**
     * Optional. True, if the gift can be transferred to another owner; for gifts received on behalf of business
     * accounts only
     *
     * @var boolean
     */
    protected ?bool $can_be_transferred = null;

    /**
     * Optional. Number of Telegram Stars that must be paid to transfer the gift; omitted if the bot cannot transfer the
     * gift
     *
     * @var integer
     */
    protected ?int $transfer_star_count = null;

    /**
     * Optional. Point in time (Unix timestamp) when the gift can be transferred. If it is in the past, then the gift
     * can be transferred now.
     *
     * @var integer
     */
    protected ?int $next_transfer_date = null;

    /**
     * @return UniqueGift
     */
    public function getGift(): ?UniqueGift
    {
        return $this->gift;
    }

    /**
     * @param UniqueGift $gift
     *
     * @return $this
     */
    public function setGift(?UniqueGift $gift): static
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return string
     */
    public function getOwnedGiftId(): ?string
    {
        return $this->owned_gift_id;
    }

    /**
     * @param string $owned_gift_id
     *
     * @return $this
     */
    public function setOwnedGiftId(?string $owned_gift_id): static
    {
        $this->owned_gift_id = $owned_gift_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getSenderUser(): ?User
    {
        return $this->sender_user;
    }

    /**
     * @param User $sender_user
     *
     * @return $this
     */
    public function setSenderUser(?User $sender_user): static
    {
        $this->sender_user = $sender_user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSendDate(): ?int
    {
        return $this->send_date;
    }

    /**
     * @param integer $send_date
     *
     * @return $this
     */
    public function setSendDate(?int $send_date): static
    {
        $this->send_date = $send_date;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsSaved(): ?bool
    {
        return $this->is_saved;
    }

    /**
     * @param boolean $is_saved
     *
     * @return $this
     */
    public function setIsSaved(?bool $is_saved): static
    {
        $this->is_saved = $is_saved;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanBeTransferred(): ?bool
    {
        return $this->can_be_transferred;
    }

    /**
     * @param boolean $can_be_transferred
     *
     * @return $this
     */
    public function setCanBeTransferred(?bool $can_be_transferred): static
    {
        $this->can_be_transferred = $can_be_transferred;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTransferStarCount(): ?int
    {
        return $this->transfer_star_count;
    }

    /**
     * @param integer $transfer_star_count
     *
     * @return $this
     */
    public function setTransferStarCount(?int $transfer_star_count): static
    {
        $this->transfer_star_count = $transfer_star_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getNextTransferDate(): ?int
    {
        return $this->next_transfer_date;
    }

    /**
     * @param integer $next_transfer_date
     *
     * @return $this
     */
    public function setNextTransferDate(?int $next_transfer_date): static
    {
        $this->next_transfer_date = $next_transfer_date;

        return $this;
    }

    /**
     * Alias of isIsSaved()
     *
     * @return boolean
     */
    public function isSaved(): ?bool
    {
        return $this->is_saved;
    }

    /**
     * Alias of isCanBeTransferred()
     *
     * @return boolean
     */
    public function canBeTransferred(): ?bool
    {
        return $this->can_be_transferred;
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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('gift', false, UniqueGift::class);
        $this->checkVarAndSet('send_date');

        $this->checkVarAndSet('owned_gift_id', true);
        $this->checkVarAndSet('sender_user', true, User::class);
        $this->checkVarAndSet('is_saved', true);
        $this->checkVarAndSet('can_be_transferred', true);
        $this->checkVarAndSet('transfer_star_count', true);
        $this->checkVarAndSet('next_transfer_date', true);
    }
}
