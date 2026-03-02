<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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
     * Optional. The total number of the gifts of this type that can be sent; for limited gifts only
     *
     * @var integer
     */
    protected $total_count;

    /**
     * Optional. The number of remaining gifts of this type that can be sent; for limited gifts only
     *
     * @var integer
     */
    protected $remaining_count;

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
        $this->checkVarAndSet('total_count', true);
        $this->checkVarAndSet('remaining_count', true);
        $this->checkVarAndSet('publisher_chat', true, Chat::class);
    }
}
