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
 * Describes a service message about a regular gift that was sent or received.
 *
 * @see     https://core.telegram.org/bots/api#giftinfo
 *
 * @package Telegram\Type
 */
class GiftInfo extends Generic
{
    /**
     * Information about the gift
     *
     * @var Gift
     */
    protected ?Gift $gift = null;

    /**
     * Optional. Unique identifier of the received gift for the bot; only present for gifts received on behalf of
     * business accounts
     *
     * @var string
     */
    protected ?string $owned_gift_id = null;

    /**
     * Optional. Number of Telegram Stars that can be claimed by the receiver by converting the gift; omitted if
     * conversion to Telegram Stars is impossible
     *
     * @var integer
     */
    protected ?int $convert_star_count = null;

    /**
     * Optional. Number of Telegram Stars that were prepaid for the ability to upgrade the gift
     *
     * @var integer
     */
    protected ?int $prepaid_upgrade_star_count = null;

    /**
     * Optional. True, if the gift's upgrade was purchased after the gift was sent
     *
     * @var boolean
     */
    protected ?bool $is_upgrade_separate = null;

    /**
     * Optional. True, if the gift can be upgraded to a unique gift
     *
     * @var boolean
     */
    protected ?bool $can_be_upgraded = null;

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
     * Optional. Unique number reserved for this gift when upgraded. See the number field in UniqueGift.
     *
     * @var integer
     */
    protected ?int $unique_gift_number = null;

    /**
     * @return Gift
     */
    public function getGift(): ?Gift
    {
        return $this->gift;
    }

    /**
     * @param Gift $gift
     *
     * @return $this
     */
    public function setGift(?Gift $gift): static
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
     * @return integer
     */
    public function getConvertStarCount(): ?int
    {
        return $this->convert_star_count;
    }

    /**
     * @param integer $convert_star_count
     *
     * @return $this
     */
    public function setConvertStarCount(?int $convert_star_count): static
    {
        $this->convert_star_count = $convert_star_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPrepaidUpgradeStarCount(): ?int
    {
        return $this->prepaid_upgrade_star_count;
    }

    /**
     * @param integer $prepaid_upgrade_star_count
     *
     * @return $this
     */
    public function setPrepaidUpgradeStarCount(?int $prepaid_upgrade_star_count): static
    {
        $this->prepaid_upgrade_star_count = $prepaid_upgrade_star_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsUpgradeSeparate(): ?bool
    {
        return $this->is_upgrade_separate;
    }

    /**
     * @param boolean $is_upgrade_separate
     *
     * @return $this
     */
    public function setIsUpgradeSeparate(?bool $is_upgrade_separate): static
    {
        $this->is_upgrade_separate = $is_upgrade_separate;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanBeUpgraded(): ?bool
    {
        return $this->can_be_upgraded;
    }

    /**
     * @param boolean $can_be_upgraded
     *
     * @return $this
     */
    public function setCanBeUpgraded(?bool $can_be_upgraded): static
    {
        $this->can_be_upgraded = $can_be_upgraded;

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
     * @return integer
     */
    public function getUniqueGiftNumber(): ?int
    {
        return $this->unique_gift_number;
    }

    /**
     * @param integer $unique_gift_number
     *
     * @return $this
     */
    public function setUniqueGiftNumber(?int $unique_gift_number): static
    {
        $this->unique_gift_number = $unique_gift_number;

        return $this;
    }

    /**
     * Alias of isIsUpgradeSeparate()
     *
     * @return boolean
     */
    public function isUpgradeSeparate(): ?bool
    {
        return $this->is_upgrade_separate;
    }

    /**
     * Alias of isCanBeUpgraded()
     *
     * @return boolean
     */
    public function canBeUpgraded(): ?bool
    {
        return $this->can_be_upgraded;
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
        $this->checkVarAndSet('gift', false, Gift::class);

        $this->checkVarAndSet('owned_gift_id', true);
        $this->checkVarAndSet('convert_star_count', true);
        $this->checkVarAndSet('prepaid_upgrade_star_count', true);
        $this->checkVarAndSet('is_upgrade_separate', true);
        $this->checkVarAndSet('can_be_upgraded', true);
        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarAndSet('is_private', true);
        $this->checkVarAndSet('unique_gift_number', true);
    }
}
