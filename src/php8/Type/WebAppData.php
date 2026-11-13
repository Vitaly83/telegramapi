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
 * Describes data sent from a Web App to the bot.
 *
 * @see     https://core.telegram.org/bots/api#webappdata
 * @see     https://core.telegram.org/bots/webapps
 *
 * @package Telegram\Type
 */
class WebAppData extends Generic
{
    /**
     * The data. Be aware that a bad client can send arbitrary data in this field.
     *
     * @var string
     */
    protected ?string $data = null;

    /**
     * Text of the web_app keyboard button from which the Web App was opened. Be aware that a bad client can send
     * arbitrary data in this field.
     *
     * @var string
     */
    protected ?string $button_text = null;

    /**
     * @return string
     */
    public function getData(): ?string
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData(?string $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getButtonText(): ?string
    {
        return $this->button_text;
    }

    /**
     * @param string $button_text
     *
     * @return $this
     */
    public function setButtonText(?string $button_text): static
    {
        $this->button_text = $button_text;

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
        $this->checkVarAndSet('data');
        $this->checkVarAndSet('button_text');
    }
}
