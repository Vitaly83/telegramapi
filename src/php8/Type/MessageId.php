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
 * This object represents a unique message identifier.
 *
 * @see     https://core.telegram.org/bots/api#messageid
 *
 * @package Telegram\Type
 */
class MessageId extends Generic
{
    /**
     * Unique message identifier. In specific instances (e.g., message containing a video sent to a big chat), the
     * server might automatically schedule a message instead of sending it immediately. In such cases, this field will
     * be 0 and the relevant message will be unusable until it is actually sent.
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * @return integer
     */
    public function getMessageId(): ?int
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId(?int $message_id): static
    {
        $this->message_id = $message_id;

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
        $this->checkVarAndSet('message_id');
    }
}
