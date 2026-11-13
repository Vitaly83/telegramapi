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
 * This object defines the criteria used to request suitable users. Information about the selected users will be shared
 * with the bot when the corresponding button is pressed. More about requesting users »
 *
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestusers
 * @see     https://core.telegram.org/bots/features#chat-and-user-selection
 *
 * @package Telegram\Type
 */
class KeyboardButtonRequestUsers extends Generic
{
    /**
     * Signed 32-bit identifier of the request that will be received back in the UsersShared object. Must be unique
     * within the message.
     *
     * @var integer
     */
    protected ?int $request_id = null;

    /**
     * Optional. Pass True to request bots, pass False to request regular users. If not specified, no additional
     * restrictions are applied.
     *
     * @var boolean
     */
    protected ?bool $user_is_bot = null;

    /**
     * Optional. Pass True to request premium users, pass False to request non-premium users. If not specified, no
     * additional restrictions are applied.
     *
     * @var boolean
     */
    protected ?bool $user_is_premium = null;

    /**
     * Optional. The maximum number of users to be selected; 1-10. Defaults to 1.
     *
     * @var integer
     */
    protected ?int $max_quantity = null;

    /**
     * Optional. Pass True to request the users' first and last names
     *
     * @var boolean
     */
    protected ?bool $request_name = null;

    /**
     * Optional. Pass True to request the users' usernames
     *
     * @var boolean
     */
    protected ?bool $request_username = null;

    /**
     * Optional. Pass True to request the users' photos
     *
     * @var boolean
     */
    protected ?bool $request_photo = null;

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
     * @return boolean
     */
    public function isUserIsBot(): ?bool
    {
        return $this->user_is_bot;
    }

    /**
     * @param boolean $user_is_bot
     *
     * @return $this
     */
    public function setUserIsBot(?bool $user_is_bot): static
    {
        $this->user_is_bot = $user_is_bot;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isUserIsPremium(): ?bool
    {
        return $this->user_is_premium;
    }

    /**
     * @param boolean $user_is_premium
     *
     * @return $this
     */
    public function setUserIsPremium(?bool $user_is_premium): static
    {
        $this->user_is_premium = $user_is_premium;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxQuantity(): ?int
    {
        return $this->max_quantity;
    }

    /**
     * @param integer $max_quantity
     *
     * @return $this
     */
    public function setMaxQuantity(?int $max_quantity): static
    {
        $this->max_quantity = $max_quantity;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestName(): ?bool
    {
        return $this->request_name;
    }

    /**
     * @param boolean $request_name
     *
     * @return $this
     */
    public function setRequestName(?bool $request_name): static
    {
        $this->request_name = $request_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestUsername(): ?bool
    {
        return $this->request_username;
    }

    /**
     * @param boolean $request_username
     *
     * @return $this
     */
    public function setRequestUsername(?bool $request_username): static
    {
        $this->request_username = $request_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestPhoto(): ?bool
    {
        return $this->request_photo;
    }

    /**
     * @param boolean $request_photo
     *
     * @return $this
     */
    public function setRequestPhoto(?bool $request_photo): static
    {
        $this->request_photo = $request_photo;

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

        $this->checkVarAndSet('user_is_bot', true);
        $this->checkVarAndSet('user_is_premium', true);
        $this->checkVarAndSet('max_quantity', true);
        $this->checkVarAndSet('request_name', true);
        $this->checkVarAndSet('request_username', true);
        $this->checkVarAndSet('request_photo', true);
    }
}
