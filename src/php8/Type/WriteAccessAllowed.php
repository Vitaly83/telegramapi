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
 * This object represents a service message about a user allowing a bot to write messages after adding it to the
 * attachment menu, launching a Web App from a link, or accepting an explicit request from a Web App sent by the method
 * requestWriteAccess, or about a user being invited to the private chat with the bot by the owner of the bot.
 *
 * @see     https://core.telegram.org/bots/api#writeaccessallowed
 * @see     https://core.telegram.org/bots/webapps#initializing-mini-apps
 *
 * @package Telegram\Type
 */
class WriteAccessAllowed extends Generic
{
    /**
     * Optional. True, if the access was granted after the user accepted an explicit request from a Web App sent by the
     * method requestWriteAccess
     *
     * @see https://core.telegram.org/bots/webapps#initializing-mini-apps
     *
     * @var boolean
     */
    protected ?bool $from_request = null;

    /**
     * Optional. Name of the Web App, if the access was granted when the Web App was launched from a link
     *
     * @var string
     */
    protected ?string $web_app_name = null;

    /**
     * Optional. True, if the access was granted when the bot was added to the attachment or side menu
     *
     * @var boolean
     */
    protected ?bool $from_attachment_menu = null;

    /**
     * Optional. The owner of the bot, if the access was granted when the owner invited the user to the private chat
     * with the bot. Bot owners can invite up to 10 users at once by pressing the link
     * https://t.me/botinvite/<bot_username>.
     *
     * @var User
     */
    protected ?User $inviter = null;

    /**
     * @return boolean
     */
    public function isFromRequest(): ?bool
    {
        return $this->from_request;
    }

    /**
     * @param boolean $from_request
     *
     * @return $this
     */
    public function setFromRequest(?bool $from_request): static
    {
        $this->from_request = $from_request;

        return $this;
    }

    /**
     * @return string
     */
    public function getWebAppName(): ?string
    {
        return $this->web_app_name;
    }

    /**
     * @param string $web_app_name
     *
     * @return $this
     */
    public function setWebAppName(?string $web_app_name): static
    {
        $this->web_app_name = $web_app_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isFromAttachmentMenu(): ?bool
    {
        return $this->from_attachment_menu;
    }

    /**
     * @param boolean $from_attachment_menu
     *
     * @return $this
     */
    public function setFromAttachmentMenu(?bool $from_attachment_menu): static
    {
        $this->from_attachment_menu = $from_attachment_menu;

        return $this;
    }

    /**
     * @return User
     */
    public function getInviter(): ?User
    {
        return $this->inviter;
    }

    /**
     * @param User $inviter
     *
     * @return $this
     */
    public function setInviter(?User $inviter): static
    {
        $this->inviter = $inviter;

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
        $this->checkVarAndSet('from_request', true);
        $this->checkVarAndSet('web_app_name', true);
        $this->checkVarAndSet('from_attachment_menu', true);
        $this->checkVarAndSet('inviter', true, User::class);
    }
}
