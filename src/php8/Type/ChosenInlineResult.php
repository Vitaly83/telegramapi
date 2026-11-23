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
 * Represents a result of an inline query that was chosen by the user and sent to their chat partner.
 *
 * Note: It is necessary to enable inline feedback via @BotFather or using the parameter
 * inline_feedback_share_denominator of the method setMySettings in order to receive these objects in updates.
 *
 * @see     https://core.telegram.org/bots/api#choseninlineresult
 * @see     https://core.telegram.org/bots/inline#collecting-feedback
 * @see     https://t.me/botfather
 *
 * @package Telegram\Type
 */
class ChosenInlineResult extends Generic
{
    /**
     * The unique identifier for the result that was chosen
     *
     * @var string
     */
    protected ?string $result_id = null;

    /**
     * The user that chose the result
     *
     * @var User
     */
    protected ?User $from = null;

    /**
     * Optional. Sender location, only for bots that enabled user location requests via @BotFather or using the
     * parameter needs_inline_query_location of the method setMySettings
     *
     * @see https://t.me/botfather
     *
     * @var Location
     */
    protected ?Location $location = null;

    /**
     * Optional. Identifier of the sent inline message. Available only if there is an inline keyboard attached to the
     * message. Will be also received in callback queries and can be used to edit the message.
     *
     * @see https://core.telegram.org/bots/api#updating-messages
     *
     * @var string
     */
    protected ?string $inline_message_id = null;

    /**
     * The query that was used to obtain the result
     *
     * @var string
     */
    protected ?string $query = null;

    /**
     * @return string
     */
    public function getResultId(): ?string
    {
        return $this->result_id;
    }

    /**
     * @param string $result_id
     *
     * @return $this
     */
    public function setResultId(?string $result_id): static
    {
        $this->result_id = $result_id;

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
     * @return Location
     */
    public function getLocation(): ?Location
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation(?Location $location): static
    {
        $this->location = $location;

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
    public function getQuery(): ?string
    {
        return $this->query;
    }

    /**
     * @param string $query
     *
     * @return $this
     */
    public function setQuery(?string $query): static
    {
        $this->query = $query;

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
        $this->checkVarAndSet('result_id');
        $this->checkVarAndSet('from', false, User::class);
        $this->checkVarAndSet('query');

        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarAndSet('inline_message_id', true);
    }
}
