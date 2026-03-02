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
 * This object defines the criteria used to request suitable users. The identifiers of the selected users will be
 * shared with the bot when the corresponding button is pressed.
 *
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestusers
 * @see     https://core.telegram.org/bots/features#chat-and-user-selection
 *
 * @package Telegram\Type
 */
class KeyboardButtonRequestUsers extends Generic
{
    /**
     * Signed 32-bit identifier of the request, which will be received back in the UserShared object. Must be unique
     * within the message
     *
     * @see https://core.telegram.org/bots/api#usersshared
     *
     * @var integer
     */
    protected $request_id;

    /**
     * Optional. Pass True to request a bot, pass False to request a regular user. If not specified, no additional
     * restrictions are applied.
     *
     * @var boolean
     */
    protected $user_is_bot;

    /**
     * Optional. Pass True to request a premium user, pass False to request a non-premium user. If not specified, no
     * additional restrictions are applied.
     *
     * @var boolean
     */
    protected $user_is_premium;

    /**
     * Optional. The maximum number of users to be selected; 1-10. Defaults to 1.
     *
     * @var integer
     */
    protected $max_quantity;

    /**
     * Optional. Pass True to request the users' first and last name
     *
     * @var boolean
     */
    protected $request_name;

    /**
     * Optional. Pass True to request the users' username
     *
     * @var boolean
     */
    protected $request_username;

    /**
     * Optional. Pass True to request the users' photo
     *
     * @var boolean
     */
    protected $request_photo;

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
     * @return boolean
     */
    public function isUserIsBot()
    {
        return $this->user_is_bot;
    }

    /**
     * @param boolean $user_is_bot
     *
     * @return $this
     */
    public function setUserIsBot($user_is_bot)
    {
        $this->user_is_bot = $user_is_bot;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isUserIsPremium()
    {
        return $this->user_is_premium;
    }

    /**
     * @param boolean $user_is_premium
     *
     * @return $this
     */
    public function setUserIsPremium($user_is_premium)
    {
        $this->user_is_premium = $user_is_premium;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxQuantity()
    {
        return $this->max_quantity;
    }

    /**
     * @param integer $max_quantity
     *
     * @return $this
     */
    public function setMaxQuantity($max_quantity)
    {
        $this->max_quantity = $max_quantity;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestName()
    {
        return $this->request_name;
    }

    /**
     * @param boolean $request_name
     *
     * @return $this
     */
    public function setRequestName($request_name)
    {
        $this->request_name = $request_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestUsername()
    {
        return $this->request_username;
    }

    /**
     * @param boolean $request_username
     *
     * @return $this
     */
    public function setRequestUsername($request_username)
    {
        $this->request_username = $request_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestPhoto()
    {
        return $this->request_photo;
    }

    /**
     * @param boolean $request_photo
     *
     * @return $this
     */
    public function setRequestPhoto($request_photo)
    {
        $this->request_photo = $request_photo;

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

        $this->checkVarAndSet('user_is_bot', true);
        $this->checkVarAndSet('user_is_premium', true);
        $this->checkVarAndSet('max_quantity', true);
        $this->checkVarAndSet('request_name', true);
        $this->checkVarAndSet('request_username', true);
        $this->checkVarAndSet('request_photo', true);
    }
}
