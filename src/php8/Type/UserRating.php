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
 * This object describes the rating of a user based on their Telegram Star spendings.
 *
 * @see     https://core.telegram.org/bots/api#userrating
 *
 * @package Telegram\Type
 */
class UserRating extends Generic
{
    /**
     * Current level of the user, indicating their reliability when purchasing digital goods and services. A higher
     * level suggests a more trustworthy customer; a negative level is likely reason for concern.
     *
     * @var integer
     */
    protected ?int $level = null;

    /**
     * Numerical value of the user's rating; the higher the rating, the better
     *
     * @var integer
     */
    protected ?int $rating = null;

    /**
     * The rating value required to get the current level
     *
     * @var integer
     */
    protected ?int $current_level_rating = null;

    /**
     * Optional. The rating value required to get to the next level; omitted if the maximum level was reached
     *
     * @var integer
     */
    protected ?int $next_level_rating = null;

    /**
     * @return integer
     */
    public function getLevel(): ?int
    {
        return $this->level;
    }

    /**
     * @param integer $level
     *
     * @return $this
     */
    public function setLevel(?int $level): static
    {
        $this->level = $level;

        return $this;
    }

    /**
     * @return integer
     */
    public function getRating(): ?int
    {
        return $this->rating;
    }

    /**
     * @param integer $rating
     *
     * @return $this
     */
    public function setRating(?int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCurrentLevelRating(): ?int
    {
        return $this->current_level_rating;
    }

    /**
     * @param integer $current_level_rating
     *
     * @return $this
     */
    public function setCurrentLevelRating(?int $current_level_rating): static
    {
        $this->current_level_rating = $current_level_rating;

        return $this;
    }

    /**
     * @return integer
     */
    public function getNextLevelRating(): ?int
    {
        return $this->next_level_rating;
    }

    /**
     * @param integer $next_level_rating
     *
     * @return $this
     */
    public function setNextLevelRating(?int $next_level_rating): static
    {
        $this->next_level_rating = $next_level_rating;

        return $this;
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
        $this->checkVarAndSet('level');
        $this->checkVarAndSet('rating');
        $this->checkVarAndSet('current_level_rating');

        $this->checkVarAndSet('next_level_rating', true);
    }
}
