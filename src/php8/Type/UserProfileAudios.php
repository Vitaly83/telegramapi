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
 * This object represents the audios displayed on a user's profile.
 *
 * @see     https://core.telegram.org/bots/api#userprofileaudios
 *
 * @package Telegram\Type
 */
class UserProfileAudios extends Generic
{
    /**
     * Total number of profile audios for the target user
     *
     * @var integer
     */
    protected ?int $total_count = null;

    /**
     * Requested profile audios
     *
     * @var Audio[]
     */
    protected ?array $audios = null;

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
     * @return Audio[]
     */
    public function getAudios(): ?array
    {
        return $this->audios;
    }

    /**
     * @param Audio[] $audios
     *
     * @return $this
     */
    public function setAudios(?array $audios): static
    {
        $this->audios = $audios;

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
        $this->checkVarArrayAndSet('audios', false, Audio::class);
    }
}
