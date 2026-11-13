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
 * This object represents one row of the high scores table for a game.
 *
 * And that's about all we've got for now.
 * If you've got any questions, please check out our Bot FAQ »
 *
 * @see     https://core.telegram.org/bots/api#gamehighscore
 * @see     https://core.telegram.org/bots/faq
 *
 * @package Telegram\Type
 */
class GameHighScore extends Generic
{
    /**
     * Position in high score table for the game
     *
     * @var integer
     */
    protected ?int $position = null;

    /**
     * User
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Score
     *
     * @var integer
     */
    protected ?int $score = null;

    /**
     * @return integer
     */
    public function getPosition(): ?int
    {
        return $this->position;
    }

    /**
     * @param integer $position
     *
     * @return $this
     */
    public function setPosition(?int $position): static
    {
        $this->position = $position;

        return $this;
    }

    /**
     * @return User
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return integer
     */
    public function getScore(): ?int
    {
        return $this->score;
    }

    /**
     * @param integer $score
     *
     * @return $this
     */
    public function setScore(?int $score): static
    {
        $this->score = $score;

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
        $this->checkVarAndSet('position');
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('score');
    }
}
