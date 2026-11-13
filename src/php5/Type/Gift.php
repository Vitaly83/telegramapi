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
 * This object represents a gift that can be sent by the bot.
 *
 * @see     https://core.telegram.org/bots/api#gift
 *
 * @package Telegram\Type
 */
class Gift extends Generic
{
    /**
     * Unique identifier of the gift
     *
     * @var string
     */
    protected $id;

    /**
     * The sticker that represents the gift
     *
     * @var Sticker
     */
    protected $sticker;

    /**
     * The number of Telegram Stars that must be paid to send the sticker
     *
     * @var integer
     */
    protected $star_count;

    /**
     * Optional. The number of Telegram Stars that must be paid to upgrade the gift to a unique one
     *
     * @var integer
     */
    protected $upgrade_star_count;

    /**
     * Optional. True, if the gift can only be purchased by Telegram Premium subscribers
     *
     * @var boolean
     */
    protected $is_premium;

    /**
     * Optional. True, if the gift can be used (after being upgraded) to customize a user's appearance
     *
     * @var boolean
     */
    protected $has_colors;

    /**
     * Optional. The total number of gifts of this type that can be sent by all users; for limited gifts only
     *
     * @var integer
     */
    protected $total_count;

    /**
     * Optional. The number of remaining gifts of this type that can be sent by all users; for limited gifts only
     *
     * @var integer
     */
    protected $remaining_count;

    /**
     * Optional. The total number of gifts of this type that can be sent by the bot; for limited gifts only
     *
     * @var integer
     */
    protected $personal_total_count;

    /**
     * Optional. The number of remaining gifts of this type that can be sent by the bot; for limited gifts only
     *
     * @var integer
     */
    protected $personal_remaining_count;

    /**
     * Optional. Background of the gift
     *
     * @var GiftBackground
     */
    protected $background;

    /**
     * Optional. The total number of different unique gifts that can be obtained by upgrading the gift
     *
     * @var integer
     */
    protected $unique_gift_variant_count;

    /**
     * Optional. Information about the chat that published the gift
     *
     * @var Chat
     */
    protected $publisher_chat;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return Sticker
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker($sticker)
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return integer
     */
    public function getStarCount()
    {
        return $this->star_count;
    }

    /**
     * @param integer $star_count
     *
     * @return $this
     */
    public function setStarCount($star_count)
    {
        $this->star_count = $star_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUpgradeStarCount()
    {
        return $this->upgrade_star_count;
    }

    /**
     * @param integer $upgrade_star_count
     *
     * @return $this
     */
    public function setUpgradeStarCount($upgrade_star_count)
    {
        $this->upgrade_star_count = $upgrade_star_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPremium()
    {
        return $this->is_premium;
    }

    /**
     * @param boolean $is_premium
     *
     * @return $this
     */
    public function setIsPremium($is_premium)
    {
        $this->is_premium = $is_premium;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasColors()
    {
        return $this->has_colors;
    }

    /**
     * @param boolean $has_colors
     *
     * @return $this
     */
    public function setHasColors($has_colors)
    {
        $this->has_colors = $has_colors;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTotalCount()
    {
        return $this->total_count;
    }

    /**
     * @param integer $total_count
     *
     * @return $this
     */
    public function setTotalCount($total_count)
    {
        $this->total_count = $total_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRemainingCount()
    {
        return $this->remaining_count;
    }

    /**
     * @param integer $remaining_count
     *
     * @return $this
     */
    public function setRemainingCount($remaining_count)
    {
        $this->remaining_count = $remaining_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPersonalTotalCount()
    {
        return $this->personal_total_count;
    }

    /**
     * @param integer $personal_total_count
     *
     * @return $this
     */
    public function setPersonalTotalCount($personal_total_count)
    {
        $this->personal_total_count = $personal_total_count;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPersonalRemainingCount()
    {
        return $this->personal_remaining_count;
    }

    /**
     * @param integer $personal_remaining_count
     *
     * @return $this
     */
    public function setPersonalRemainingCount($personal_remaining_count)
    {
        $this->personal_remaining_count = $personal_remaining_count;

        return $this;
    }

    /**
     * @return GiftBackground
     */
    public function getBackground()
    {
        return $this->background;
    }

    /**
     * @param GiftBackground $background
     *
     * @return $this
     */
    public function setBackground($background)
    {
        $this->background = $background;

        return $this;
    }

    /**
     * @return integer
     */
    public function getUniqueGiftVariantCount()
    {
        return $this->unique_gift_variant_count;
    }

    /**
     * @param integer $unique_gift_variant_count
     *
     * @return $this
     */
    public function setUniqueGiftVariantCount($unique_gift_variant_count)
    {
        $this->unique_gift_variant_count = $unique_gift_variant_count;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getPublisherChat()
    {
        return $this->publisher_chat;
    }

    /**
     * @param Chat $publisher_chat
     *
     * @return $this
     */
    public function setPublisherChat($publisher_chat)
    {
        $this->publisher_chat = $publisher_chat;

        return $this;
    }

    /**
     * Alias of isIsPremium()
     *
     * @return boolean
     */
    public function isPremium()
    {
        return $this->is_premium;
    }

    /**
     * Alias of isHasColors()
     *
     * @return boolean
     */
    public function hasColors()
    {
        return $this->has_colors;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('sticker', false, Sticker::class);
        $this->checkVarAndSet('star_count');

        $this->checkVarAndSet('upgrade_star_count', true);
        $this->checkVarAndSet('is_premium', true);
        $this->checkVarAndSet('has_colors', true);
        $this->checkVarAndSet('total_count', true);
        $this->checkVarAndSet('remaining_count', true);
        $this->checkVarAndSet('personal_total_count', true);
        $this->checkVarAndSet('personal_remaining_count', true);
        $this->checkVarAndSet('background', true, GiftBackground::class);
        $this->checkVarAndSet('unique_gift_variant_count', true);
        $this->checkVarAndSet('publisher_chat', true, Chat::class);
    }
}
