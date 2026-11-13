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
 * The message was originally sent by an unknown user.
 *
 * @see     https://core.telegram.org/bots/api#messageoriginhiddenuser
 *
 * @package Telegram\Type
 */
class MessageOriginHiddenUser extends MessageOrigin
{
    /**
     * Type of the message origin, always “hidden_user”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_HIDDEN_USER;

    /**
     * Date the message was sent originally in Unix time
     *
     * @var integer
     */
    protected ?int $date = null;

    /**
     * Name of the user that sent the message originally
     *
     * @var string
     */
    protected ?string $sender_user_name = null;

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
     * @return string
     */
    public function getSenderUserName(): ?string
    {
        return $this->sender_user_name;
    }

    /**
     * @param string $sender_user_name
     *
     * @return $this
     */
    public function setSenderUserName(?string $sender_user_name): static
    {
        $this->sender_user_name = $sender_user_name;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('date');
        $this->checkVarAndSet('sender_user_name');
    }
}
