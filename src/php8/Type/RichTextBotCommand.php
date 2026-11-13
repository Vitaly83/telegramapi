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

use stdClass;
use Telegram\Exception;

/**
 * A bot command.
 *
 * @see     https://core.telegram.org/bots/api#richtextbotcommand
 *
 * @package Telegram\Type
 */
class RichTextBotCommand extends RichText
{
    /**
     * Type of the rich text, always “bot_command”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_BOT_COMMAND;

    /**
     * The text
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * The bot command
     *
     * @var string
     */
    protected ?string $bot_command = null;

    /**
     * @return RichText
     */
    public function getText(): RichText|stdClass|null
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText(RichText|stdClass|null $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return string
     */
    public function getBotCommand(): ?string
    {
        return $this->bot_command;
    }

    /**
     * @param string $bot_command
     *
     * @return $this
     */
    public function setBotCommand(?string $bot_command): static
    {
        $this->bot_command = $bot_command;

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
        $this->checkVarAndSet('text', false, RichText::class);
        $this->checkVarAndSet('bot_command');
    }
}
