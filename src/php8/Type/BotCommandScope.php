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
 * This object represents the scope to which bot commands are applied. Currently, the following 7 scopes are supported:
 *  - BotCommandScopeDefault
 *  - BotCommandScopeAllPrivateChats
 *  - BotCommandScopeAllGroupChats
 *  - BotCommandScopeAllChatAdministrators
 *  - BotCommandScopeChat
 *  - BotCommandScopeChatAdministrators
 *  - BotCommandScopeChatMember
 *
 * @see     https://core.telegram.org/bots/api#botcommandscope
 *
 * @package Telegram\Type
 */
abstract class BotCommandScope extends Generic
{
    const string TYPE_DEFAULT                 = 'default';
    const string TYPE_ALL_PRIVATE_CHATS       = 'all_private_chats';
    const string TYPE_ALL_GROUP_CHATS         = 'all_group_chats';
    const string TYPE_ALL_CHAT_ADMINISTRATORS = 'all_chat_administrators';
    const string TYPE_CHAT                    = 'chat';
    const string TYPE_CHAT_ADMINISTRATORS     = 'chat_administrators';
    const string TYPE_CHAT_MEMBER             = 'chat_member';

    /**
     * Scope type
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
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
        if (!$data instanceof stdClass || !isset($data->type)) {
            return null;
        }

        switch ($data->type) {
            case self::TYPE_DEFAULT:
                return BotCommandScopeDefault::class;
            case self::TYPE_ALL_PRIVATE_CHATS:
                return BotCommandScopeAllPrivateChats::class;
            case self::TYPE_ALL_GROUP_CHATS:
                return BotCommandScopeAllGroupChats::class;
            case self::TYPE_ALL_CHAT_ADMINISTRATORS:
                return BotCommandScopeAllChatAdministrators::class;
            case self::TYPE_CHAT:
                return BotCommandScopeChat::class;
            case self::TYPE_CHAT_ADMINISTRATORS:
                return BotCommandScopeChatAdministrators::class;
            case self::TYPE_CHAT_MEMBER:
                return BotCommandScopeChatMember::class;
            default:
                return null;
        }
    }
}
