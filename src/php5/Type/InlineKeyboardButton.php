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
 * This object represents one button of an inline keyboard. Exactly one of the fields other than text,
 * icon_custom_emoji_id, and style must be used to specify the type of the button.
 *
 * @see     https://core.telegram.org/bots/api#inlinekeyboardbutton
 *
 * @package Telegram\Type
 */
class InlineKeyboardButton extends Generic
{
    const STYLE_DANGER  = 'danger';
    const STYLE_SUCCESS = 'success';
    const STYLE_PRIMARY = 'primary';

    /**
     * Label text on the button
     *
     * @var string
     */
    protected $text;

    /**
     * Optional. Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots
     * that purchased additional usernames on Fragment or in the messages directly sent by the bot to private, group and
     * supergroup chats if the owner of the bot has a Telegram Premium subscription.
     *
     * @see https://fragment.com
     *
     * @var string
     */
    protected $icon_custom_emoji_id;

    /**
     * Optional. Style of the button. Must be one of “danger” (red), “success” (green) or “primary” (blue). If omitted,
     * then an app-specific style is used.
     *
     * @var string
     */
    protected $style;

    /**
     * Optional. HTTP or tg:// URL to be opened when the button is pressed. Links tg://user?id=<user_id> can be used to
     * mention a user by their identifier without using a username, if this is allowed by their privacy settings.
     *
     * @var string
     */
    protected $url;

    /**
     * Optional. Data to be sent in a callback query to the bot when the button is pressed, 1-64 bytes
     *
     * @var string
     */
    protected $callback_data;

    /**
     * Optional. Description of the Web App that will be launched when the user presses the button. The Web App will be
     * able to send an arbitrary message on behalf of the user using the method answerWebAppQuery. Available only in
     * private chats between a user and the bot. Not supported for messages sent on behalf of a business account and
     * ephemeral messages.
     *
     * @see https://core.telegram.org/bots/webapps
     *
     * @var WebAppInfo
     */
    protected $web_app;

    /**
     * Optional. An HTTPS URL used to automatically authorize the user. Can be used as a replacement for the Telegram
     * Login Widget. Not supported for ephemeral messages.
     *
     * @see https://core.telegram.org/widgets/login
     *
     * @var LoginUrl
     */
    protected $login_url;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats, open that chat and
     * insert the bot's username and the specified inline query in the input field. May be empty, in which case just the
     * bot's username will be inserted. Not supported for messages sent in channel direct messages chats and on behalf
     * of a business account.
     *
     * @var string
     */
    protected $switch_inline_query;

    /**
     * Optional. If set, pressing the button will insert the bot's username and the specified inline query in the
     * current chat's input field. May be empty, in which case only the bot's username will be inserted.
     * This offers a quick way for the user to open your bot in inline mode in the same chat - good for selecting
     * something from multiple options. Not supported in channels and for messages sent in channel direct messages chats
     * and on behalf of a business account.
     *
     * @var string
     */
    protected $switch_inline_query_current_chat;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats of the specified type,
     * open that chat and insert the bot's username and the specified inline query in the input field. Not supported for
     * messages sent in channel direct messages chats and on behalf of a business account.
     *
     * @var SwitchInlineQueryChosenChat
     */
    protected $switch_inline_query_chosen_chat;

    /**
     * Optional. Description of the button that copies the specified text to the clipboard
     *
     * @var CopyTextButton
     */
    protected $copy_text;

    /**
     * Optional. Description of the game that will be launched when the user presses the button.
     * NOTE: This type of button must always be the first button in the first row.
     *
     * @var CallbackGame
     */
    protected $callback_game;

    /**
     * Optional. Specify True, to send a Pay button. Substrings “⭐” and “XTR” in the buttons's text will be replaced
     * with a Telegram Star icon.
     * NOTE: This type of button must always be the first button in the first row and can only be used in invoice
     * messages.
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var boolean
     */
    protected $pay;

    /**
     * Optional. If set, then the button is disabled and does nothing
     *
     * @var DisabledButton
     */
    protected $disabled;

    /**
     * @return string
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string $text
     *
     * @return $this
     */
    public function setText($text)
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return string
     */
    public function getIconCustomEmojiId()
    {
        return $this->icon_custom_emoji_id;
    }

    /**
     * @param string $icon_custom_emoji_id
     *
     * @return $this
     */
    public function setIconCustomEmojiId($icon_custom_emoji_id)
    {
        $this->icon_custom_emoji_id = $icon_custom_emoji_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getStyle()
    {
        return $this->style;
    }

    /**
     * @param string $style
     *
     * @return $this
     */
    public function setStyle($style)
    {
        $this->style = $style;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getCallbackData()
    {
        return $this->callback_data;
    }

    /**
     * @param string $callback_data
     *
     * @return $this
     */
    public function setCallbackData($callback_data)
    {
        $this->callback_data = $callback_data;

        return $this;
    }

    /**
     * @return WebAppInfo
     */
    public function getWebApp()
    {
        return $this->web_app;
    }

    /**
     * @param WebAppInfo $web_app
     *
     * @return $this
     */
    public function setWebApp($web_app)
    {
        $this->web_app = $web_app;

        return $this;
    }

    /**
     * @return LoginUrl
     */
    public function getLoginUrl()
    {
        return $this->login_url;
    }

    /**
     * @param LoginUrl $login_url
     *
     * @return $this
     */
    public function setLoginUrl($login_url)
    {
        $this->login_url = $login_url;

        return $this;
    }

    /**
     * @return string
     */
    public function getSwitchInlineQuery()
    {
        return $this->switch_inline_query;
    }

    /**
     * @param string $switch_inline_query
     *
     * @return $this
     */
    public function setSwitchInlineQuery($switch_inline_query)
    {
        $this->switch_inline_query = $switch_inline_query;

        return $this;
    }

    /**
     * @return string
     */
    public function getSwitchInlineQueryCurrentChat()
    {
        return $this->switch_inline_query_current_chat;
    }

    /**
     * @param string $switch_inline_query_current_chat
     *
     * @return $this
     */
    public function setSwitchInlineQueryCurrentChat($switch_inline_query_current_chat)
    {
        $this->switch_inline_query_current_chat = $switch_inline_query_current_chat;

        return $this;
    }

    /**
     * @return SwitchInlineQueryChosenChat
     */
    public function getSwitchInlineQueryChosenChat()
    {
        return $this->switch_inline_query_chosen_chat;
    }

    /**
     * @param SwitchInlineQueryChosenChat $switch_inline_query_chosen_chat
     *
     * @return $this
     */
    public function setSwitchInlineQueryChosenChat($switch_inline_query_chosen_chat)
    {
        $this->switch_inline_query_chosen_chat = $switch_inline_query_chosen_chat;

        return $this;
    }

    /**
     * @return CopyTextButton
     */
    public function getCopyText()
    {
        return $this->copy_text;
    }

    /**
     * @param CopyTextButton $copy_text
     *
     * @return $this
     */
    public function setCopyText($copy_text)
    {
        $this->copy_text = $copy_text;

        return $this;
    }

    /**
     * @return CallbackGame
     */
    public function getCallbackGame()
    {
        return $this->callback_game;
    }

    /**
     * @param CallbackGame $callback_game
     *
     * @return $this
     */
    public function setCallbackGame($callback_game)
    {
        $this->callback_game = $callback_game;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPay()
    {
        return $this->pay;
    }

    /**
     * @param boolean $pay
     *
     * @return $this
     */
    public function setPay($pay)
    {
        $this->pay = $pay;

        return $this;
    }

    /**
     * @return DisabledButton
     */
    public function getDisabled()
    {
        return $this->disabled;
    }

    /**
     * @param DisabledButton $disabled
     *
     * @return $this
     */
    public function setDisabled($disabled)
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
    protected function _check()
    {
        $this->checkVarAndSet('text');

        $this->checkVarAndSet('icon_custom_emoji_id', true);
        $this->checkVarAndSet('style', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('callback_data', true);
        $this->checkVarAndSet('web_app', true, WebAppInfo::class);
        $this->checkVarAndSet('login_url', true, LoginUrl::class);
        $this->checkVarAndSet('switch_inline_query', true);
        $this->checkVarAndSet('switch_inline_query_current_chat', true);
        $this->checkVarAndSet('switch_inline_query_chosen_chat', true, SwitchInlineQueryChosenChat::class);
        $this->checkVarAndSet('copy_text', true, CopyTextButton::class);
        $this->checkVarAndSet('callback_game', true, CallbackGame::class);
        $this->checkVarAndSet('pay', true);
        $this->checkVarAndSet('disabled', true, DisabledButton::class);
    }
}
