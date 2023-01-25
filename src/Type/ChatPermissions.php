<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2022 Vitaly Khatlamadzhiyan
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
     * Optional. True, if the user is allowed to create forum topics. If omitted defaults to the value of can_pin_messages
     *
     * @var boolean
     */
    protected $can_manage_topics;

    /**
     * @return boolean
     */
    public function isCanSendMessages()
    {
        return $this->can_send_messages;
    }

    /**
     * @param boolean $can_send_messages
     *
     * @return $this
     */
    public function setCanSendMessages($can_send_messages)
    {
        $this->can_send_messages = $can_send_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendMediaMessages()
    {
        return $this->can_send_media_messages;
    }

    /**
     * @param boolean $can_send_media_messages
     *
     * @return $this
     */
    public function setCanSendMediaMessages($can_send_media_messages)
    {
        $this->can_send_media_messages = $can_send_media_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPolls()
    {
        return $this->can_send_polls;
    }

    /**
     * @param boolean $can_send_polls
     *
     * @return $this
     */
    public function setCanSendPolls($can_send_polls)
    {
        $this->can_send_polls = $can_send_polls;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendOtherMessages()
    {
        return $this->can_send_other_messages;
    }

    /**
     * @param boolean $can_send_other_messages
     *
     * @return $this
     */
    public function setCanSendOtherMessages($can_send_other_messages)
    {
        $this->can_send_other_messages = $can_send_other_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanAddWebPagePreviews()
    {
        return $this->can_add_web_page_previews;
    }

    /**
     * @param boolean $can_add_web_page_previews
     *
     * @return $this
     */
    public function setCanAddWebPagePreviews($can_add_web_page_previews)
    {
        $this->can_add_web_page_previews = $can_add_web_page_previews;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanChangeInfo()
    {
        return $this->can_change_info;
    }

    /**
     * @param boolean $can_change_info
     *
     * @return $this
     */
    public function setCanChangeInfo($can_change_info)
    {
        $this->can_change_info = $can_change_info;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanInviteUsers()
    {
        return $this->can_invite_users;
    }

    /**
     * @param boolean $can_invite_users
     *
     * @return $this
     */
    public function setCanInviteUsers($can_invite_users)
    {
        $this->can_invite_users = $can_invite_users;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPinMessages()
    {
        return $this->can_pin_messages;
    }

    /**
     * @param boolean $can_pin_messages
     *
     * @return $this
     */
    public function setCanPinMessages($can_pin_messages)
    {
        $this->can_pin_messages = $can_pin_messages;

        return $this;
    }

    /**
     * @return bool
     */
    public function isCanManageTopics()
    {
        return $this->can_manage_topics;
    }

    /**
     * @param bool $can_manage_topics
     *
     * @return $this
     */
    public function setCanManageTopics($can_manage_topics)
    {
        $this->can_manage_topics = $can_manage_topics;

        return $this;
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
        $this->checkVarAndSet('can_manage_topics', true);
    }
}
