<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2022 Vitaly Khatlamadzhiyan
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

/**
 * This object represents the scope to which bot commands are applied. Currently, the following 7 scopes are supported:
 *  BotCommandScopeDefault
 *  BotCommandScopeAllPrivateChats
 *  BotCommandScopeAllGroupChats
 *  BotCommandScopeAllChatAdministrators
 *  BotCommandScopeChat
 *  BotCommandScopeChatAdministrators
 *  BotCommandScopeChatMember
 *
 * Determining list of commands
 * The following algorithm is used to determine the list of commands for a particular user viewing the bot menu. The
 * first list of commands which is set is returned:
 *
 * Commands in the chat with the bot
 *  botCommandScopeChat + language_code
 *  botCommandScopeChat
 *  botCommandScopeAllPrivateChats + language_code
 *  botCommandScopeAllPrivateChats
 *  botCommandScopeDefault + language_code
 *  botCommandScopeDefault
 *
 * Commands in group and supergroup chats
 *  botCommandScopeChatMember + language_code
 *  botCommandScopeChatMember
 *  botCommandScopeChatAdministrators + language_code (admins only)
 *  botCommandScopeChatAdministrators (admins only)
 *  botCommandScopeChat + language_code
 *  botCommandScopeChat
 *  botCommandScopeAllChatAdministrators + language_code (admins only)
 *  botCommandScopeAllChatAdministrators (admins only)
 *  botCommandScopeAllGroupChats + language_code
 *  botCommandScopeAllGroupChats
 *  botCommandScopeDefault + language_code
 *  botCommandScopeDefault
 *
 * @see     https://core.telegram.org/bots/api#botcommandscope
 *
 * @package Telegram\Type
 */
abstract class BotCommandScope extends Generic
{

}
