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
 * This object represents a Telegram user or bot.
 *
 * @see     https://core.telegram.org/bots/api#user
 *
 * @package Telegram\Type
 */
class User extends Generic
{
    /**
     * Unique identifier for this user or bot. This number may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a
     * 64-bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected ?int $id = null;

    /**
     * True, if this user is a bot
     *
     * @var boolean
     */
    protected ?bool $is_bot = null;

    /**
     * User's or bot's first name
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. User's or bot's last name
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. User's or bot's username
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. IETF language tag of the user's language
     *
     * @see https://en.wikipedia.org/wiki/IETF_language_tag
     *
     * @var string
     */
    protected ?string $language_code = null;

    /**
     * Optional. True, if this user is a Telegram Premium user
     *
     * @var boolean
     */
    protected ?bool $is_premium = null;

    /**
     * Optional. True, if this user added the bot to the attachment menu
     *
     * @var boolean
     */
    protected ?bool $added_to_attachment_menu = null;

    /**
     * @return integer
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsBot(): ?bool
    {
        return $this->is_bot;
    }

    /**
     * @param boolean $is_bot
     *
     * @return $this
     */
    public function setIsBot(?bool $is_bot): static
    {
        $this->is_bot = $is_bot;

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
     * @return string
     */
    public function getLanguageCode(): ?string
    {
        return $this->language_code;
    }

    /**
     * @param string $language_code
     *
     * @return $this
     */
    public function setLanguageCode(?string $language_code): static
    {
        $this->language_code = $language_code;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPremium(): ?bool
    {
        return $this->is_premium;
    }

    /**
     * @param boolean $is_premium
     *
     * @return $this
     */
    public function setIsPremium(?bool $is_premium): static
    {
        $this->is_premium = $is_premium;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAddedToAttachmentMenu(): ?bool
    {
        return $this->added_to_attachment_menu;
    }

    /**
     * @param boolean $added_to_attachment_menu
     *
     * @return $this
     */
    public function setAddedToAttachmentMenu(?bool $added_to_attachment_menu): static
    {
        $this->added_to_attachment_menu = $added_to_attachment_menu;

        return $this;
    }

    /**
     * Alias of isIsBot()
     *
     * @return boolean
     */
    public function isBot(): ?bool
    {
        return $this->is_bot;
    }

    /**
     * Alias of isIsPremium()
     *
     * @return boolean
     */
    public function isPremium(): ?bool
    {
        return $this->is_premium;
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
        $this->checkVarAndSet('is_bot');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('language_code', true);
        $this->checkVarAndSet('is_premium', true);
        $this->checkVarAndSet('added_to_attachment_menu', true);
    }
}
