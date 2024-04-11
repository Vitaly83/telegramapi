<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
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
 * This object contains information about the chat whose identifier was shared with the bot using a
 * KeyboardButtonRequestChat button.
 *
 * @see     https://core.telegram.org/bots/api#chatshared
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestchat
 *
 * @package Telegram\Type
 */
class ChatShared extends Generic
{
    /**
     * Identifier of the request
     *
     * @var integer
     */
    protected $request_id;

    /**
     * Identifier of the shared chat. This number may have more than 32 significant bits and some programming languages
     * may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a 64-bit
     * integer or double-precision float type are safe for storing this identifier. The bot may not have access to the
     * chat and could be unable to use this identifier, unless the chat is already known to the bot by some other
     * means.
     *
     * @var integer
     */
    protected $chat_id;

    /**
     * Optional. Title of the chat, if the title was requested by the bot.
     *
     * @var string
     */
    protected $title;

    /**
     * Optional. Username of the chat, if the username was requested by the bot and available.
     *
     * @var string
     */
    protected $username;

    /**
     * Optional. Available sizes of the chat photo, if the photo was requested by the bot
     *
     * @var PhotoSize[]
     */
    protected $photo;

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
     * @return integer
     */
    public function getChatId()
    {
        return $this->chat_id;
    }

    /**
     * @param integer $chat_id
     *
     * @return $this
     */
    public function setChatId($chat_id)
    {
        $this->chat_id = $chat_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername($username)
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;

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
        $this->checkVarAndSet('chat_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('photo', true, PhotoSize::class);
    }
}
