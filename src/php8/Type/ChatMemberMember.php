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
 * Represents a chat member that has no additional privileges or restrictions.
 *
 * @see     https://core.telegram.org/bots/api#chatmembermember
 *
 * @package Telegram\Type
 */
class ChatMemberMember extends ChatMember
{
    /**
     * The member's status in the chat, always “member”
     *
     * @var string
     */
    protected ?string $status = self::STATUS_MEMBER;

    /**
     * Optional. Tag of the member
     *
     * @var string
     */
    protected ?string $tag = null;

    /**
     * Information about the user
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Optional. Date when the user's subscription will expire; Unix time
     *
     * @var integer
     */
    protected ?int $until_date = null;

    /**
     * @return string
     */
    public function getTag(): ?string
    {
        return $this->tag;
    }

    /**
     * @param string $tag
     *
     * @return $this
     */
    public function setTag(?string $tag): static
    {
        $this->tag = $tag;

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
    public function getUntilDate(): ?int
    {
        return $this->until_date;
    }

    /**
     * @param integer $until_date
     *
     * @return $this
     */
    public function setUntilDate(?int $until_date): static
    {
        $this->until_date = $until_date;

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
        //$this->checkVarAndSet('status');
        $this->checkVarAndSet('user', false, User::class);

        $this->checkVarAndSet('tag', true);
        $this->checkVarAndSet('until_date', true);
    }
}
