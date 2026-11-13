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
 * @see     https://core.telegram.org/bots/api#ephemeralmessageparameters
 *
 * @package Telegram\Type
 */
class EphemeralMessageParameters extends Generic
{
    /**
     * Optional. Identifier of the user who will receive the message; required unless the message is sent as an
     * ephemeral reply to a callback query. If omitted, then the parameter chat_id of the method is ignored. If
     * specified together with callback_query_id, then it must be the identifier of the user who pressed the button.
     * Must be omitted for messages sent in chats where the bot isn't a member, unless the message is a reply to an
     * ephemeral message. It is not guaranteed that the user will receive the message, especially if they are offline.
     * See here for more details.
     *
     * @see https://core.telegram.org/bots/api#ephemeral-messages-and-commands
     *
     * @var integer
     */
    protected ?int $receiver_user_id = null;

    /**
     * Optional. Identifier of the callback query which triggered the message, if any. If specified and receiver_user_id
     * is omitted, then the message is sent as an ephemeral reply to the callback query and will be shown only to the
     * user who pressed the button. Ephemeral replies can't be sent to callback queries from messages in channel direct
     * messages chats. The bot must still answer the callback query using answerCallbackQuery.
     *
     * @var string
     */
    protected ?string $callback_query_id = null;

    /**
     * Optional. Pass True if the ephemeral message must be shown in place of the original message. Must be False for
     * callback queries from ephemeral messages, which must be edited using regular editEphemeralMessage… methods.
     *
     * @var boolean
     */
    protected ?bool $replace_callback_query_message = null;

    /**
     * @return integer
     */
    public function getReceiverUserId(): ?int
    {
        return $this->receiver_user_id;
    }

    /**
     * @param integer $receiver_user_id
     *
     * @return $this
     */
    public function setReceiverUserId(?int $receiver_user_id): static
    {
        $this->receiver_user_id = $receiver_user_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getCallbackQueryId(): ?string
    {
        return $this->callback_query_id;
    }

    /**
     * @param string $callback_query_id
     *
     * @return $this
     */
    public function setCallbackQueryId(?string $callback_query_id): static
    {
        $this->callback_query_id = $callback_query_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isReplaceCallbackQueryMessage(): ?bool
    {
        return $this->replace_callback_query_message;
    }

    /**
     * @param boolean $replace_callback_query_message
     *
     * @return $this
     */
    public function setReplaceCallbackQueryMessage(?bool $replace_callback_query_message): static
    {
        $this->replace_callback_query_message = $replace_callback_query_message;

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
        $this->checkVarAndSet('receiver_user_id', true);
        $this->checkVarAndSet('callback_query_id', true);
        $this->checkVarAndSet('replace_callback_query_message', true);
    }
}
