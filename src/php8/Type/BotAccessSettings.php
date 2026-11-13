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
 * This object describes the access settings of a bot.
 *
 * @see     https://core.telegram.org/bots/api#botaccesssettings
 *
 * @package Telegram\Type
 */
class BotAccessSettings extends Generic
{
    /**
     * True, if only selected users can access the bot. The bot's owner can always access it.
     *
     * @var boolean
     */
    protected ?bool $is_access_restricted = null;

    /**
     * Optional. The list of other users who have access to the bot if the access is restricted
     *
     * @var User[]
     */
    protected ?array $added_users = null;

    /**
     * @return boolean
     */
    public function isIsAccessRestricted(): ?bool
    {
        return $this->is_access_restricted;
    }

    /**
     * @param boolean $is_access_restricted
     *
     * @return $this
     */
    public function setIsAccessRestricted(?bool $is_access_restricted): static
    {
        $this->is_access_restricted = $is_access_restricted;

        return $this;
    }

    /**
     * @return User[]
     */
    public function getAddedUsers(): ?array
    {
        return $this->added_users;
    }

    /**
     * @param User[] $added_users
     *
     * @return $this
     */
    public function setAddedUsers(?array $added_users): static
    {
        $this->added_users = $added_users;

        return $this;
    }

    /**
     * Alias of isIsAccessRestricted()
     *
     * @return boolean
     */
    public function isAccessRestricted(): ?bool
    {
        return $this->is_access_restricted;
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
        $this->checkVarAndSet('is_access_restricted');

        $this->checkVarArrayAndSet('added_users', true, User::class);
    }
}
