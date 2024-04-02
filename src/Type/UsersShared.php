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
 * This object contains information about the users whose identifiers were shared with the bot using a
 * KeyboardButtonRequestUsers button.
 *
 * @see     https://core.telegram.org/bots/api#usersshared
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestusers
 *
 * @package Telegram\Type
 */
class UsersShared extends Generic
{
    /**
     * Identifier of the request
     *
     * @var integer
     */
    protected $request_id;

    /**
     * Identifiers of the shared users. These numbers may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting them. But they have at most 52 significant bits, so
     * 64-bit integers or double-precision float types are safe for storing these identifiers. The bot may not have
     * access to the users and could be unable to use these identifiers, unless the users are already known to the bot
     * by some other means.
     *
     * @var integer[]
     */
    protected $user_ids;

    /**
     * @return integer
     */
    public function getRequestId()
    {
        return $this->request_id;
    }

    /**
     * @param integer $request_id
     *
     * @return $this
     */
    public function setRequestId($request_id)
    {
        $this->request_id = $request_id;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getUserIds()
    {
        return $this->user_ids;
    }

    /**
     * @param integer[] $user_ids
     *
     * @return $this
     */
    public function setUserIds($user_ids)
    {
        $this->user_ids = $user_ids;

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
        $this->checkVarAndSet('request_id');
        $this->checkVarArrayAndSet('user_ids');
    }
}
