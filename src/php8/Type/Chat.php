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
 * This object represents a chat.
 *
 * @see     https://core.telegram.org/bots/api#chat
 *
 * @package Telegram\Type
 */
class Chat extends Generic
{
    const string TYPE_PRIVATE    = 'private';
    const string TYPE_GROUP      = 'group';
    const string TYPE_SUPERGROUP = 'supergroup';
    const string TYPE_CHANNEL    = 'channel';

    /**
     * Unique identifier for this chat. This number may have more than 32 significant bits and some programming
     * languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a
     * signed 64-bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    protected ?int $id = null;

    /**
     * Type of the chat, can be either “private”, “group”, “supergroup” or “channel”
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Optional. Title, for supergroups, channels and group chats
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Optional. Username, for private chats, supergroups and channels if available
     *
     * @var string
     */
    protected ?string $username = null;

    /**
     * Optional. First name of the other party in a private chat
     *
     * @var string
     */
    protected ?string $first_name = null;

    /**
     * Optional. Last name of the other party in a private chat
     *
     * @var string
     */
    protected ?string $last_name = null;

    /**
     * Optional. True, if the supergroup chat is a forum (has topics enabled)
     *
     * @see https://telegram.org/blog/topics-in-groups-collectible-usernames#topics-in-groups
     *
     * @var boolean
     */
    protected ?bool $is_forum = null;

    /**
     * Optional. True, if the chat is the direct messages chat of a channel
     *
     * @var boolean
     */
    protected ?bool $is_direct_messages = null;

    /**
     * @return integer
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @param integer $id
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @param string $username
     *
     * @return $this
     */
    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @return string
     */
    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    /**
     * @param string $first_name
     *
     * @return $this
     */
    public function setFirstName(?string $first_name): static
    {
        $this->first_name = $first_name;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    /**
     * @param string $last_name
     *
     * @return $this
     */
    public function setLastName(?string $last_name): static
    {
        $this->last_name = $last_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsForum(): ?bool
    {
        return $this->is_forum;
    }

    /**
     * @param boolean $is_forum
     *
     * @return $this
     */
    public function setIsForum(?bool $is_forum): static
    {
        $this->is_forum = $is_forum;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsDirectMessages(): ?bool
    {
        return $this->is_direct_messages;
    }

    /**
     * @param boolean $is_direct_messages
     *
     * @return $this
     */
    public function setIsDirectMessages(?bool $is_direct_messages): static
    {
        $this->is_direct_messages = $is_direct_messages;

        return $this;
    }

    /**
     * Alias of isIsForum()
     *
     * @return boolean
     */
    public function isForum(): ?bool
    {
        return $this->is_forum;
    }

    /**
     * Alias of isIsDirectMessages()
     *
     * @return boolean
     */
    public function isDirectMessages(): ?bool
    {
        return $this->is_direct_messages;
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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('type');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('username', true);
        $this->checkVarAndSet('first_name', true);
        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('is_forum', true);
        $this->checkVarAndSet('is_direct_messages', true);
    }
}
