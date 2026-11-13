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
 * Represents the scope of bot commands, covering a specific member of a group or supergroup chat.
 *
 * @see     https://core.telegram.org/bots/api#botcommandscopechatmember
 *
 * @package Telegram\Type
 */
class BotCommandScopeChatMember extends BotCommandScope
{
    /**
     * Scope type, must be chat_member
     *
     * @var string
     */
    protected ?string $type = self::TYPE_CHAT_MEMBER;

    /**
     * Unique identifier for the target chat or username of the target supergroup in the format @username. Channel
     * direct messages chats and channel chats aren't supported.
     *
     * @var integer|string
     */
    protected int|string|null $chat_id = null;

    /**
     * Unique identifier of the target user
     *
     * @var integer
     */
    protected ?int $user_id = null;

    /**
     * @return integer|string
     */
    public function getChatId(): int|string|null
    {
        return $this->chat_id;
    }

    /**
     * @param integer|string $chat_id
     *
     * @return $this
     */
    public function setChatId(int|string|null $chat_id): static
    {
        $this->chat_id = $chat_id;

        return $this;
    }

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('chat_id');
        $this->checkVarAndSet('user_id');
    }
}
