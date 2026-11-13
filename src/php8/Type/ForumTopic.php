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
 * This object represents a forum topic.
 *
 * @see     https://core.telegram.org/bots/api#forumtopic
 *
 * @package Telegram\Type
 */
class ForumTopic extends Generic
{
    /**
     * Unique identifier of the forum topic
     *
     * @var integer
     */
    protected ?int $message_thread_id = null;

    /**
     * Name of the topic
     *
     * @var string
     */
    protected ?string $name = null;

    /**
     * Color of the topic icon in RGB format
     *
     * @var integer
     */
    protected ?int $icon_color = null;

    /**
     * Optional. Unique identifier of the custom emoji shown as the topic icon
     *
     * @var string
     */
    protected ?string $icon_custom_emoji_id = null;

    /**
     * Optional. True, if the name of the topic wasn't specified explicitly by its creator and likely needs to be
     * changed by the bot
     *
     * @var boolean
     */
    protected ?bool $is_name_implicit = null;

    /**
     * @return integer
     */
    public function getMessageThreadId(): ?int
    {
        return $this->message_thread_id;
    }

    /**
     * @param integer $message_thread_id
     *
     * @return $this
     */
    public function setMessageThreadId(?int $message_thread_id): static
    {
        $this->message_thread_id = $message_thread_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string $name
     *
     * @return $this
     */
    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return integer
     */
    public function getIconColor(): ?int
    {
        return $this->icon_color;
    }

    /**
     * @param integer $icon_color
     *
     * @return $this
     */
    public function setIconColor(?int $icon_color): static
    {
        $this->icon_color = $icon_color;

        return $this;
    }

    /**
     * @return string
     */
    public function getIconCustomEmojiId(): ?string
    {
        return $this->icon_custom_emoji_id;
    }

    /**
     * @param string $icon_custom_emoji_id
     *
     * @return $this
     */
    public function setIconCustomEmojiId(?string $icon_custom_emoji_id): static
    {
        $this->icon_custom_emoji_id = $icon_custom_emoji_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsNameImplicit(): ?bool
    {
        return $this->is_name_implicit;
    }

    /**
     * @param boolean $is_name_implicit
     *
     * @return $this
     */
    public function setIsNameImplicit(?bool $is_name_implicit): static
    {
        $this->is_name_implicit = $is_name_implicit;

        return $this;
    }

    /**
     * Alias of isIsNameImplicit()
     *
     * @return boolean
     */
    public function isNameImplicit(): ?bool
    {
        return $this->is_name_implicit;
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
        $this->checkVarAndSet('message_thread_id');
        $this->checkVarAndSet('name');
        $this->checkVarAndSet('icon_color');

        $this->checkVarAndSet('icon_custom_emoji_id', true);
        $this->checkVarAndSet('is_name_implicit', true);
    }
}
