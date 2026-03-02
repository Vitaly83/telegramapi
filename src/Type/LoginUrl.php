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
 * This object represents a parameter of the inline keyboard button used to automatically authorize a user. Serves as a
 * great replacement for the Telegram Login Widget when the user is coming from Telegram. All the user needs to do is
 * tap/click a button and confirm that they want to log in
 *
 * Note: Telegram apps support these buttons as of version 5.7.
 *
 * Sample bot: @discussbot
 *
 * @see     https://core.telegram.org/bots/api#loginurl
 * @see     https://core.telegram.org/widgets/login
 * @see     https://telegram.org/blog/privacy-discussions-web-bots#meet-seamless-web-bots
 *
 * @package Telegram\Type
 */
class LoginUrl extends Generic
{
    /**
     * An HTTP URL to be opened with user authorization data added to the query string when the button is pressed. If
     * the user refuses to provide authorization data, the original URL without information about the user will be
     * opened. The data added is the same as described in Receiving authorization data.
     *
     * @see https://core.telegram.org/widgets/login#receiving-authorization-data
     *
     * NOTE: You must always check the hash of the received data to verify the authentication and the integrity of the
     * data as described in Checking authorization.
     * @see https://core.telegram.org/widgets/login#checking-authorization
     *
     * @var string
     */
    protected $url;

    /**
     * Optional. New text of the button in forwarded messages.
     *
     * @var string
     */
    protected $forward_text;

    /**
     * Optional. Username of a bot, which will be used for user authorization. See Setting up a bot for more details.
     * If not specified, the current bot's username will be assumed. The url's domain must be the same as the domain
     * linked with the bot. See Linking your domain to the bot for more details.
     *
     * @see https://core.telegram.org/widgets/login#setting-up-a-bot
     * @see https://core.telegram.org/widgets/login#linking-your-domain-to-the-bot
     *
     * @var string
     */
    protected $bot_username;

    /**
     * Optional. Pass True to request the permission for your bot to send messages to the user.
     *
     * @var boolean
     */
    protected $request_write_access;

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getForwardText()
    {
        return $this->forward_text;
    }

    /**
     * @param string $forward_text
     *
     * @return $this
     */
    public function setForwardText($forward_text)
    {
        $this->forward_text = $forward_text;

        return $this;
    }

    /**
     * @return string
     */
    public function getBotUsername()
    {
        return $this->bot_username;
    }

    /**
     * @param string $bot_username
     *
     * @return $this
     */
    public function setBotUsername($bot_username)
    {
        $this->bot_username = $bot_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestWriteAccess()
    {
        return $this->request_write_access;
    }

    /**
     * @param boolean $request_write_access
     *
     * @return $this
     */
    public function setRequestWriteAccess($request_write_access)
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
    protected function _check()
    {
        $this->checkVarAndSet('url');

        $this->checkVarAndSet('forward_text', true);
        $this->checkVarAndSet('bot_username', true);
        $this->checkVarAndSet('request_write_access', true);
    }
}
