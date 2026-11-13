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
 * Represents the rights of a business bot.
 *
 * @see     https://core.telegram.org/bots/api#businessbotrights
 *
 * @package Telegram\Type
 */
class BusinessBotRights extends Generic
{
    /**
     * Optional. True, if the bot can send and edit messages in the private chats that had incoming messages in the last
     * 24 hours
     *
     * @var boolean
     */
    protected ?bool $can_reply = null;

    /**
     * Optional. True, if the bot can mark incoming private messages as read
     *
     * @var boolean
     */
    protected ?bool $can_read_messages = null;

    /**
     * Optional. True, if the bot can delete messages sent by the bot
     *
     * @var boolean
     */
    protected ?bool $can_delete_sent_messages = null;

    /**
     * Optional. True, if the bot can delete all private messages in managed chats
     *
     * @var boolean
     */
    protected ?bool $can_delete_all_messages = null;

    /**
     * Optional. True, if the bot can edit the first and last name of the business account
     *
     * @var boolean
     */
    protected ?bool $can_edit_name = null;

    /**
     * Optional. True, if the bot can edit the bio of the business account
     *
     * @var boolean
     */
    protected ?bool $can_edit_bio = null;

    /**
     * Optional. True, if the bot can edit the profile photo of the business account
     *
     * @var boolean
     */
    protected ?bool $can_edit_profile_photo = null;

    /**
     * Optional. True, if the bot can edit the username of the business account
     *
     * @var boolean
     */
    protected ?bool $can_edit_username = null;

    /**
     * Optional. True, if the bot can change the privacy settings pertaining to gifts for the business account
     *
     * @var boolean
     */
    protected ?bool $can_change_gift_settings = null;

    /**
     * Optional. True, if the bot can view gifts and the amount of Telegram Stars owned by the business account
     *
     * @var boolean
     */
    protected ?bool $can_view_gifts_and_stars = null;

    /**
     * Optional. True, if the bot can convert regular gifts owned by the business account to Telegram Stars
     *
     * @var boolean
     */
    protected ?bool $can_convert_gifts_to_stars = null;

    /**
     * Optional. True, if the bot can transfer and upgrade gifts owned by the business account
     *
     * @var boolean
     */
    protected ?bool $can_transfer_and_upgrade_gifts = null;

    /**
     * Optional. True, if the bot can transfer Telegram Stars received by the business account to its own account, or
     * use them to upgrade and transfer gifts
     *
     * @var boolean
     */
    protected ?bool $can_transfer_stars = null;

    /**
     * Optional. True, if the bot can post, edit and delete stories on behalf of the business account
     *
     * @var boolean
     */
    protected ?bool $can_manage_stories = null;

    /**
     * @return boolean
     */
    public function isCanReply(): ?bool
    {
        return $this->can_reply;
    }

    /**
     * @param boolean $can_reply
     *
     * @return $this
     */
    public function setCanReply(?bool $can_reply): static
    {
        $this->can_reply = $can_reply;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanReadMessages(): ?bool
    {
        return $this->can_read_messages;
    }

    /**
     * @param boolean $can_read_messages
     *
     * @return $this
     */
    public function setCanReadMessages(?bool $can_read_messages): static
    {
        $this->can_read_messages = $can_read_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteSentMessages(): ?bool
    {
        return $this->can_delete_sent_messages;
    }

    /**
     * @param boolean $can_delete_sent_messages
     *
     * @return $this
     */
    public function setCanDeleteSentMessages(?bool $can_delete_sent_messages): static
    {
        $this->can_delete_sent_messages = $can_delete_sent_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteAllMessages(): ?bool
    {
        return $this->can_delete_all_messages;
    }

    /**
     * @param boolean $can_delete_all_messages
     *
     * @return $this
     */
    public function setCanDeleteAllMessages(?bool $can_delete_all_messages): static
    {
        $this->can_delete_all_messages = $can_delete_all_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditName(): ?bool
    {
        return $this->can_edit_name;
    }

    /**
     * @param boolean $can_edit_name
     *
     * @return $this
     */
    public function setCanEditName(?bool $can_edit_name): static
    {
        $this->can_edit_name = $can_edit_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditBio(): ?bool
    {
        return $this->can_edit_bio;
    }

    /**
     * @param boolean $can_edit_bio
     *
     * @return $this
     */
    public function setCanEditBio(?bool $can_edit_bio): static
    {
        $this->can_edit_bio = $can_edit_bio;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditProfilePhoto(): ?bool
    {
        return $this->can_edit_profile_photo;
    }

    /**
     * @param boolean $can_edit_profile_photo
     *
     * @return $this
     */
    public function setCanEditProfilePhoto(?bool $can_edit_profile_photo): static
    {
        $this->can_edit_profile_photo = $can_edit_profile_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditUsername(): ?bool
    {
        return $this->can_edit_username;
    }

    /**
     * @param boolean $can_edit_username
     *
     * @return $this
     */
    public function setCanEditUsername(?bool $can_edit_username): static
    {
        $this->can_edit_username = $can_edit_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanChangeGiftSettings(): ?bool
    {
        return $this->can_change_gift_settings;
    }

    /**
     * @param boolean $can_change_gift_settings
     *
     * @return $this
     */
    public function setCanChangeGiftSettings(?bool $can_change_gift_settings): static
    {
        $this->can_change_gift_settings = $can_change_gift_settings;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanViewGiftsAndStars(): ?bool
    {
        return $this->can_view_gifts_and_stars;
    }

    /**
     * @param boolean $can_view_gifts_and_stars
     *
     * @return $this
     */
    public function setCanViewGiftsAndStars(?bool $can_view_gifts_and_stars): static
    {
        $this->can_view_gifts_and_stars = $can_view_gifts_and_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanConvertGiftsToStars(): ?bool
    {
        return $this->can_convert_gifts_to_stars;
    }

    /**
     * @param boolean $can_convert_gifts_to_stars
     *
     * @return $this
     */
    public function setCanConvertGiftsToStars(?bool $can_convert_gifts_to_stars): static
    {
        $this->can_convert_gifts_to_stars = $can_convert_gifts_to_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanTransferAndUpgradeGifts(): ?bool
    {
        return $this->can_transfer_and_upgrade_gifts;
    }

    /**
     * @param boolean $can_transfer_and_upgrade_gifts
     *
     * @return $this
     */
    public function setCanTransferAndUpgradeGifts(?bool $can_transfer_and_upgrade_gifts): static
    {
        $this->can_transfer_and_upgrade_gifts = $can_transfer_and_upgrade_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanTransferStars(): ?bool
    {
        return $this->can_transfer_stars;
    }

    /**
     * @param boolean $can_transfer_stars
     *
     * @return $this
     */
    public function setCanTransferStars(?bool $can_transfer_stars): static
    {
        $this->can_transfer_stars = $can_transfer_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageStories(): ?bool
    {
        return $this->can_manage_stories;
    }

    /**
     * @param boolean $can_manage_stories
     *
     * @return $this
     */
    public function setCanManageStories(?bool $can_manage_stories): static
    {
        $this->can_manage_stories = $can_manage_stories;

        return $this;
    }

    /**
     * Alias of isCanReply()
     *
     * @return boolean
     */
    public function canReply(): ?bool
    {
        return $this->can_reply;
    }

    /**
     * Alias of isCanReadMessages()
     *
     * @return boolean
     */
    public function canReadMessages(): ?bool
    {
        return $this->can_read_messages;
    }

    /**
     * Alias of isCanDeleteSentMessages()
     *
     * @return boolean
     */
    public function canDeleteSentMessages(): ?bool
    {
        return $this->can_delete_sent_messages;
    }

    /**
     * Alias of isCanDeleteAllMessages()
     *
     * @return boolean
     */
    public function canDeleteAllMessages(): ?bool
    {
        return $this->can_delete_all_messages;
    }

    /**
     * Alias of isCanEditName()
     *
     * @return boolean
     */
    public function canEditName(): ?bool
    {
        return $this->can_edit_name;
    }

    /**
     * Alias of isCanEditBio()
     *
     * @return boolean
     */
    public function canEditBio(): ?bool
    {
        return $this->can_edit_bio;
    }

    /**
     * Alias of isCanEditProfilePhoto()
     *
     * @return boolean
     */
    public function canEditProfilePhoto(): ?bool
    {
        return $this->can_edit_profile_photo;
    }

    /**
     * Alias of isCanEditUsername()
     *
     * @return boolean
     */
    public function canEditUsername(): ?bool
    {
        return $this->can_edit_username;
    }

    /**
     * Alias of isCanChangeGiftSettings()
     *
     * @return boolean
     */
    public function canChangeGiftSettings(): ?bool
    {
        return $this->can_change_gift_settings;
    }

    /**
     * Alias of isCanViewGiftsAndStars()
     *
     * @return boolean
     */
    public function canViewGiftsAndStars(): ?bool
    {
        return $this->can_view_gifts_and_stars;
    }

    /**
     * Alias of isCanConvertGiftsToStars()
     *
     * @return boolean
     */
    public function canConvertGiftsToStars(): ?bool
    {
        return $this->can_convert_gifts_to_stars;
    }

    /**
     * Alias of isCanTransferAndUpgradeGifts()
     *
     * @return boolean
     */
    public function canTransferAndUpgradeGifts(): ?bool
    {
        return $this->can_transfer_and_upgrade_gifts;
    }

    /**
     * Alias of isCanTransferStars()
     *
     * @return boolean
     */
    public function canTransferStars(): ?bool
    {
        return $this->can_transfer_stars;
    }

    /**
     * Alias of isCanManageStories()
     *
     * @return boolean
     */
    public function canManageStories(): ?bool
    {
        return $this->can_manage_stories;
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
        $this->checkVarAndSet('can_reply', true);
        $this->checkVarAndSet('can_read_messages', true);
        $this->checkVarAndSet('can_delete_sent_messages', true);
        $this->checkVarAndSet('can_delete_all_messages', true);
        $this->checkVarAndSet('can_edit_name', true);
        $this->checkVarAndSet('can_edit_bio', true);
        $this->checkVarAndSet('can_edit_profile_photo', true);
        $this->checkVarAndSet('can_edit_username', true);
        $this->checkVarAndSet('can_change_gift_settings', true);
        $this->checkVarAndSet('can_view_gifts_and_stars', true);
        $this->checkVarAndSet('can_convert_gifts_to_stars', true);
        $this->checkVarAndSet('can_transfer_and_upgrade_gifts', true);
        $this->checkVarAndSet('can_transfer_stars', true);
        $this->checkVarAndSet('can_manage_stories', true);
    }
}
