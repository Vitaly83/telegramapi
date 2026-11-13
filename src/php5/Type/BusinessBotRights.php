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
    protected $can_reply;

    /**
     * Optional. True, if the bot can mark incoming private messages as read
     *
     * @var boolean
     */
    protected $can_read_messages;

    /**
     * Optional. True, if the bot can delete messages sent by the bot
     *
     * @var boolean
     */
    protected $can_delete_sent_messages;

    /**
     * Optional. True, if the bot can delete all private messages in managed chats
     *
     * @var boolean
     */
    protected $can_delete_all_messages;

    /**
     * Optional. True, if the bot can edit the first and last name of the business account
     *
     * @var boolean
     */
    protected $can_edit_name;

    /**
     * Optional. True, if the bot can edit the bio of the business account
     *
     * @var boolean
     */
    protected $can_edit_bio;

    /**
     * Optional. True, if the bot can edit the profile photo of the business account
     *
     * @var boolean
     */
    protected $can_edit_profile_photo;

    /**
     * Optional. True, if the bot can edit the username of the business account
     *
     * @var boolean
     */
    protected $can_edit_username;

    /**
     * Optional. True, if the bot can change the privacy settings pertaining to gifts for the business account
     *
     * @var boolean
     */
    protected $can_change_gift_settings;

    /**
     * Optional. True, if the bot can view gifts and the amount of Telegram Stars owned by the business account
     *
     * @var boolean
     */
    protected $can_view_gifts_and_stars;

    /**
     * Optional. True, if the bot can convert regular gifts owned by the business account to Telegram Stars
     *
     * @var boolean
     */
    protected $can_convert_gifts_to_stars;

    /**
     * Optional. True, if the bot can transfer and upgrade gifts owned by the business account
     *
     * @var boolean
     */
    protected $can_transfer_and_upgrade_gifts;

    /**
     * Optional. True, if the bot can transfer Telegram Stars received by the business account to its own account, or
     * use them to upgrade and transfer gifts
     *
     * @var boolean
     */
    protected $can_transfer_stars;

    /**
     * Optional. True, if the bot can post, edit and delete stories on behalf of the business account
     *
     * @var boolean
     */
    protected $can_manage_stories;

    /**
     * @return boolean
     */
    public function isCanReply()
    {
        return $this->can_reply;
    }

    /**
     * @param boolean $can_reply
     *
     * @return $this
     */
    public function setCanReply($can_reply)
    {
        $this->can_reply = $can_reply;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanReadMessages()
    {
        return $this->can_read_messages;
    }

    /**
     * @param boolean $can_read_messages
     *
     * @return $this
     */
    public function setCanReadMessages($can_read_messages)
    {
        $this->can_read_messages = $can_read_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteSentMessages()
    {
        return $this->can_delete_sent_messages;
    }

    /**
     * @param boolean $can_delete_sent_messages
     *
     * @return $this
     */
    public function setCanDeleteSentMessages($can_delete_sent_messages)
    {
        $this->can_delete_sent_messages = $can_delete_sent_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanDeleteAllMessages()
    {
        return $this->can_delete_all_messages;
    }

    /**
     * @param boolean $can_delete_all_messages
     *
     * @return $this
     */
    public function setCanDeleteAllMessages($can_delete_all_messages)
    {
        $this->can_delete_all_messages = $can_delete_all_messages;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditName()
    {
        return $this->can_edit_name;
    }

    /**
     * @param boolean $can_edit_name
     *
     * @return $this
     */
    public function setCanEditName($can_edit_name)
    {
        $this->can_edit_name = $can_edit_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditBio()
    {
        return $this->can_edit_bio;
    }

    /**
     * @param boolean $can_edit_bio
     *
     * @return $this
     */
    public function setCanEditBio($can_edit_bio)
    {
        $this->can_edit_bio = $can_edit_bio;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditProfilePhoto()
    {
        return $this->can_edit_profile_photo;
    }

    /**
     * @param boolean $can_edit_profile_photo
     *
     * @return $this
     */
    public function setCanEditProfilePhoto($can_edit_profile_photo)
    {
        $this->can_edit_profile_photo = $can_edit_profile_photo;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanEditUsername()
    {
        return $this->can_edit_username;
    }

    /**
     * @param boolean $can_edit_username
     *
     * @return $this
     */
    public function setCanEditUsername($can_edit_username)
    {
        $this->can_edit_username = $can_edit_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanChangeGiftSettings()
    {
        return $this->can_change_gift_settings;
    }

    /**
     * @param boolean $can_change_gift_settings
     *
     * @return $this
     */
    public function setCanChangeGiftSettings($can_change_gift_settings)
    {
        $this->can_change_gift_settings = $can_change_gift_settings;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanViewGiftsAndStars()
    {
        return $this->can_view_gifts_and_stars;
    }

    /**
     * @param boolean $can_view_gifts_and_stars
     *
     * @return $this
     */
    public function setCanViewGiftsAndStars($can_view_gifts_and_stars)
    {
        $this->can_view_gifts_and_stars = $can_view_gifts_and_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanConvertGiftsToStars()
    {
        return $this->can_convert_gifts_to_stars;
    }

    /**
     * @param boolean $can_convert_gifts_to_stars
     *
     * @return $this
     */
    public function setCanConvertGiftsToStars($can_convert_gifts_to_stars)
    {
        $this->can_convert_gifts_to_stars = $can_convert_gifts_to_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanTransferAndUpgradeGifts()
    {
        return $this->can_transfer_and_upgrade_gifts;
    }

    /**
     * @param boolean $can_transfer_and_upgrade_gifts
     *
     * @return $this
     */
    public function setCanTransferAndUpgradeGifts($can_transfer_and_upgrade_gifts)
    {
        $this->can_transfer_and_upgrade_gifts = $can_transfer_and_upgrade_gifts;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanTransferStars()
    {
        return $this->can_transfer_stars;
    }

    /**
     * @param boolean $can_transfer_stars
     *
     * @return $this
     */
    public function setCanTransferStars($can_transfer_stars)
    {
        $this->can_transfer_stars = $can_transfer_stars;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCanManageStories()
    {
        return $this->can_manage_stories;
    }

    /**
     * @param boolean $can_manage_stories
     *
     * @return $this
     */
    public function setCanManageStories($can_manage_stories)
    {
        $this->can_manage_stories = $can_manage_stories;

        return $this;
    }

    /**
     * Alias of isCanReply()
     *
     * @return boolean
     */
    public function canReply()
    {
        return $this->can_reply;
    }

    /**
     * Alias of isCanReadMessages()
     *
     * @return boolean
     */
    public function canReadMessages()
    {
        return $this->can_read_messages;
    }

    /**
     * Alias of isCanDeleteSentMessages()
     *
     * @return boolean
     */
    public function canDeleteSentMessages()
    {
        return $this->can_delete_sent_messages;
    }

    /**
     * Alias of isCanDeleteAllMessages()
     *
     * @return boolean
     */
    public function canDeleteAllMessages()
    {
        return $this->can_delete_all_messages;
    }

    /**
     * Alias of isCanEditName()
     *
     * @return boolean
     */
    public function canEditName()
    {
        return $this->can_edit_name;
    }

    /**
     * Alias of isCanEditBio()
     *
     * @return boolean
     */
    public function canEditBio()
    {
        return $this->can_edit_bio;
    }

    /**
     * Alias of isCanEditProfilePhoto()
     *
     * @return boolean
     */
    public function canEditProfilePhoto()
    {
        return $this->can_edit_profile_photo;
    }

    /**
     * Alias of isCanEditUsername()
     *
     * @return boolean
     */
    public function canEditUsername()
    {
        return $this->can_edit_username;
    }

    /**
     * Alias of isCanChangeGiftSettings()
     *
     * @return boolean
     */
    public function canChangeGiftSettings()
    {
        return $this->can_change_gift_settings;
    }

    /**
     * Alias of isCanViewGiftsAndStars()
     *
     * @return boolean
     */
    public function canViewGiftsAndStars()
    {
        return $this->can_view_gifts_and_stars;
    }

    /**
     * Alias of isCanConvertGiftsToStars()
     *
     * @return boolean
     */
    public function canConvertGiftsToStars()
    {
        return $this->can_convert_gifts_to_stars;
    }

    /**
     * Alias of isCanTransferAndUpgradeGifts()
     *
     * @return boolean
     */
    public function canTransferAndUpgradeGifts()
    {
        return $this->can_transfer_and_upgrade_gifts;
    }

    /**
     * Alias of isCanTransferStars()
     *
     * @return boolean
     */
    public function canTransferStars()
    {
        return $this->can_transfer_stars;
    }

    /**
     * Alias of isCanManageStories()
     *
     * @return boolean
     */
    public function canManageStories()
    {
        return $this->can_manage_stories;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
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
