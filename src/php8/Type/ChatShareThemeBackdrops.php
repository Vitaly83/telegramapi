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
 * This object contains a list of backdrops, which can be used as the background of a theme of the screen for sharing a
 * link to a user or a chat.
 *
 * @see     https://core.telegram.org/bots/api#chatsharethemebackdrops
 *
 * @package Telegram\Type
 */
class ChatShareThemeBackdrops extends Generic
{
    /**
     * The list of backdrops
     *
     * @var ChatShareThemeBackdrop[]
     */
    protected ?array $backdrops = null;

    /**
     * @return ChatShareThemeBackdrop[]
     */
    public function getBackdrops(): ?array
    {
        return $this->backdrops;
    }

    /**
     * @param ChatShareThemeBackdrop[] $backdrops
     *
     * @return $this
     */
    public function setBackdrops(?array $backdrops): static
    {
        $this->backdrops = $backdrops;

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
        $this->checkVarArrayAndSet('backdrops', false, ChatShareThemeBackdrop::class);
    }
}
