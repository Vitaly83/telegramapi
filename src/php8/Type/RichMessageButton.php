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
use Telegram\Exception;

/**
 * This object represents a button in a RichMessage. Exactly one of the fields other than text and style must be used to
 * specify the type of the button.
 *
 * @see     https://core.telegram.org/bots/api#richmessagebutton
 *
 * @package Telegram\Type
 */
class RichMessageButton extends Generic
{
    const string STYLE_DANGER  = 'danger';
    const string STYLE_SUCCESS = 'success';
    const string STYLE_PRIMARY = 'primary';
    const string STYLE_LINK    = 'link';

    /**
     * Text of the button. May contain only plain text, RichTextCustomEmoji and RichTextDateTime entities.
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * Optional. Style of the button. Must be one of “danger”, “success”, “primary”, or “link” (the button is shown as a
     * regular link without borders). Apps may use theme-specific colors for the button background and text based on the
     * style. The style “link” is allowed only for callback buttons.
     *
     * @var string
     */
    protected ?string $style = null;

    /**
     * Optional. HTTP or tg:// URL to be opened when the button is pressed. Links tg://user?id=<user_id> can be used to
     * mention a user by their identifier without using a username, if this is allowed by their privacy settings.
     *
     * @var string
     */
    protected ?string $url = null;

    /**
     * Optional. Data to be sent in a callback query to the bot when the button is pressed, 1-64 bytes
     *
     * @var string
     */
    protected ?string $callback_data = null;

    /**
     * Optional. Description of the Web App that will be launched when the user presses the button. The Web App will be
     * able to send an arbitrary message on behalf of the user using the method answerWebAppQuery. Available only in
     * private chats between a user and the bot. Not supported for messages sent on behalf of a business account.
     *
     * @see https://core.telegram.org/bots/webapps
     *
     * @var WebAppInfo
     */
    protected ?WebAppInfo $web_app = null;

    /**
     * Optional. An HTTPS URL used to automatically authorize the user. Can be used as a replacement for the Telegram
     * Login Widget. Not supported for ephemeral messages.
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var LoginUrl
     */
    protected ?LoginUrl $login_url = null;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats, open that chat and
     * insert the bot's username and the specified inline query in the input field. May be empty, in which case just the
     * bot's username will be inserted. Not supported for messages sent in channel direct messages chats and on behalf
     * of a business account.
     *
     * @var string
     */
    protected ?string $switch_inline_query = null;

    /**
     * Optional. If set, pressing the button will insert the bot's username and the specified inline query in the
     * current chat's input field. May be empty, in which case only the bot's username will be inserted. Not supported
     * in channels and for messages sent in channel direct messages chats and on behalf of a business account.
     *
     * @var string
     */
    protected ?string $switch_inline_query_current_chat = null;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats of the specified type,
     * open that chat and insert the bot's username and the specified inline query in the input field. Not supported for
     * messages sent in channel direct messages chats and on behalf of a business account.
     *
     * @var SwitchInlineQueryChosenChat
     */
    protected ?SwitchInlineQueryChosenChat $switch_inline_query_chosen_chat = null;

    /**
     * Optional. A button that copies the specified text to the clipboard
     *
     * @var CopyTextButton
     */
    protected ?CopyTextButton $copy_text = null;

    /**
     * Optional. If set, then the button is disabled and does nothing
     *
     * @var DisabledButton
     */
    protected ?DisabledButton $disabled = null;

    /**
     * @return RichText
     */
    public function getText(): RichText|stdClass|null
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText(RichText|stdClass|null $text): static
    {
        $this->text = $text;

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
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getCallbackData(): ?string
    {
        return $this->callback_data;
    }

    /**
     * @param string $callback_data
     *
     * @return $this
     */
    public function setCallbackData(?string $callback_data): static
    {
        $this->callback_data = $callback_data;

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
     * @return LoginUrl
     */
    public function getLoginUrl(): ?LoginUrl
    {
        return $this->login_url;
    }

    /**
     * @param LoginUrl $login_url
     *
     * @return $this
     */
    public function setLoginUrl(?LoginUrl $login_url): static
    {
        $this->login_url = $login_url;

        return $this;
    }

    /**
     * @return string
     */
    public function getSwitchInlineQuery(): ?string
    {
        return $this->switch_inline_query;
    }

    /**
     * @param string $switch_inline_query
     *
     * @return $this
     */
    public function setSwitchInlineQuery(?string $switch_inline_query): static
    {
        $this->switch_inline_query = $switch_inline_query;

        return $this;
    }

    /**
     * @return string
     */
    public function getSwitchInlineQueryCurrentChat(): ?string
    {
        return $this->switch_inline_query_current_chat;
    }

    /**
     * @param string $switch_inline_query_current_chat
     *
     * @return $this
     */
    public function setSwitchInlineQueryCurrentChat(?string $switch_inline_query_current_chat): static
    {
        $this->switch_inline_query_current_chat = $switch_inline_query_current_chat;

        return $this;
    }

    /**
     * @return SwitchInlineQueryChosenChat
     */
    public function getSwitchInlineQueryChosenChat(): ?SwitchInlineQueryChosenChat
    {
        return $this->switch_inline_query_chosen_chat;
    }

    /**
     * @param SwitchInlineQueryChosenChat $switch_inline_query_chosen_chat
     *
     * @return $this
     */
    public function setSwitchInlineQueryChosenChat(
        ?SwitchInlineQueryChosenChat $switch_inline_query_chosen_chat
    ): static {
        $this->switch_inline_query_chosen_chat = $switch_inline_query_chosen_chat;

        return $this;
    }

    /**
     * @return CopyTextButton
     */
    public function getCopyText(): ?CopyTextButton
    {
        return $this->copy_text;
    }

    /**
     * @param CopyTextButton $copy_text
     *
     * @return $this
     */
    public function setCopyText(?CopyTextButton $copy_text): static
    {
        $this->copy_text = $copy_text;

        return $this;
    }

    /**
     * @return DisabledButton
     */
    public function getDisabled(): ?DisabledButton
    {
        return $this->disabled;
    }

    /**
     * @param DisabledButton $disabled
     *
     * @return $this
     */
    public function setDisabled(?DisabledButton $disabled): static
    {
        $this->disabled = $disabled;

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
        $this->checkVarAndSet('text', false, RichText::class);

        $this->checkVarAndSet('style', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('callback_data', true);
        $this->checkVarAndSet('web_app', true, WebAppInfo::class);
        $this->checkVarAndSet('login_url', true, LoginUrl::class);
        $this->checkVarAndSet('switch_inline_query', true);
        $this->checkVarAndSet('switch_inline_query_current_chat', true);
        $this->checkVarAndSet('switch_inline_query_chosen_chat', true, SwitchInlineQueryChosenChat::class);
        $this->checkVarAndSet('copy_text', true, CopyTextButton::class);
        $this->checkVarAndSet('disabled', true, DisabledButton::class);
    }
}
