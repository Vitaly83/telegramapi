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
 * Upon receiving a message with this object, Telegram clients will display a reply interface to the user (act as if the
 * user has selected the bot's message and tapped 'Reply'). This can be extremely useful if you want to create
 * user-friendly step-by-step interfaces without having to sacrifice privacy mode. Not supported in channels and for
 * messages sent on behalf of a user account.
 *
 * Example: A poll bot for groups runs in privacy mode (only receives commands, replies to its messages and mentions).
 * There could be two ways to create a new poll:
 *  - Explain the user how to send a command with parameters (e.g. /newpoll question answer1 answer2). May be appealing
 *    for hardcore users but lacks modern day polish.
 *  - Guide the user through a step-by-step process. 'Please send me your question', 'Cool, now let's add the first
 *    answer option', 'Great. Keep adding answer options, then send /done when you're ready'.
 *
 * The last option is definitely more attractive. And if you use ForceReply in your bot's questions, it will receive the
 * user's answers even if it only receives replies, commands and mentions - without any extra work for the user.
 *
 * @see     https://core.telegram.org/bots/api#forcereply
 * @see     https://core.telegram.org/bots/features#privacy-mode
 * @see     https://t.me/PollBot
 *
 * @package Telegram\Type
 */
class ForceReply extends Generic
{
    /**
     * Shows reply interface to the user, as if they had manually selected the bot's message and tapped 'Reply'
     *
     * @var boolean
     */
    protected ?bool $force_reply = null;

    /**
     * Optional. The placeholder to be shown in the input field when the reply is active; 1-64 characters
     *
     * @var string
     */
    protected ?string $input_field_placeholder = null;

    /**
     * Optional. Use this parameter if you want to force reply from specific users only. Targets: 1) users that are
     * @mentioned in the text of the Message object; 2) if the bot's message is a reply to a message in the same chat
     * and forum topic, sender of the original message.
     *
     * @var boolean
     */
    protected ?bool $selective = null;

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
     * @return string
     */
    public function getInputFieldPlaceholder(): ?string
    {
        return $this->input_field_placeholder;
    }

    /**
     * @param string $input_field_placeholder
     *
     * @return $this
     */
    public function setInputFieldPlaceholder(?string $input_field_placeholder): static
    {
        $this->input_field_placeholder = $input_field_placeholder;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSelective(): ?bool
    {
        return $this->selective;
    }

    /**
     * @param boolean $selective
     *
     * @return $this
     */
    public function setSelective(?bool $selective): static
    {
        $this->selective = $selective;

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
        $this->checkVarAndSet('force_reply');

        $this->checkVarAndSet('input_field_placeholder', true);
        $this->checkVarAndSet('selective', true);
    }
}
