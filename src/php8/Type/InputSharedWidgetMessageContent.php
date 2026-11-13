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
 * Represents the content of a message with a shared widget to be sent as the result of an inline query. Currently,
 * widgets can't be sent in response to inline queries in the production environment.
 *
 * @see     https://core.telegram.org/bots/api#inputsharedwidgetmessagecontent
 *
 * @package Telegram\Type
 */
class InputSharedWidgetMessageContent extends InputMessageContent
{
    /**
     * Unique identifier of the shared widget created by the bot
     *
     * @var string
     */
    protected ?string $widget_id = null;

    /**
     * Optional. Data of the widget, which is specific to the message, 0-1024 bytes
     *
     * @var string
     */
    protected ?string $chat_data = null;

    /**
     * Optional. Widget caption, 0-1024 characters after entities parsing
     *
     * @var string
     */
    protected ?string $caption = null;

    /**
     * Optional. Mode for parsing entities in the widget caption. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $parse_mode = null;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var MessageEntity[]
     */
    protected ?array $caption_entities = null;

    /**
     * Optional. Pass True if the caption must be shown above the widget
     *
     * @var boolean
     */
    protected ?bool $show_caption_above_media = null;

    /**
     * @return string
     */
    public function getWidgetId(): ?string
    {
        return $this->widget_id;
    }

    /**
     * @param string $widget_id
     *
     * @return $this
     */
    public function setWidgetId(?string $widget_id): static
    {
        $this->widget_id = $widget_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getChatData(): ?string
    {
        return $this->chat_data;
    }

    /**
     * @param string $chat_data
     *
     * @return $this
     */
    public function setChatData(?string $chat_data): static
    {
        $this->chat_data = $chat_data;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption(?string $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode(): ?string
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return $this
     */
    public function setParseMode(?string $parse_mode): static
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities(): ?array
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities(?array $caption_entities): static
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia(): ?bool
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia(?bool $show_caption_above_media): static
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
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
        $this->checkVarAndSet('widget_id');

        $this->checkVarAndSet('chat_data', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
    }
}
