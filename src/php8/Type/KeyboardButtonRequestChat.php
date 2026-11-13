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
 * This object defines the criteria used to request a suitable chat. Information about the selected chat will be shared
 * with the bot when the corresponding button is pressed. The bot will be granted requested rights in the chat if
 * appropriate. More about requesting chats ».
 *
 * @see     https://core.telegram.org/bots/api#keyboardbuttonrequestchat
 * @see     https://core.telegram.org/bots/features#chat-and-user-selection
 *
 * @package Telegram\Type
 */
class KeyboardButtonRequestChat extends Generic
{
    /**
     * Signed 32-bit identifier of the request, which will be received back in the ChatShared object. Must be unique
     * within the message.
     *
     * @var integer
     */
    protected ?int $request_id = null;

    /**
     * Pass True to request a channel chat, pass False to request a group or a supergroup chat
     *
     * @var boolean
     */
    protected ?bool $chat_is_channel = null;

    /**
     * Optional. Pass True to request a forum supergroup, pass False to request a non-forum chat. If not specified, no
     * additional restrictions are applied.
     *
     * @var boolean
     */
    protected ?bool $chat_is_forum = null;

    /**
     * Optional. Pass True to request a supergroup or a channel with a username, pass False to request a chat without a
     * username. If not specified, no additional restrictions are applied.
     *
     * @var boolean
     */
    protected ?bool $chat_has_username = null;

    /**
     * Optional. Pass True to request a chat owned by the user. Otherwise, no additional restrictions are applied.
     *
     * @var boolean
     */
    protected ?bool $chat_is_created = null;

    /**
     * Optional. A JSON-serialized object listing the required administrator rights of the user in the chat. The rights
     * must be a superset of bot_administrator_rights. If not specified, no additional restrictions are applied.
     *
     * @var ChatAdministratorRights
     */
    protected ?ChatAdministratorRights $user_administrator_rights = null;

    /**
     * Optional. A JSON-serialized object listing the required administrator rights of the bot in the chat. The rights
     * must be a subset of user_administrator_rights. If not specified, no additional restrictions are applied.
     *
     * @var ChatAdministratorRights
     */
    protected ?ChatAdministratorRights $bot_administrator_rights = null;

    /**
     * Optional. Pass True to request a chat with the bot as a member. Otherwise, no additional restrictions are
     * applied.
     *
     * @var boolean
     */
    protected ?bool $bot_is_member = null;

    /**
     * Optional. Pass True to request the chat's title
     *
     * @var boolean
     */
    protected ?bool $request_title = null;

    /**
     * Optional. Pass True to request the chat's username
     *
     * @var boolean
     */
    protected ?bool $request_username = null;

    /**
     * Optional. Pass True to request the chat's photo
     *
     * @var boolean
     */
    protected ?bool $request_photo = null;

    /**
     * @return integer
     */
    public function getRequestId(): ?int
    {
        return $this->request_id;
    }

    /**
     * @param integer $request_id
     *
     * @return $this
     */
    public function setRequestId(?int $request_id): static
    {
        $this->request_id = $request_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChatIsChannel(): ?bool
    {
        return $this->chat_is_channel;
    }

    /**
     * @param boolean $chat_is_channel
     *
     * @return $this
     */
    public function setChatIsChannel(?bool $chat_is_channel): static
    {
        $this->chat_is_channel = $chat_is_channel;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChatIsForum(): ?bool
    {
        return $this->chat_is_forum;
    }

    /**
     * @param boolean $chat_is_forum
     *
     * @return $this
     */
    public function setChatIsForum(?bool $chat_is_forum): static
    {
        $this->chat_is_forum = $chat_is_forum;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChatHasUsername(): ?bool
    {
        return $this->chat_has_username;
    }

    /**
     * @param boolean $chat_has_username
     *
     * @return $this
     */
    public function setChatHasUsername(?bool $chat_has_username): static
    {
        $this->chat_has_username = $chat_has_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isChatIsCreated(): ?bool
    {
        return $this->chat_is_created;
    }

    /**
     * @param boolean $chat_is_created
     *
     * @return $this
     */
    public function setChatIsCreated(?bool $chat_is_created): static
    {
        $this->chat_is_created = $chat_is_created;

        return $this;
    }

    /**
     * @return ChatAdministratorRights
     */
    public function getUserAdministratorRights(): ?ChatAdministratorRights
    {
        return $this->user_administrator_rights;
    }

    /**
     * @param ChatAdministratorRights $user_administrator_rights
     *
     * @return $this
     */
    public function setUserAdministratorRights(?ChatAdministratorRights $user_administrator_rights): static
    {
        $this->user_administrator_rights = $user_administrator_rights;

        return $this;
    }

    /**
     * @return ChatAdministratorRights
     */
    public function getBotAdministratorRights(): ?ChatAdministratorRights
    {
        return $this->bot_administrator_rights;
    }

    /**
     * @param ChatAdministratorRights $bot_administrator_rights
     *
     * @return $this
     */
    public function setBotAdministratorRights(?ChatAdministratorRights $bot_administrator_rights): static
    {
        $this->bot_administrator_rights = $bot_administrator_rights;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isBotIsMember(): ?bool
    {
        return $this->bot_is_member;
    }

    /**
     * @param boolean $bot_is_member
     *
     * @return $this
     */
    public function setBotIsMember(?bool $bot_is_member): static
    {
        $this->bot_is_member = $bot_is_member;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestTitle(): ?bool
    {
        return $this->request_title;
    }

    /**
     * @param boolean $request_title
     *
     * @return $this
     */
    public function setRequestTitle(?bool $request_title): static
    {
        $this->request_title = $request_title;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestUsername(): ?bool
    {
        return $this->request_username;
    }

    /**
     * @param boolean $request_username
     *
     * @return $this
     */
    public function setRequestUsername(?bool $request_username): static
    {
        $this->request_username = $request_username;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestPhoto(): ?bool
    {
        return $this->request_photo;
    }

    /**
     * @param boolean $request_photo
     *
     * @return $this
     */
    public function setRequestPhoto(?bool $request_photo): static
    {
        $this->request_photo = $request_photo;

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
        $this->checkVarAndSet('request_id');
        $this->checkVarAndSet('chat_is_channel');

        $this->checkVarAndSet('chat_is_forum', true);
        $this->checkVarAndSet('chat_has_username', true);
        $this->checkVarAndSet('chat_is_created', true);
        $this->checkVarAndSet('user_administrator_rights', true, ChatAdministratorRights::class);
        $this->checkVarAndSet('bot_administrator_rights', true, ChatAdministratorRights::class);
        $this->checkVarAndSet('bot_is_member', true);
        $this->checkVarAndSet('request_title', true);
        $this->checkVarAndSet('request_username', true);
        $this->checkVarAndSet('request_photo', true);
    }
}
