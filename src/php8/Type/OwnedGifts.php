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
 * Contains the list of gifts received and owned by a user or a chat.
 *
 * @see     https://core.telegram.org/bots/api#ownedgifts
 *
 * @package Telegram\Type
 */
class OwnedGifts extends Generic
{
    /**
     * The total number of gifts owned by the user or the chat
     *
     * @var integer
     */
    protected ?int $total_count = null;

    /**
     * The list of gifts
     *
     * @var OwnedGift[]
     */
    protected ?array $gifts = null;

    /**
     * Optional. Offset for the next request. If empty, then there are no more results.
     *
     * @var string
     */
    protected ?string $next_offset = null;

    /**
     * @return integer
     */
    public function getTotalCount(): ?int
    {
        return $this->total_count;
    }

    /**
     * @param integer $total_count
     *
     * @return $this
     */
    public function setTotalCount(?int $total_count): static
    {
        $this->total_count = $total_count;

        return $this;
    }

    /**
     * @return OwnedGift[]
     */
    public function getGifts(): ?array
    {
        return $this->gifts;
    }

    /**
     * @param OwnedGift[] $gifts
     *
     * @return $this
     */
    public function setGifts(?array $gifts): static
    {
        $this->gifts = $gifts;

        return $this;
    }

    /**
     * @return string
     */
    public function getNextOffset(): ?string
    {
        return $this->next_offset;
    }

    /**
     * @param string $next_offset
     *
     * @return $this
     */
    public function setNextOffset(?string $next_offset): static
    {
        $this->next_offset = $next_offset;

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
        $this->checkVarAndSet('total_count');
        $this->checkVarArrayAndSet('gifts', false, OwnedGift::class);

        $this->checkVarAndSet('next_offset', true);
    }
}
