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
 * This object contains information about the users whose identifiers were shared with the bot using a
 * KeyboardButtonRequestUsers button.
 *
 * @see     https://core.telegram.org/bots/api#usersshared
 *
 * @package Telegram\Type
 */
class UsersShared extends Generic
{
    /**
     * Identifier of the request
     *
     * @var integer
     */
    protected ?int $request_id = null;

    /**
     * Information about users shared with the bot
     *
     * @var SharedUser[]
     */
    protected ?array $users = null;

    /**
     * @return integer
     */
    public function getRequestId(): ?int
    {
        return $this->request_id;
    }

    /**
     * @param integer $request_id
     *
     * @return $this
     */
    public function setRequestId(?int $request_id): static
    {
        $this->request_id = $request_id;

        return $this;
    }

    /**
     * @return SharedUser[]
     */
    public function getUsers(): ?array
    {
        return $this->users;
    }

    /**
     * @param SharedUser[] $users
     *
     * @return $this
     */
    public function setUsers(?array $users): static
    {
        $this->users = $users;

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
        $this->checkVarAndSet('request_id');
        $this->checkVarArrayAndSet('users', false, SharedUser::class);
    }
}
