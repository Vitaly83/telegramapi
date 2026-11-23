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
 * This object represents an incoming callback query from a callback button in an inline keyboard or in a rich message.
 * If the button that originated the query belongs to a message sent by the bot, the field message will be present,
 * unless the field inline_message_id is used instead as specified by the parameter callback_query_mode of the method
 * setMySettings. If the button belongs to a message sent via the bot (in inline mode), the field inline_message_id will
 * be present. Exactly one of the fields data or game_short_name will be present.
 *
 * NOTE: After the user presses a callback button, Telegram clients will display a progress bar until you call
 * answerCallbackQuery. It is, therefore, necessary to react by calling answerCallbackQuery even if no notification to
 * the user is needed (e.g., without specifying any of the optional parameters).
 *
 * @see     https://core.telegram.org/bots/api#callbackquery
 * @see     https://core.telegram.org/bots/features#inline-keyboards
 * @see     https://core.telegram.org/bots/api#inline-mode
 *
 * @package Telegram\Type
 */
class CallbackQuery extends Generic
{
    /**
     * Unique identifier for this query
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Sender
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Optional. Message sent by the bot with the callback button that originated the query
     *
     * @var MaybeInaccessibleMessage
     */
    protected MaybeInaccessibleMessage|stdClass|null $message = null;

    /**
     * Optional. Identifier of the message sent via the bot in inline mode, that originated the query. Can also be
     * present for messages sent by the bot, depending on the parameter callback_query_mode of the method setMySettings.
     *
     * @var string
     */
    protected ?string $inline_message_id = null;

    /**
     * Global identifier, uniquely corresponding to the chat to which the message with the callback button was sent.
     * Useful for high scores in games.
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var string
     */
    protected ?string $chat_instance = null;

    /**
     * Optional. Data associated with the callback button. Be aware that the message originated the query can contain no
     * callback buttons with this data.
     *
     * @var string
     */
    protected ?string $data = null;

    /**
     * Optional. Short name of a Game to be returned, serves as the unique identifier for the game
     *
     * @var string
     */
    protected ?string $game_short_name = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return User
     */
    public function getFrom(): ?User
    {
        return $this->from;
    }

    /**
     * @param User $from
     *
     * @return $this
     */
    public function setFrom(?User $from): static
    {
        $this->from = $from;

        return $this;
    }

    /**
     * @return MaybeInaccessibleMessage
     */
    public function getMessage(): MaybeInaccessibleMessage|stdClass|null
    {
        return $this->message;
    }

    /**
     * @param MaybeInaccessibleMessage $message
     *
     * @return $this
     */
    public function setMessage(MaybeInaccessibleMessage|stdClass|null $message): static
    {
        $this->message = $message;

        return $this;
    }

    /**
     * @return string
     */
    public function getInlineMessageId(): ?string
    {
        return $this->inline_message_id;
    }

    /**
     * @param string $inline_message_id
     *
     * @return $this
     */
    public function setInlineMessageId(?string $inline_message_id): static
    {
        $this->inline_message_id = $inline_message_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getChatInstance(): ?string
    {
        return $this->chat_instance;
    }

    /**
     * @param string $chat_instance
     *
     * @return $this
     */
    public function setChatInstance(?string $chat_instance): static
    {
        $this->chat_instance = $chat_instance;

        return $this;
    }

    /**
     * @return string
     */
    public function getData(): ?string
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData(?string $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getGameShortName(): ?string
    {
        return $this->game_short_name;
    }

    /**
     * @param string $game_short_name
     *
     * @return $this
     */
    public function setGameShortName(?string $game_short_name): static
    {
        $this->game_short_name = $game_short_name;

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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('chat_instance');

        $this->checkVarAndSet('message', true, MaybeInaccessibleMessage::class);
        $this->checkVarAndSet('inline_message_id', true);
        $this->checkVarAndSet('data', true);
        $this->checkVarAndSet('game_short_name', true);
    }
}
