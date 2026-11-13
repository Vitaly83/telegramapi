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
 * This object represents a bot command.
 *
 * @see     https://core.telegram.org/bots/api#botcommand
 *
 * @package Telegram\Type
 */
class BotCommand extends Generic
{
    /**
     * Text of the command; 1-32 characters. Can contain only lowercase English letters, digits and underscores.
     *
     * @var string
     */
    protected ?string $command = null;

    /**
     * Description of the command; 1-256 characters
     *
     * @var string
     */
    protected ?string $description = null;

    /**
     * Optional. True, if the command sends an ephemeral message, which can be seen only by the sender of the message
     * and the bot
     *
     * @var boolean
     */
    protected ?bool $is_ephemeral = null;

    /**
     * @return string
     */
    public function getCommand(): ?string
    {
        return $this->command;
    }

    /**
     * @param string $command
     *
     * @return $this
     */
    public function setCommand(?string $command): static
    {
        $this->command = $command;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsEphemeral(): ?bool
    {
        return $this->is_ephemeral;
    }

    /**
     * @param boolean $is_ephemeral
     *
     * @return $this
     */
    public function setIsEphemeral(?bool $is_ephemeral): static
    {
        $this->is_ephemeral = $is_ephemeral;

        return $this;
    }

    /**
     * Alias of isIsEphemeral()
     *
     * @return boolean
     */
    public function isEphemeral(): ?bool
    {
        return $this->is_ephemeral;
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
        $this->checkVarAndSet('command');
        $this->checkVarAndSet('description');

        $this->checkVarAndSet('is_ephemeral', true);
    }
}
