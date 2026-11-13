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

use stdClass;

/**
 * This object contains information about one member of a chat. Currently, the following 6 types of chat members are
 * supported:
 *  - ChatMemberOwner
 *  - ChatMemberAdministrator
 *  - ChatMemberMember
 *  - ChatMemberRestricted
 *  - ChatMemberLeft
 *  - ChatMemberBanned
 *
 * @see     https://core.telegram.org/bots/api#chatmember
 *
 * @package Telegram\Type
 */
abstract class ChatMember extends Generic
{
    const string STATUS_CREATOR       = 'creator';
    const string STATUS_ADMINISTRATOR = 'administrator';
    const string STATUS_MEMBER        = 'member';
    const string STATUS_RESTRICTED    = 'restricted';
    const string STATUS_LEFT          = 'left';
    const string STATUS_KICKED        = 'kicked';

    /**
     * The member's status in the chat
     *
     * @var string
     */
    protected ?string $status = null;

    /**
     * @return string
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass || !isset($data->status)) {
            return null;
        }

        switch ($data->status) {
            case self::STATUS_CREATOR:
                return ChatMemberOwner::class;
            case self::STATUS_ADMINISTRATOR:
                return ChatMemberAdministrator::class;
            case self::STATUS_MEMBER:
                return ChatMemberMember::class;
            case self::STATUS_RESTRICTED:
                return ChatMemberRestricted::class;
            case self::STATUS_LEFT:
                return ChatMemberLeft::class;
            case self::STATUS_KICKED:
                return ChatMemberBanned::class;
            default:
                return null;
        }
    }
}
