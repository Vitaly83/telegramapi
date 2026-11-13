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
 * Describes a regular gift owned by a user or a chat.
 *
 * @see     https://core.telegram.org/bots/api#ownedgiftregular
 *
 * @package Telegram\Type
 */
class OwnedGiftRegular extends OwnedGift
{
    /**
     * Type of the gift, always “regular”
     *
     * @var string
     */
    protected $type = self::TYPE_REGULAR;

    /**
     * Information about the regular gift
     *
     * @var Gift
     */
    protected $gift;

    /**
     * Optional. Unique identifier of the gift for the bot; for gifts received on behalf of business accounts only
     *
     * @var string
     */
    protected $owned_gift_id;

    /**
     * Optional. Sender of the gift if it is a known user
     *
     * @var User
     */
    protected $sender_user;

    /**
     * Date the gift was sent in Unix time
     *
     * @var integer
     */
    protected $send_date;

    /**
     * Optional. Text of the message that was added to the gift
     *
     * @var string
     */
    protected $text;

    /**
     * Optional. Special entities that appear in the text
     *
     * @var MessageEntity[]
     */
    protected $entities;

    /**
     * Optional. True, if the sender and gift text are shown only to the gift receiver; otherwise, everyone will be able
     * to see them
     *
     * @var boolean
     */
    protected $is_private;

    /**
     * Optional. True, if the gift is displayed on the account's profile page; for gifts received on behalf of business
     * accounts only
     *
     * @var boolean
     */
    protected $is_saved;

    /**
     * Optional. True, if the gift can be upgraded to a unique gift; for gifts received on behalf of business accounts
     * only
     *
     * @var boolean
     */
    protected $can_be_upgraded;

    /**
     * Optional. True, if the gift was refunded and isn't available anymore
     *
     * @var boolean
     */
    protected $was_refunded;

    /**
     * Optional. Number of Telegram Stars that can be claimed by the receiver instead of the gift; omitted if the gift
     * cannot be converted to Telegram Stars; for gifts received on behalf of business accounts only
     *
     * @var integer
     */
    protected $convert_star_count;

    /**
     * Optional. Number of Telegram Stars that were paid for the ability to upgrade the gift
     *
     * @var integer
     */
    protected $prepaid_upgrade_star_count;

    /**
     * Optional. True, if the gift's upgrade was purchased after the gift was sent; for gifts received on behalf of
     * business accounts only
     *
     * @var boolean
     */
    protected $is_upgrade_separate;

    /**
     * Optional. Unique number reserved for this gift when upgraded. See the number field in UniqueGift.
     *
     * @var integer
     */
    protected $unique_gift_number;

    /**
     * @return Gift
     */
    public function getGift()
    {
        return $this->gift;
    }

    /**
     * @param Gift $gift
     *
     * @return $this
     */
    public function setGift($gift)
    {
        $this->gift = $gift;

        return $this;
    }

    /**
     * @return string
     */
    public function getOwnedGiftId()
    {
        return $this->owned_gift_id;
    }

    /**
     * @param string $owned_gift_id
     *
     * @return $this
     */
    public function setOwnedGiftId($owned_gift_id)
    {
        $this->owned_gift_id = $owned_gift_id;

        return $this;
    }

    /**
     * @return User
     */
    public function getSenderUser()
    {
        return $this->sender_user;
    }

    /**
     * @param User $sender_user
     *
     * @return $this
     */
    public function setSenderUser($sender_user)
    {
        $this->sender_user = $sender_user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getSendDate()
    {
        return $this->send_date;
    }

    /**
     * @param integer $send_date
     *
     * @return $this
     */
    public function setSendDate($send_date)
    {
        $this->send_date = $send_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText($text)
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getEntities()
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[] $entities
     *
     * @return $this
     */
    public function setEntities($entities)
    {
        $this->entities = $entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPrivate()
    {
        return $this->is_private;
    }

    /**
     * @param boolean $is_private
     *
     * @return $this
     */
    public function setIsPrivate($is_private)
    {
        $this->is_private = $is_private;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsSaved()
    {
        return $this->is_saved;
    }

    /**
     * @param boolean $is_saved
     *
     * @return $this
     */
    public function setIsSaved($is_saved)
    {
        $this->is_saved = $is_saved;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanBeUpgraded()
    {
        return $this->can_be_upgraded;
    }

    /**
     * @param boolean $can_be_upgraded
     *
     * @return $this
     */
    public function setCanBeUpgraded($can_be_upgraded)
    {
        $this->can_be_upgraded = $can_be_upgraded;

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
     * @return integer
     */
    public function getConvertStarCount()
    {
        return $this->convert_star_count;
    }

    /**
     * @param integer $convert_star_count
     *
     * @return $this
     */
    public function setConvertStarCount($convert_star_count)
    {
        $this->convert_star_count = $convert_star_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPrepaidUpgradeStarCount()
    {
        return $this->prepaid_upgrade_star_count;
    }

    /**
     * @param integer $prepaid_upgrade_star_count
     *
     * @return $this
     */
    public function setPrepaidUpgradeStarCount($prepaid_upgrade_star_count)
    {
        $this->prepaid_upgrade_star_count = $prepaid_upgrade_star_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsUpgradeSeparate()
    {
        return $this->is_upgrade_separate;
    }

    /**
     * @param boolean $is_upgrade_separate
     *
     * @return $this
     */
    public function setIsUpgradeSeparate($is_upgrade_separate)
    {
        $this->is_upgrade_separate = $is_upgrade_separate;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUniqueGiftNumber()
    {
        return $this->unique_gift_number;
    }

    /**
     * @param integer $unique_gift_number
     *
     * @return $this
     */
    public function setUniqueGiftNumber($unique_gift_number)
    {
        $this->unique_gift_number = $unique_gift_number;

        return $this;
    }

    /**
     * Alias of isIsPrivate()
     *
     * @return boolean
     */
    public function isPrivate()
    {
        return $this->is_private;
    }

    /**
     * Alias of isIsSaved()
     *
     * @return boolean
     */
    public function isSaved()
    {
        return $this->is_saved;
    }

    /**
     * Alias of isCanBeUpgraded()
     *
     * @return boolean
     */
    public function canBeUpgraded()
    {
        return $this->can_be_upgraded;
    }

    /**
     * Alias of isIsUpgradeSeparate()
     *
     * @return boolean
     */
    public function isUpgradeSeparate()
    {
        return $this->is_upgrade_separate;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('gift', false, Gift::class);
        $this->checkVarAndSet('send_date');

        $this->checkVarAndSet('owned_gift_id', true);
        $this->checkVarAndSet('sender_user', true, User::class);
        $this->checkVarAndSet('text', true);
        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarAndSet('is_private', true);
        $this->checkVarAndSet('is_saved', true);
        $this->checkVarAndSet('can_be_upgraded', true);
        $this->checkVarAndSet('was_refunded', true);
        $this->checkVarAndSet('convert_star_count', true);
        $this->checkVarAndSet('prepaid_upgrade_star_count', true);
        $this->checkVarAndSet('is_upgrade_separate', true);
        $this->checkVarAndSet('unique_gift_number', true);
    }
}
