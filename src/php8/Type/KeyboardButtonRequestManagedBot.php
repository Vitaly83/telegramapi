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
 * This object defines the parameters for the creation of a managed bot. Information about the created bot will be
 * shared with the bot using the update managed_bot and a Message with the field managed_bot_created.
 *
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestmanagedbot
 *
 * @package Telegram\Type
 */
class KeyboardButtonRequestManagedBot extends Generic
{
    /**
     * Signed 32-bit identifier of the request. Must be unique within the message.
     *
     * @var integer
     */
    protected ?int $request_id = null;

    /**
     * Optional. Suggested name for the bot
     *
     * @var string
     */
    protected ?string $suggested_name = null;

    /**
     * Optional. Suggested username for the bot. The username must end with “bot”. If the user creating the bot has a
     * Telegram Premium subscription, then the username can also end with “agent”, “ai”, “app”, “game”, or “gay”; in
     * this case, the username will be assigned to the bot as a secondary username, and a regular username ending with
     * “bot” will be assigned to the bot automatically.
     *
     * @var string
     */
    protected ?string $suggested_username = null;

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
     * @return string
     */
    public function getSuggestedName(): ?string
    {
        return $this->suggested_name;
    }

    /**
     * @param string $suggested_name
     *
     * @return $this
     */
    public function setSuggestedName(?string $suggested_name): static
    {
        $this->suggested_name = $suggested_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getSuggestedUsername(): ?string
    {
        return $this->suggested_username;
    }

    /**
     * @param string $suggested_username
     *
     * @return $this
     */
    public function setSuggestedUsername(?string $suggested_username): static
    {
        $this->suggested_username = $suggested_username;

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

        $this->checkVarAndSet('suggested_name', true);
        $this->checkVarAndSet('suggested_username', true);
    }
}
