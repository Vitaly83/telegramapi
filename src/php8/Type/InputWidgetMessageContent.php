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
 * Represents the content of a message with an HTML widget to be sent as the result of an inline query. Currently,
 * widgets can't be sent in response to inline queries in the production environment.
 *
 * @see     https://core.telegram.org/bots/api#inputwidgetmessagecontent
 * @see     https://core.telegram.org/bots/widgets
 *
 * @package Telegram\Type
 */
class InputWidgetMessageContent extends InputMessageContent
{
    /**
     * HTML code of the widget, 1-32768 bytes. The code must not exceed 4096 bytes when compressed by zlib with the
     * maximum compression level.
     *
     * @var string
     */
    protected ?string $html = null;

    /**
     * Optional. Width of the widget in logical pixels; omit if the widget must occupy the whole width of the message
     * bubble. The width is clamped by the app to the range from 200 to the maximum width of the message bubble.
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Optional. Height of the widget in logical pixels; omit if the height of the widget isn't fixed. The height is
     * clamped by the app to the range 50-600.
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * Optional. Public data of the widget, 0-1024 bytes, which will be available wherever the widget is shown. If the
     * widget is shared, then all messages with it will have the same public data.
     *
     * @var string
     */
    protected ?string $public_data = null;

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
     * Optional. Pass True to allow the widget to send queries to the bot
     *
     * @var boolean
     */
    protected ?bool $allow_queries = null;

    /**
     * Optional. Pass True to create a shared widget. Each message sent from the result creates a separate shared
     * widget, whose identifier is received by the bot only in the field widget_id of queries from the widget. To send
     * an existing shared widget in response to an inline query, use InputSharedWidgetMessageContent instead.
     *
     * @var boolean
     */
    protected ?bool $is_shared = null;

    /**
     * @return string
     */
    public function getHtml(): ?string
    {
        return $this->html;
    }

    /**
     * @param string $html
     *
     * @return $this
     */
    public function setHtml(?string $html): static
    {
        $this->html = $html;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWidth(): ?int
    {
        return $this->width;
    }

    /**
     * @param integer $width
     *
     * @return $this
     */
    public function setWidth(?int $width): static
    {
        $this->width = $width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeight(): ?int
    {
        return $this->height;
    }

    /**
     * @param integer $height
     *
     * @return $this
     */
    public function setHeight(?int $height): static
    {
        $this->height = $height;

        return $this;
    }

    /**
     * @return string
     */
    public function getPublicData(): ?string
    {
        return $this->public_data;
    }

    /**
     * @param string $public_data
     *
     * @return $this
     */
    public function setPublicData(?string $public_data): static
    {
        $this->public_data = $public_data;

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
     * @return boolean
     */
    public function isAllowQueries(): ?bool
    {
        return $this->allow_queries;
    }

    /**
     * @param boolean $allow_queries
     *
     * @return $this
     */
    public function setAllowQueries(?bool $allow_queries): static
    {
        $this->allow_queries = $allow_queries;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsShared(): ?bool
    {
        return $this->is_shared;
    }

    /**
     * @param boolean $is_shared
     *
     * @return $this
     */
    public function setIsShared(?bool $is_shared): static
    {
        $this->is_shared = $is_shared;

        return $this;
    }

    /**
     * Alias of isIsShared()
     *
     * @return boolean
     */
    public function isShared(): ?bool
    {
        return $this->is_shared;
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
        $this->checkVarAndSet('html');

        $this->checkVarAndSet('width', true);
        $this->checkVarAndSet('height', true);
        $this->checkVarAndSet('public_data', true);
        $this->checkVarAndSet('chat_data', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('allow_queries', true);
        $this->checkVarAndSet('is_shared', true);
    }
}
