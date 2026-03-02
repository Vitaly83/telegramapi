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
 * Represents a chat member that is under certain restrictions in the chat. Supergroups only.
 *
 * @see     https://core.telegram.org/bots/api#chatmemberrestricted
 * @see     https://core.telegram.org/bots/api#chatmember
 *
 * @package Telegram\Type
 */
class ChatMemberRestricted extends ChatMember
{
    /**
     * The member's status in the chat, always “restricted”
     *
     * @var string
     */
    protected $status = self::STATUS_RESTRICTED;

    /**
     * Information about the user
     *
     * @var User
     */
    protected $user;

    /**
     * True, if the user is a member of the chat at the moment of the request
     *
     * @var boolean
     */
    protected $is_member;

    /**
     * True, if the user is allowed to change the chat title, photo and other settings
     *
     * @var boolean
     */
    protected $can_change_info;

    /**
     * True, if the user is allowed to invite new users to the chat
     *
     * @var boolean
     */
    protected $can_invite_users;

    /**
     * True, if the user is allowed to pin messages
     *
     * @var boolean
     */
    protected $can_pin_messages;

    /**
     * True, if the user is allowed to create forum topics
     *
     * @var boolean
     */
    protected $can_manage_topics;

    /**
     * True, if the user is allowed to send text messages, contacts, locations and venues
     *
     * @var boolean
     */
    protected $can_send_messages;

    /**
     * True, if the user is allowed to send audios
     *
     * @var boolean
     */
    protected $can_send_audios;

    /**
     * True, if the user is allowed to send documents
     *
     * @var boolean
     */
    protected $can_send_documents;

    /**
     * True, if the user is allowed to send photos
     *
     * @var boolean
     */
    protected $can_send_photos;

    /**
     * True, if the user is allowed to send videos
     *
     * @var boolean
     */
    protected $can_send_videos;

    /**
     * True, if the user is allowed to send video notes
     *
     * @var boolean
     */
    protected $can_send_video_notes;

    /**
     * True, if the user is allowed to send voice notes
     *
     * @var boolean
     */
    protected $can_send_voice_notes;

    /**
     * True, if the user is allowed to send polls
     *
     * @var boolean
     */
    protected $can_send_polls;

    /**
     * True, if the user is allowed to send animations, games, stickers and use inline bots
     *
     * @var boolean
     */
    protected $can_send_other_messages;

    /**
     * True, if the user is allowed to add web page previews to their messages
     *
     * @var boolean
     */
    protected $can_add_web_page_previews;

    /**
     * Date when restrictions will be lifted for this user; unix time. If 0, then the user is restricted forever
     *
     * @var integer
     */
    protected $until_date;

    /**
     * Optional. Tag of the member
     *
     * @var string
     */
    protected $tag;

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param User $user
     *
     * @return $this
     */
    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsMember()
    {
        return $this->is_member;
    }

    /**
     * @param boolean $is_member
     *
     * @return $this
     */
    public function setIsMember($is_member)
    {
        $this->is_member = $is_member;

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
     * @return boolean
     */
    public function isCanManageTopics()
    {
        return $this->can_manage_topics;
    }

    /**
     * @param boolean $can_manage_topics
     *
     * @return $this
     */
    public function setCanManageTopics($can_manage_topics)
    {
        $this->can_manage_topics = $can_manage_topics;

        return $this;
    }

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
    public function isCanSendAudios()
    {
        return $this->can_send_audios;
    }

    /**
     * @param boolean $can_send_audios
     *
     * @return $this
     */
    public function setCanSendAudios($can_send_audios)
    {
        $this->can_send_audios = $can_send_audios;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendDocuments()
    {
        return $this->can_send_documents;
    }

    /**
     * @param boolean $can_send_documents
     *
     * @return $this
     */
    public function setCanSendDocuments($can_send_documents)
    {
        $this->can_send_documents = $can_send_documents;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPhotos()
    {
        return $this->can_send_photos;
    }

    /**
     * @param boolean $can_send_photos
     *
     * @return $this
     */
    public function setCanSendPhotos($can_send_photos)
    {
        $this->can_send_photos = $can_send_photos;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVideos()
    {
        return $this->can_send_videos;
    }

    /**
     * @param boolean $can_send_videos
     *
     * @return $this
     */
    public function setCanSendVideos($can_send_videos)
    {
        $this->can_send_videos = $can_send_videos;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVideoNotes()
    {
        return $this->can_send_video_notes;
    }

    /**
     * @param boolean $can_send_video_notes
     *
     * @return $this
     */
    public function setCanSendVideoNotes($can_send_video_notes)
    {
        $this->can_send_video_notes = $can_send_video_notes;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVoiceNotes()
    {
        return $this->can_send_voice_notes;
    }

    /**
     * @param boolean $can_send_voice_notes
     *
     * @return $this
     */
    public function setCanSendVoiceNotes($can_send_voice_notes)
    {
        $this->can_send_voice_notes = $can_send_voice_notes;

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
     * @return integer
     */
    public function getUntilDate()
    {
        return $this->until_date;
    }

    /**
     * @param integer $until_date
     *
     * @return $this
     */
    public function setUntilDate($until_date)
    {
        $this->until_date = $until_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getTag()
    {
        return $this->tag;
    }

    /**
     * @param string $tag
     *
     * @return $this
     */
    public function setTag($tag)
    {
        $this->tag = $tag;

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
        //$this->checkVarAndSet('status');
        $this->checkVarAndSet('user', false, User::class);
        $this->checkVarAndSet('is_member');
        $this->checkVarAndSet('can_change_info');
        $this->checkVarAndSet('can_invite_users');
        $this->checkVarAndSet('can_pin_messages');
        $this->checkVarAndSet('can_manage_topics');
        $this->checkVarAndSet('can_send_messages');
        $this->checkVarAndSet('can_send_audios');
        $this->checkVarAndSet('can_send_documents');
        $this->checkVarAndSet('can_send_photos');
        $this->checkVarAndSet('can_send_videos');
        $this->checkVarAndSet('can_send_video_notes');
        $this->checkVarAndSet('can_send_voice_notes');
        $this->checkVarAndSet('can_send_polls');
        $this->checkVarAndSet('can_send_other_messages');
        $this->checkVarAndSet('can_add_web_page_previews');
        $this->checkVarAndSet('until_date');

        $this->checkVarAndSet('tag', true);
    }
}
