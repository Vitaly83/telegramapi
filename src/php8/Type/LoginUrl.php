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
 * This object represents a parameter of the inline keyboard button used to automatically authorize a user. It serves as
 * a great replacement for the Telegram Login Widget when the user is coming from Telegram. All the user needs to do is
 * tap/click a button and confirm that they want to log in:
 *
 * Sample bot: @DiscussBot
 *
 * @see     https://core.telegram.org/bots/api#loginurl
 * @see     https://core.telegram.org/widgets/login
 * @see     https://t.me/discussbot
 *
 * @package Telegram\Type
 */
class LoginUrl extends Generic
{
    /**
     * An HTTPS URL to be opened with user authorization data added to the query string when the button is pressed. If
     * the user refuses to provide authorization data, the original URL without information about the user will be
     * opened. The data added is the same as described in Receiving authorization data.
     * NOTE: You must always check the hash of the received data to verify the authentication and the integrity of the
     * data as described in Checking authorization.
     *
     * @see https://core.telegram.org/widgets/login#receiving-authorization-data
     * @see https://core.telegram.org/widgets/login#checking-authorization
     *
     * @var string
     */
    protected ?string $url = null;

    /**
     * Optional. New text of the button in forwarded messages
     *
     * @var string
     */
    protected ?string $forward_text = null;

    /**
     * Optional. Username of a bot, which will be used for user authorization; not supported in RichMessageButton. See
     * Setting up a bot for more details. If not specified, the current bot's username will be assumed. The url's domain
     * must be the same as the domain linked with the bot. See Linking your domain to the bot for more details.
     *
     * @see https://core.telegram.org/widgets/login#setting-up-a-bot
     * @see https://core.telegram.org/widgets/login#linking-your-domain-to-the-bot
     *
     * @var string
     */
    protected ?string $bot_username = null;

    /**
     * Optional. Pass True to request the permission for your bot to send messages to the user
     *
     * @var boolean
     */
    protected ?bool $request_write_access = null;

    /**
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getForwardText(): ?string
    {
        return $this->forward_text;
    }

    /**
     * @param string $forward_text
     *
     * @return $this
     */
    public function setForwardText(?string $forward_text): static
    {
        $this->forward_text = $forward_text;

        return $this;
    }

    /**
     * @return string
     */
    public function getBotUsername(): ?string
    {
        return $this->bot_username;
    }

    /**
     * @param string $bot_username
     *
     * @return $this
     */
    public function setBotUsername(?string $bot_username): static
    {
        $this->bot_username = $bot_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestWriteAccess(): ?bool
    {
        return $this->request_write_access;
    }

    /**
     * @param boolean $request_write_access
     *
     * @return $this
     */
    public function setRequestWriteAccess(?bool $request_write_access): static
    {
        $this->request_write_access = $request_write_access;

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
        $this->checkVarAndSet('url');

        $this->checkVarAndSet('forward_text', true);
        $this->checkVarAndSet('bot_username', true);
        $this->checkVarAndSet('request_write_access', true);
    }
}
