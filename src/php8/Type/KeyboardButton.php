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
 * This object represents one button of the reply keyboard. At most one of the fields other than text,
 * icon_custom_emoji_id, and style must be used to specify the type of the button. For simple text buttons, String can
 * be used instead of this object to specify the button text.
 *
 * @see     https://core.telegram.org/bots/api#keyboardbutton
 *
 * @package Telegram\Type
 */
class KeyboardButton extends Generic
{
    const string STYLE_DANGER  = 'danger';
    const string STYLE_SUCCESS = 'success';
    const string STYLE_PRIMARY = 'primary';

    /**
     * Text of the button. If none of the fields other than text, icon_custom_emoji_id, and style are used, it will be
     * sent as a message when the button is pressed.
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots
     * that purchased additional usernames on Fragment or in the messages directly sent by the bot to private, group and
     * supergroup chats if the owner of the bot has a Telegram Premium subscription.
     *
     * @see https://fragment.com
     *
     * @var string
     */
    protected ?string $icon_custom_emoji_id = null;

    /**
     * Optional. Style of the button. Must be one of “danger” (red), “success” (green) or “primary” (blue). If omitted,
     * then an app-specific style is used.
     *
     * @var string
     */
    protected ?string $style = null;

    /**
     * Optional. If specified, pressing the button will open a list of suitable users. Identifiers of selected users
     * will be sent to the bot in a “users_shared” service message. Available in private chats only.
     *
     * @var KeyboardButtonRequestUsers
     */
    protected ?KeyboardButtonRequestUsers $request_users = null;

    /**
     * Optional. If specified, pressing the button will open a list of suitable chats. Tapping on a chat will send its
     * identifier to the bot in a “chat_shared” service message. Available in private chats only.
     *
     * @var KeyboardButtonRequestChat
     */
    protected ?KeyboardButtonRequestChat $request_chat = null;

    /**
     * Optional. If specified, pressing the button will ask the user to create and share a bot that will be managed by
     * the current bot. Available for bots that enabled management of other bots in the @BotFather Mini App or using the
     * parameter can_manage_bots of the method setMySettings. Available in private chats only.
     *
     * @see https://t.me/BotFather
     *
     * @var KeyboardButtonRequestManagedBot
     */
    protected ?KeyboardButtonRequestManagedBot $request_managed_bot = null;

    /**
     * Optional. If True, the user's phone number will be sent as a contact when the button is pressed. Available in
     * private chats only.
     *
     * @var boolean
     */
    protected ?bool $request_contact = null;

    /**
     * Optional. If True, the user's current location will be sent when the button is pressed. Available in private
     * chats only.
     *
     * @var boolean
     */
    protected ?bool $request_location = null;

    /**
     * Optional. If specified, the user will be asked to create a poll and send it to the bot when the button is
     * pressed. Available in private chats only.
     *
     * @var KeyboardButtonPollType
     */
    protected ?KeyboardButtonPollType $request_poll = null;

    /**
     * Optional. If specified, the described Web App will be launched when the button is pressed. The Web App will be
     * able to send a “web_app_data” service message. Available in private chats only.
     *
     * @see https://core.telegram.org/bots/webapps
     *
     * @var WebAppInfo
     */
    protected ?WebAppInfo $web_app = null;

    /**
     * @return string
     */
    public function getText(): ?string
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return string
     */
    public function getIconCustomEmojiId(): ?string
    {
        return $this->icon_custom_emoji_id;
    }

    /**
     * @param string $icon_custom_emoji_id
     *
     * @return $this
     */
    public function setIconCustomEmojiId(?string $icon_custom_emoji_id): static
    {
        $this->icon_custom_emoji_id = $icon_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getStyle(): ?string
    {
        return $this->style;
    }

    /**
     * @param string $style
     *
     * @return $this
     */
    public function setStyle(?string $style): static
    {
        $this->style = $style;

        return $this;
    }

    /**
     * @return KeyboardButtonRequestUsers
     */
    public function getRequestUsers(): ?KeyboardButtonRequestUsers
    {
        return $this->request_users;
    }

    /**
     * @param KeyboardButtonRequestUsers $request_users
     *
     * @return $this
     */
    public function setRequestUsers(?KeyboardButtonRequestUsers $request_users): static
    {
        $this->request_users = $request_users;

        return $this;
    }

    /**
     * @return KeyboardButtonRequestChat
     */
    public function getRequestChat(): ?KeyboardButtonRequestChat
    {
        return $this->request_chat;
    }

    /**
     * @param KeyboardButtonRequestChat $request_chat
     *
     * @return $this
     */
    public function setRequestChat(?KeyboardButtonRequestChat $request_chat): static
    {
        $this->request_chat = $request_chat;

        return $this;
    }

    /**
     * @return KeyboardButtonRequestManagedBot
     */
    public function getRequestManagedBot(): ?KeyboardButtonRequestManagedBot
    {
        return $this->request_managed_bot;
    }

    /**
     * @param KeyboardButtonRequestManagedBot $request_managed_bot
     *
     * @return $this
     */
    public function setRequestManagedBot(?KeyboardButtonRequestManagedBot $request_managed_bot): static
    {
        $this->request_managed_bot = $request_managed_bot;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestContact(): ?bool
    {
        return $this->request_contact;
    }

    /**
     * @param boolean $request_contact
     *
     * @return $this
     */
    public function setRequestContact(?bool $request_contact): static
    {
        $this->request_contact = $request_contact;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isRequestLocation(): ?bool
    {
        return $this->request_location;
    }

    /**
     * @param boolean $request_location
     *
     * @return $this
     */
    public function setRequestLocation(?bool $request_location): static
    {
        $this->request_location = $request_location;

        return $this;
    }

    /**
     * @return KeyboardButtonPollType
     */
    public function getRequestPoll(): ?KeyboardButtonPollType
    {
        return $this->request_poll;
    }

    /**
     * @param KeyboardButtonPollType $request_poll
     *
     * @return $this
     */
    public function setRequestPoll(?KeyboardButtonPollType $request_poll): static
    {
        $this->request_poll = $request_poll;

        return $this;
    }

    /**
     * @return WebAppInfo
     */
    public function getWebApp(): ?WebAppInfo
    {
        return $this->web_app;
    }

    /**
     * @param WebAppInfo $web_app
     *
     * @return $this
     */
    public function setWebApp(?WebAppInfo $web_app): static
    {
        $this->web_app = $web_app;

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
        $this->checkVarAndSet('text');

        $this->checkVarAndSet('icon_custom_emoji_id', true);
        $this->checkVarAndSet('style', true);
        $this->checkVarAndSet('request_users', true, KeyboardButtonRequestUsers::class);
        $this->checkVarAndSet('request_chat', true, KeyboardButtonRequestChat::class);
        $this->checkVarAndSet('request_managed_bot', true, KeyboardButtonRequestManagedBot::class);
        $this->checkVarAndSet('request_contact', true);
        $this->checkVarAndSet('request_location', true);
        $this->checkVarAndSet('request_poll', true, KeyboardButtonPollType::class);
        $this->checkVarAndSet('web_app', true, WebAppInfo::class);
    }
}
