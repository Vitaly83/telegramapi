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
 * Describes a service message about a unique gift that was sent or received.
 *
 * @see     https://core.telegram.org/bots/api#uniquegiftinfo
 *
 * @package Telegram\Type
 */
class UniqueGiftInfo extends Generic
{
    const string ORIGIN_UPGRADE        = 'upgrade';
    const string ORIGIN_TRANSFER       = 'transfer';
    const string ORIGIN_RESALE         = 'resale';
    const string ORIGIN_GIFTED_UPGRADE = 'gifted_upgrade';
    const string ORIGIN_OFFER          = 'offer';

    const string LAST_RESALE_CURRENCY_XTR = 'XTR';
    const string LAST_RESALE_CURRENCY_TON = 'TON';

    /**
     * Information about the gift
     *
     * @var UniqueGift
     */
    protected ?UniqueGift $gift = null;

    /**
     * Origin of the gift. Currently, either “upgrade” for gifts upgraded from regular gifts, “transfer” for gifts
     * transferred from other users or channels, “resale” for gifts bought from other users, “gifted_upgrade” for
     * upgrades purchased after the gift was sent, or “offer” for gifts bought or sold through gift purchase offers.
     *
     * @var string
     */
    protected ?string $origin = null;

    /**
     * Optional. Text of the message that was added to the gift
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Special entities that appear in the text
     *
     * @var MessageEntity[]
     */
    protected ?array $entities = null;

    /**
     * Optional. True, if the sender and gift text are shown only to the gift receiver; otherwise, everyone will be able
     * to see them
     *
     * @var boolean
     */
    protected ?bool $is_private = null;

    /**
     * Optional. For gifts bought from other users, the currency in which the payment for the gift was done. Currently,
     * one of “XTR” for Telegram Stars or “TON” for TON grams.
     *
     * @var string
     */
    protected ?string $last_resale_currency = null;

    /**
     * Optional. For gifts bought from other users, the price paid for the gift in either Telegram Stars or nanograms
     *
     * @var integer
     */
    protected ?int $last_resale_amount = null;

    /**
     * Optional. Unique identifier of the received gift for the bot; only present for gifts received on behalf of
     * business accounts
     *
     * @var string
     */
    protected ?string $owned_gift_id = null;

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
    public function getOrigin(): ?string
    {
        return $this->origin;
    }

    /**
     * @param string $origin
     *
     * @return $this
     */
    public function setOrigin(?string $origin): static
    {
        $this->origin = $origin;

        return $this;
    }

    /**
     * @return string
     */
    public function getText(): ?string
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getEntities(): ?array
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[] $entities
     *
     * @return $this
     */
    public function setEntities(?array $entities): static
    {
        $this->entities = $entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPrivate(): ?bool
    {
        return $this->is_private;
    }

    /**
     * @param boolean $is_private
     *
     * @return $this
     */
    public function setIsPrivate(?bool $is_private): static
    {
        $this->is_private = $is_private;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastResaleCurrency(): ?string
    {
        return $this->last_resale_currency;
    }

    /**
     * @param string $last_resale_currency
     *
     * @return $this
     */
    public function setLastResaleCurrency(?string $last_resale_currency): static
    {
        $this->last_resale_currency = $last_resale_currency;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLastResaleAmount(): ?int
    {
        return $this->last_resale_amount;
    }

    /**
     * @param integer $last_resale_amount
     *
     * @return $this
     */
    public function setLastResaleAmount(?int $last_resale_amount): static
    {
        $this->last_resale_amount = $last_resale_amount;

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
     * Alias of isIsPrivate()
     *
     * @return boolean
     */
    public function isPrivate(): ?bool
    {
        return $this->is_private;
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
        $this->checkVarAndSet('gift', false, UniqueGift::class);
        $this->checkVarAndSet('origin');

        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarAndSet('is_private', true);
        $this->checkVarAndSet('last_resale_currency', true);
        $this->checkVarAndSet('last_resale_amount', true);
        $this->checkVarAndSet('owned_gift_id', true);
        $this->checkVarAndSet('transfer_star_count', true);
        $this->checkVarAndSet('next_transfer_date', true);
    }
}
