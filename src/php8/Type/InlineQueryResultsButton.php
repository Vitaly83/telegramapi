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
 * This object represents a button to be shown above inline query results. You must use exactly one of the optional
 * fields.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultsbutton
 *
 * @package Telegram\Type
 */
class InlineQueryResultsButton extends Generic
{
    /**
     * Label text on the button
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Description of the Web App that will be launched when the user presses the button. The Web App will be
     * able to switch back to the inline mode using the method switchInlineQuery inside the Web App.
     *
     * @see https://core.telegram.org/bots/webapps
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @var WebAppInfo
     */
    protected ?WebAppInfo $web_app = null;

    /**
     * Optional. Deep-linking parameter for the /start message sent to the bot when a user presses the button. 1-64
     * characters, only A-Z, a-z, 0-9, _ and - are allowed.
     * Example: An inline bot that sends YouTube videos can ask the user to connect the bot to their YouTube account to
     * adapt search results accordingly. To do this, it displays a 'Connect your YouTube account' button above the
     * results, or even before showing any. The user presses the button, switches to a private chat with the bot and, in
     * doing so, passes a start parameter that instructs the bot to return an OAuth link. Once done, the bot can offer a
     * switch_inline button so that the user can easily return to the chat where they wanted to use the bot's inline
     * capabilities.
     *
     * @see https://core.telegram.org/bots/features#deep-linking
     *
     * @var string
     */
    protected ?string $start_parameter = null;

    /**
     * @return string
     */
    public function getText(): ?string
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return WebAppInfo
     */
    public function getWebApp(): ?WebAppInfo
    {
        return $this->web_app;
    }

    /**
     * @param WebAppInfo $web_app
     *
     * @return $this
     */
    public function setWebApp(?WebAppInfo $web_app): static
    {
        $this->web_app = $web_app;

        return $this;
    }

    /**
     * @return string
     */
    public function getStartParameter(): ?string
    {
        return $this->start_parameter;
    }

    /**
     * @param string $start_parameter
     *
     * @return $this
     */
    public function setStartParameter(?string $start_parameter): static
    {
        $this->start_parameter = $start_parameter;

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
        $this->checkVarAndSet('text');

        $this->checkVarAndSet('web_app', true, WebAppInfo::class);
        $this->checkVarAndSet('start_parameter', true);
    }
}
