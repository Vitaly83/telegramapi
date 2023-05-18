<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2023 Vitaly Khatlamadzhiyan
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
 * This object represents a service message about a user allowing a bot to write messages after adding the bot to the
 * attachment menu or launching a Web App from a link.
 *
 * @see     https://core.telegram.org/bots/api#writeaccessallowed
 *
 * @package Telegram\Type
 */
class WriteAccessAllowed extends Generic
{
    /**
     * Optional. Name of the Web App which was launched from a link
     *
     * @var string
     */
    protected $web_app_name;

    /**
     * @return string
     */
    public function getWebAppName()
    {
        return $this->web_app_name;
    }

    /**
     * @param string $web_app_name
     *
     * @return $this
     */
    public function setWebAppName($web_app_name)
    {
        $this->web_app_name = $web_app_name;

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
        $this->checkVarAndSet('web_app_name', true);
    }
}
