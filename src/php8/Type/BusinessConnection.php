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
 * Describes the connection of the bot with a business account.
 *
 * @see     https://core.telegram.org/bots/api#businessconnection
 *
 * @package Telegram\Type
 */
class BusinessConnection extends Generic
{
    /**
     * Unique identifier of the business connection
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Business account user that created the business connection
     *
     * @var User
     */
    protected ?User $user = null;

    /**
     * Identifier of a private chat with the user who created the business connection. This number may have more than 32
     * significant bits and some programming languages may have difficulty/silent defects in interpreting it. But it has
     * at most 52 significant bits, so a 64-bit integer or double-precision float type are safe for storing this
     * identifier.
     *
     * @var integer
     */
    protected ?int $user_chat_id = null;

    /**
     * Date the connection was established in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Optional. Rights of the business bot
     *
     * @var BusinessBotRights
     */
    protected ?BusinessBotRights $rights = null;

    /**
     * True, if the connection is active
     *
     * @var boolean
     */
    protected ?bool $is_enabled = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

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
    public function getUserChatId(): ?int
    {
        return $this->user_chat_id;
    }

    /**
     * @param integer $user_chat_id
     *
     * @return $this
     */
    public function setUserChatId(?int $user_chat_id): static
    {
        $this->user_chat_id = $user_chat_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getDate(): ?int
    {
        return $this->date;
    }

    /**
     * @param integer $date
     *
     * @return $this
     */
    public function setDate(?int $date): static
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return BusinessBotRights
     */
    public function getRights(): ?BusinessBotRights
    {
        return $this->rights;
    }

    /**
     * @param BusinessBotRights $rights
     *
     * @return $this
     */
    public function setRights(?BusinessBotRights $rights): static
    {
        $this->rights = $rights;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsEnabled(): ?bool
    {
        return $this->is_enabled;
    }

    /**
     * @param boolean $is_enabled
     *
     * @return $this
     */
    public function setIsEnabled(?bool $is_enabled): static
    {
        $this->is_enabled = $is_enabled;

        return $this;
    }

    /**
     * Alias of isIsEnabled()
     *
     * @return boolean
     */
    public function isEnabled(): ?bool
    {
        return $this->is_enabled;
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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('user_chat_id');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('is_enabled');

        $this->checkVarAndSet('rights', true, BusinessBotRights::class);
    }
}
