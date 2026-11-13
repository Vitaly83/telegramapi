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
 * Describes actions that a non-administrator user is allowed to take in a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatpermissions
 *
 * @package Telegram\Type
 */
class ChatPermissions extends Generic
{
    /**
     * Optional. True, if the user is allowed to send text messages, rich messages, contacts, giveaways, giveaway
     * winners, invoices, locations and venues
     *
     * @var boolean
     */
    protected ?bool $can_send_messages = null;

    /**
     * Optional. True, if the user is allowed to send audios
     *
     * @var boolean
     */
    protected ?bool $can_send_audios = null;

    /**
     * Optional. True, if the user is allowed to send documents
     *
     * @var boolean
     */
    protected ?bool $can_send_documents = null;

    /**
     * Optional. True, if the user is allowed to send photos
     *
     * @var boolean
     */
    protected ?bool $can_send_photos = null;

    /**
     * Optional. True, if the user is allowed to send videos
     *
     * @var boolean
     */
    protected ?bool $can_send_videos = null;

    /**
     * Optional. True, if the user is allowed to send video notes
     *
     * @var boolean
     */
    protected ?bool $can_send_video_notes = null;

    /**
     * Optional. True, if the user is allowed to send voice notes
     *
     * @var boolean
     */
    protected ?bool $can_send_voice_notes = null;

    /**
     * Optional. True, if the user is allowed to send polls and checklists
     *
     * @var boolean
     */
    protected ?bool $can_send_polls = null;

    /**
     * Optional. True, if the user is allowed to send animations, games, stickers, widgets and use inline bots
     *
     * @var boolean
     */
    protected ?bool $can_send_other_messages = null;

    /**
     * Optional. True, if the user is allowed to add web page previews to their messages
     *
     * @var boolean
     */
    protected ?bool $can_add_web_page_previews = null;

    /**
     * Optional. True, if the user is allowed to react to messages. If omitted, defaults to the value of
     * can_send_messages.
     *
     * @var boolean
     */
    protected ?bool $can_react_to_messages = null;

    /**
     * Optional. True, if the user is allowed to edit their own tag. If omitted, defaults to the value of
     * can_pin_messages.
     *
     * @var boolean
     */
    protected ?bool $can_edit_tag = null;

    /**
     * Optional. True, if the user is allowed to change the chat title, photo and other settings. Ignored in public
     * supergroups.
     *
     * @var boolean
     */
    protected ?bool $can_change_info = null;

    /**
     * Optional. True, if the user is allowed to invite new users to the chat
     *
     * @var boolean
     */
    protected ?bool $can_invite_users = null;

    /**
     * Optional. True, if the user is allowed to pin messages. Ignored in public supergroups.
     *
     * @var boolean
     */
    protected ?bool $can_pin_messages = null;

    /**
     * Optional. True, if the user is allowed to create forum topics. If omitted, defaults to the value of
     * can_pin_messages.
     *
     * @var boolean
     */
    protected ?bool $can_manage_topics = null;

    /**
     * @return boolean
     */
    public function isCanSendMessages(): ?bool
    {
        return $this->can_send_messages;
    }

    /**
     * @param boolean $can_send_messages
     *
     * @return $this
     */
    public function setCanSendMessages(?bool $can_send_messages): static
    {
        $this->can_send_messages = $can_send_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendAudios(): ?bool
    {
        return $this->can_send_audios;
    }

    /**
     * @param boolean $can_send_audios
     *
     * @return $this
     */
    public function setCanSendAudios(?bool $can_send_audios): static
    {
        $this->can_send_audios = $can_send_audios;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendDocuments(): ?bool
    {
        return $this->can_send_documents;
    }

    /**
     * @param boolean $can_send_documents
     *
     * @return $this
     */
    public function setCanSendDocuments(?bool $can_send_documents): static
    {
        $this->can_send_documents = $can_send_documents;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPhotos(): ?bool
    {
        return $this->can_send_photos;
    }

    /**
     * @param boolean $can_send_photos
     *
     * @return $this
     */
    public function setCanSendPhotos(?bool $can_send_photos): static
    {
        $this->can_send_photos = $can_send_photos;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVideos(): ?bool
    {
        return $this->can_send_videos;
    }

    /**
     * @param boolean $can_send_videos
     *
     * @return $this
     */
    public function setCanSendVideos(?bool $can_send_videos): static
    {
        $this->can_send_videos = $can_send_videos;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVideoNotes(): ?bool
    {
        return $this->can_send_video_notes;
    }

    /**
     * @param boolean $can_send_video_notes
     *
     * @return $this
     */
    public function setCanSendVideoNotes(?bool $can_send_video_notes): static
    {
        $this->can_send_video_notes = $can_send_video_notes;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendVoiceNotes(): ?bool
    {
        return $this->can_send_voice_notes;
    }

    /**
     * @param boolean $can_send_voice_notes
     *
     * @return $this
     */
    public function setCanSendVoiceNotes(?bool $can_send_voice_notes): static
    {
        $this->can_send_voice_notes = $can_send_voice_notes;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendPolls(): ?bool
    {
        return $this->can_send_polls;
    }

    /**
     * @param boolean $can_send_polls
     *
     * @return $this
     */
    public function setCanSendPolls(?bool $can_send_polls): static
    {
        $this->can_send_polls = $can_send_polls;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanSendOtherMessages(): ?bool
    {
        return $this->can_send_other_messages;
    }

    /**
     * @param boolean $can_send_other_messages
     *
     * @return $this
     */
    public function setCanSendOtherMessages(?bool $can_send_other_messages): static
    {
        $this->can_send_other_messages = $can_send_other_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanAddWebPagePreviews(): ?bool
    {
        return $this->can_add_web_page_previews;
    }

    /**
     * @param boolean $can_add_web_page_previews
     *
     * @return $this
     */
    public function setCanAddWebPagePreviews(?bool $can_add_web_page_previews): static
    {
        $this->can_add_web_page_previews = $can_add_web_page_previews;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanReactToMessages(): ?bool
    {
        return $this->can_react_to_messages;
    }

    /**
     * @param boolean $can_react_to_messages
     *
     * @return $this
     */
    public function setCanReactToMessages(?bool $can_react_to_messages): static
    {
        $this->can_react_to_messages = $can_react_to_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditTag(): ?bool
    {
        return $this->can_edit_tag;
    }

    /**
     * @param boolean $can_edit_tag
     *
     * @return $this
     */
    public function setCanEditTag(?bool $can_edit_tag): static
    {
        $this->can_edit_tag = $can_edit_tag;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanChangeInfo(): ?bool
    {
        return $this->can_change_info;
    }

    /**
     * @param boolean $can_change_info
     *
     * @return $this
     */
    public function setCanChangeInfo(?bool $can_change_info): static
    {
        $this->can_change_info = $can_change_info;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanInviteUsers(): ?bool
    {
        return $this->can_invite_users;
    }

    /**
     * @param boolean $can_invite_users
     *
     * @return $this
     */
    public function setCanInviteUsers(?bool $can_invite_users): static
    {
        $this->can_invite_users = $can_invite_users;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanPinMessages(): ?bool
    {
        return $this->can_pin_messages;
    }

    /**
     * @param boolean $can_pin_messages
     *
     * @return $this
     */
    public function setCanPinMessages(?bool $can_pin_messages): static
    {
        $this->can_pin_messages = $can_pin_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageTopics(): ?bool
    {
        return $this->can_manage_topics;
    }

    /**
     * @param boolean $can_manage_topics
     *
     * @return $this
     */
    public function setCanManageTopics(?bool $can_manage_topics): static
    {
        $this->can_manage_topics = $can_manage_topics;

        return $this;
    }

    /**
     * Alias of isCanSendMessages()
     *
     * @return boolean
     */
    public function canSendMessages(): ?bool
    {
        return $this->can_send_messages;
    }

    /**
     * Alias of isCanSendAudios()
     *
     * @return boolean
     */
    public function canSendAudios(): ?bool
    {
        return $this->can_send_audios;
    }

    /**
     * Alias of isCanSendDocuments()
     *
     * @return boolean
     */
    public function canSendDocuments(): ?bool
    {
        return $this->can_send_documents;
    }

    /**
     * Alias of isCanSendPhotos()
     *
     * @return boolean
     */
    public function canSendPhotos(): ?bool
    {
        return $this->can_send_photos;
    }

    /**
     * Alias of isCanSendVideos()
     *
     * @return boolean
     */
    public function canSendVideos(): ?bool
    {
        return $this->can_send_videos;
    }

    /**
     * Alias of isCanSendVideoNotes()
     *
     * @return boolean
     */
    public function canSendVideoNotes(): ?bool
    {
        return $this->can_send_video_notes;
    }

    /**
     * Alias of isCanSendVoiceNotes()
     *
     * @return boolean
     */
    public function canSendVoiceNotes(): ?bool
    {
        return $this->can_send_voice_notes;
    }

    /**
     * Alias of isCanSendPolls()
     *
     * @return boolean
     */
    public function canSendPolls(): ?bool
    {
        return $this->can_send_polls;
    }

    /**
     * Alias of isCanSendOtherMessages()
     *
     * @return boolean
     */
    public function canSendOtherMessages(): ?bool
    {
        return $this->can_send_other_messages;
    }

    /**
     * Alias of isCanAddWebPagePreviews()
     *
     * @return boolean
     */
    public function canAddWebPagePreviews(): ?bool
    {
        return $this->can_add_web_page_previews;
    }

    /**
     * Alias of isCanReactToMessages()
     *
     * @return boolean
     */
    public function canReactToMessages(): ?bool
    {
        return $this->can_react_to_messages;
    }

    /**
     * Alias of isCanEditTag()
     *
     * @return boolean
     */
    public function canEditTag(): ?bool
    {
        return $this->can_edit_tag;
    }

    /**
     * Alias of isCanChangeInfo()
     *
     * @return boolean
     */
    public function canChangeInfo(): ?bool
    {
        return $this->can_change_info;
    }

    /**
     * Alias of isCanInviteUsers()
     *
     * @return boolean
     */
    public function canInviteUsers(): ?bool
    {
        return $this->can_invite_users;
    }

    /**
     * Alias of isCanPinMessages()
     *
     * @return boolean
     */
    public function canPinMessages(): ?bool
    {
        return $this->can_pin_messages;
    }

    /**
     * Alias of isCanManageTopics()
     *
     * @return boolean
     */
    public function canManageTopics(): ?bool
    {
        return $this->can_manage_topics;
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
        $this->checkVarAndSet('can_send_messages', true);
        $this->checkVarAndSet('can_send_audios', true);
        $this->checkVarAndSet('can_send_documents', true);
        $this->checkVarAndSet('can_send_photos', true);
        $this->checkVarAndSet('can_send_videos', true);
        $this->checkVarAndSet('can_send_video_notes', true);
        $this->checkVarAndSet('can_send_voice_notes', true);
        $this->checkVarAndSet('can_send_polls', true);
        $this->checkVarAndSet('can_send_other_messages', true);
        $this->checkVarAndSet('can_add_web_page_previews', true);
        $this->checkVarAndSet('can_react_to_messages', true);
        $this->checkVarAndSet('can_edit_tag', true);
        $this->checkVarAndSet('can_change_info', true);
        $this->checkVarAndSet('can_invite_users', true);
        $this->checkVarAndSet('can_pin_messages', true);
        $this->checkVarAndSet('can_manage_topics', true);
    }
}
