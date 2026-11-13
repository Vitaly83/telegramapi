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
 * This object contains information about a user that was shared with the bot using a KeyboardButtonRequestUsers button.
 *
 * @see     https://core.telegram.org/bots/api#shareduser
 *
 * @package Telegram\Type
 */
class SharedUser extends Generic
{
    /**
     * Identifier of the shared user. This number may have more than 32 significant bits and some programming languages
     * may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so 64-bit integers
     * or double-precision float types are safe for storing these identifiers. The bot may not have access to the user
     * and could be unable to use this identifier, unless the user is already known to the bot by some other means.
     *
     * @var integer
     */
    protected ?int $user_id = null;

    /**
     * Optional. First name of the user, if the name was requested by the bot
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Last name of the user, if the name was requested by the bot
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. Username of the user, if the username was requested by the bot
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. Available sizes of the chat photo, if the photo was requested by the bot
     *
     * @var PhotoSize[]
     */
    protected ?array $photo = null;

    /**
     * @return integer
     */
    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    /**
     * @param integer $user_id
     *
     * @return $this
     */
    public function setUserId(?int $user_id): static
    {
        $this->user_id = $user_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName(?string $first_name): static
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName(?string $last_name): static
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto(): ?array
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto(?array $photo): static
    {
        $this->photo = $photo;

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
        $this->checkVarAndSet('user_id');

        $this->checkVarAndSet('first_name', true);
        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
    }
}
