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
 * This object represents a custom keyboard with reply options (see Introduction to bots for details and examples). Not
 * supported in channels and for messages sent on behalf of a business account.
 *
 * @see     https://core.telegram.org/bots/api#replykeyboardmarkup
 * @see     https://core.telegram.org/bots/features#keyboards
 *
 * @package Telegram\Type
 */
class ReplyKeyboardMarkup extends Generic
{
    /**
     * Array of button rows, each represented by an Array of KeyboardButton objects
     *
     * @var KeyboardButton[][]
     */
    protected $keyboard;

    /**
     * Optional. Requests clients to always show the keyboard when the regular keyboard is hidden. Defaults to False, in
     * which case the custom keyboard can be hidden and opened with a keyboard icon.
     *
     * @var boolean
     */
    protected $is_persistent;

    /**
     * Optional. Requests clients to resize the keyboard vertically for optimal fit (e.g., make the keyboard smaller if
     * there are just two rows of buttons). Defaults to False, in which case the custom keyboard is always of the same
     * height as the app's standard keyboard.
     *
     * @var boolean
     */
    protected $resize_keyboard;

    /**
     * Optional. Requests clients to hide the keyboard as soon as it's been used. The keyboard will still be available,
     * but clients will automatically display the usual letter-keyboard in the chat - the user can press a special
     * button in the input field to see the custom keyboard again. Defaults to False.
     *
     * @var boolean
     */
    protected $one_time_keyboard;

    /**
     * Optional. The placeholder to be shown in the input field when the keyboard is active; 1-64 characters
     *
     * @var string
     */
    protected $input_field_placeholder;

    /**
     * Optional. Use this parameter if you want to show the keyboard to specific users only. Targets: 1) users that are
     * @mentioned in the text of the Message object; 2) if the bot's message is a reply to a message in the same chat
     * and forum topic, sender of the original message.
     * Example: A user requests to change the bot's language, bot replies to the request with a keyboard to select the
     * new language. Other users in the group don't see the keyboard.
     *
     * @var boolean
     */
    protected $selective;

    /**
     * Optional. Pass True if the reply interface must be shown to the user, as if they had manually selected the bot's
     * message and tapped 'Reply'
     *
     * @var boolean
     */
    protected $force_reply;

    /**
     * @return KeyboardButton[][]
     */
    public function getKeyboard()
    {
        return $this->keyboard;
    }

    /**
     * @param KeyboardButton[][] $keyboard
     *
     * @return $this
     */
    public function setKeyboard($keyboard)
    {
        $this->keyboard = $keyboard;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsPersistent()
    {
        return $this->is_persistent;
    }

    /**
     * @param boolean $is_persistent
     *
     * @return $this
     */
    public function setIsPersistent($is_persistent)
    {
        $this->is_persistent = $is_persistent;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isResizeKeyboard()
    {
        return $this->resize_keyboard;
    }

    /**
     * @param boolean $resize_keyboard
     *
     * @return $this
     */
    public function setResizeKeyboard($resize_keyboard)
    {
        $this->resize_keyboard = $resize_keyboard;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isOneTimeKeyboard()
    {
        return $this->one_time_keyboard;
    }

    /**
     * @param boolean $one_time_keyboard
     *
     * @return $this
     */
    public function setOneTimeKeyboard($one_time_keyboard)
    {
        $this->one_time_keyboard = $one_time_keyboard;

        return $this;
    }

    /**
     * @return string
     */
    public function getInputFieldPlaceholder()
    {
        return $this->input_field_placeholder;
    }

    /**
     * @param string $input_field_placeholder
     *
     * @return $this
     */
    public function setInputFieldPlaceholder($input_field_placeholder)
    {
        $this->input_field_placeholder = $input_field_placeholder;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSelective()
    {
        return $this->selective;
    }

    /**
     * @param boolean $selective
     *
     * @return $this
     */
    public function setSelective($selective)
    {
        $this->selective = $selective;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isForceReply()
    {
        return $this->force_reply;
    }

    /**
     * @param boolean $force_reply
     *
     * @return $this
     */
    public function setForceReply($force_reply)
    {
        $this->force_reply = $force_reply;

        return $this;
    }

    /**
     * Alias of isIsPersistent()
     *
     * @return boolean
     */
    public function isPersistent()
    {
        return $this->is_persistent;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarArrayAndSet('keyboard', false, KeyboardButton::class, 2);

        $this->checkVarAndSet('is_persistent', true);
        $this->checkVarAndSet('resize_keyboard', true);
        $this->checkVarAndSet('one_time_keyboard', true);
        $this->checkVarAndSet('input_field_placeholder', true);
        $this->checkVarAndSet('selective', true);
        $this->checkVarAndSet('force_reply', true);
    }
}
