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
 * This object describes an HTML widget.
 *
 * @see     https://core.telegram.org/bots/api#widget
 * @see     https://core.telegram.org/bots/widgets
 *
 * @package Telegram\Type
 */
class Widget extends Generic
{
    /**
     * Optional. Unique identifier of the shared widget, which can be used to send the widget again using the method
     * sendSharedWidget; omitted if the widget isn't shared
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Optional. Width of the widget in logical pixels; omitted if the widget must occupy the whole width of the message
     * bubble
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Optional. Height of the widget in logical pixels; omitted if the height of the widget isn't fixed
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * HTML code of the widget
     *
     * @var string
     */
    protected ?string $html = null;

    /**
     * Optional. Public data of the widget, which is available wherever the widget is shown. All messages with a shared
     * widget have the same public data.
     *
     * @var string
     */
    protected ?string $public_data = null;

    /**
     * Optional. Data of the widget, which is specific to the message
     *
     * @var string
     */
    protected ?string $chat_data = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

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
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('html');

        $this->checkVarAndSet('id', true);
        $this->checkVarAndSet('width', true);
        $this->checkVarAndSet('height', true);
        $this->checkVarAndSet('public_data', true);
        $this->checkVarAndSet('chat_data', true);
    }
}
