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
 * This object represents an inline keyboard that appears right next to the message it belongs to.
 *
 * @see     https://core.telegram.org/bots/api#inlinekeyboardmarkup
 * @see     https://core.telegram.org/bots/features#inline-keyboards
 *
 * @package Telegram\Type
 */
class InlineKeyboardMarkup extends Generic
{
    /**
     * Array of button rows, each represented by an Array of InlineKeyboardButton objects
     *
     * @var InlineKeyboardButton[][]
     */
    protected ?array $inline_keyboard = null;

    /**
     * Optional. Pass True if the reply interface must be shown to the user, as if they had manually selected the bot's
     * message and tapped 'Reply'. The value of the field can't be changed when the inline keyboard is edited.
     *
     * @var boolean
     */
    protected ?bool $force_reply = null;

    /**
     * @return InlineKeyboardButton[][]
     */
    public function getInlineKeyboard(): ?array
    {
        return $this->inline_keyboard;
    }

    /**
     * @param InlineKeyboardButton[][] $inline_keyboard
     *
     * @return $this
     */
    public function setInlineKeyboard(?array $inline_keyboard): static
    {
        $this->inline_keyboard = $inline_keyboard;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isForceReply(): ?bool
    {
        return $this->force_reply;
    }

    /**
     * @param boolean $force_reply
     *
     * @return $this
     */
    public function setForceReply(?bool $force_reply): static
    {
        $this->force_reply = $force_reply;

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
        $this->checkVarArrayAndSet('inline_keyboard', false, InlineKeyboardButton::class, 2);

        $this->checkVarAndSet('force_reply', true);
    }
}
