<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
 * Describes actions that a non-administrator user is allowed to take in a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatpermissions
 *
 * @package Telegram\Type
 */
class ChatPermissions extends Generic
{
    /**
     * Optional. True, if the user is allowed to send text messages, contacts, locations and venues
     *
     * @var boolean
     */
    protected $can_send_messages;

    /**
     * Optional. True, if the user is allowed to send audios, documents, photos, videos, video notes and voice notes,
     * implies can_send_messages
     *
     * @var boolean
     */
    protected $can_send_media_messages;

    /**
     * Optional. True, if the user is allowed to send polls, implies can_send_messages
     *
     * @var boolean
     */
    protected $can_send_polls;

    /**
     * Optional. True, if the user is allowed to send animations, games, stickers and use inline bots, implies
     * can_send_media_messages
     *
     * @var boolean
     */
    protected $can_send_other_messages;

    /**
     * Optional. True, if the user is allowed to add web page previews to their messages, implies
     * can_send_media_messages
     *
     * @var boolean
     */
    protected $can_add_web_page_previews;

    /**
     * Optional. True, if the user is allowed to change the chat title, photo and other settings. Ignored in public
     * supergroups
     *
     * @var boolean
     */
    protected $can_change_info;

    /**
     * Optional. True, if the user is allowed to invite new users to the chat
     *
     * @var boolean
     */
    protected $can_invite_users;

    /**
     * Optional. True, if the user is allowed to pin messages. Ignored in public supergroups
     *
     * @var boolean
     */
    protected $can_pin_messages;

    /**
     * @return bool
     */
    public function isCanSendMessages()
    {
        return $this->can_send_messages;
    }

    /**
     * @return bool
     */
    public function isCanSendMediaMessages()
    {
        return $this->can_send_media_messages;
    }

    /**
     * @return bool
     */
    public function isCanSendPolls()
    {
        return $this->can_send_polls;
    }

    /**
     * @return bool
     */
    public function isCanSendOtherMessages()
    {
        return $this->can_send_other_messages;
    }

    /**
     * @return bool
     */
    public function isCanAddWebPagePreviews()
    {
        return $this->can_add_web_page_previews;
    }

    /**
     * @return bool
     */
    public function isCanChangeInfo()
    {
        return $this->can_change_info;
    }

    /**
     * @return bool
     */
    public function isCanInviteUsers()
    {
        return $this->can_invite_users;
    }

    /**
     * @return bool
     */
    public function isCanPinMessages()
    {
        return $this->can_pin_messages;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    public function _check()
    {
        $this->checkVarAndSet('can_send_messages', true);
        $this->checkVarAndSet('can_send_media_messages', true);
        $this->checkVarAndSet('can_send_polls', true);
        $this->checkVarAndSet('can_send_other_messages', true);
        $this->checkVarAndSet('can_add_web_page_previews', true);
        $this->checkVarAndSet('can_change_info', true);
        $this->checkVarAndSet('can_invite_users', true);
        $this->checkVarAndSet('can_pin_messages', true);
    }
}
