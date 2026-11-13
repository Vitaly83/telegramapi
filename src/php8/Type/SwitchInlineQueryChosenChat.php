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
 * This object represents an inline button that switches the current user to inline mode in a chosen chat, with an
 * optional default inline query.
 *
 * @see     https://core.telegram.org/bots/api#switchinlinequerychosenchat
 *
 * @package Telegram\Type
 */
class SwitchInlineQueryChosenChat extends Generic
{
    /**
     * Optional. The default inline query to be inserted in the input field. If left empty, only the bot's username will
     * be inserted.
     *
     * @var string
     */
    protected ?string $query = null;

    /**
     * Optional. True, if private chats with users can be chosen
     *
     * @var boolean
     */
    protected ?bool $allow_user_chats = null;

    /**
     * Optional. True, if private chats with bots can be chosen
     *
     * @var boolean
     */
    protected ?bool $allow_bot_chats = null;

    /**
     * Optional. True, if group and supergroup chats can be chosen
     *
     * @var boolean
     */
    protected ?bool $allow_group_chats = null;

    /**
     * Optional. True, if channel chats can be chosen
     *
     * @var boolean
     */
    protected ?bool $allow_channel_chats = null;

    /**
     * @return string
     */
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * @param string $query
     *
     * @return $this
     */
    public function setQuery(?string $query): static
    {
        $this->query = $query;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowUserChats(): ?bool
    {
        return $this->allow_user_chats;
    }

    /**
     * @param boolean $allow_user_chats
     *
     * @return $this
     */
    public function setAllowUserChats(?bool $allow_user_chats): static
    {
        $this->allow_user_chats = $allow_user_chats;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowBotChats(): ?bool
    {
        return $this->allow_bot_chats;
    }

    /**
     * @param boolean $allow_bot_chats
     *
     * @return $this
     */
    public function setAllowBotChats(?bool $allow_bot_chats): static
    {
        $this->allow_bot_chats = $allow_bot_chats;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowGroupChats(): ?bool
    {
        return $this->allow_group_chats;
    }

    /**
     * @param boolean $allow_group_chats
     *
     * @return $this
     */
    public function setAllowGroupChats(?bool $allow_group_chats): static
    {
        $this->allow_group_chats = $allow_group_chats;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowChannelChats(): ?bool
    {
        return $this->allow_channel_chats;
    }

    /**
     * @param boolean $allow_channel_chats
     *
     * @return $this
     */
    public function setAllowChannelChats(?bool $allow_channel_chats): static
    {
        $this->allow_channel_chats = $allow_channel_chats;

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
        $this->checkVarAndSet('query', true);
        $this->checkVarAndSet('allow_user_chats', true);
        $this->checkVarAndSet('allow_bot_chats', true);
        $this->checkVarAndSet('allow_group_chats', true);
        $this->checkVarAndSet('allow_channel_chats', true);
    }
}
