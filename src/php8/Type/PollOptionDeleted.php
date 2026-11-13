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
 * Describes a service message about an option deleted from a poll.
 *
 * @see     https://core.telegram.org/bots/api#polloptiondeleted
 *
 * @package Telegram\Type
 */
class PollOptionDeleted extends Generic
{
    /**
     * Optional. Message containing the poll from which the option was deleted, if known. Note that the Message object
     * in this field will not contain the reply_to_message field even if it itself is a reply.
     *
     * @var MaybeInaccessibleMessage
     */
    protected MaybeInaccessibleMessage|stdClass|null $poll_message = null;

    /**
     * Unique identifier of the deleted option
     *
     * @var string
     */
    protected ?string $option_persistent_id = null;

    /**
     * Option text
     *
     * @var string
     */
    protected ?string $option_text = null;

    /**
     * Optional. Special entities that appear in the option_text
     *
     * @var MessageEntity[]
     */
    protected ?array $option_text_entities = null;

    /**
     * @return MaybeInaccessibleMessage
     */
    public function getPollMessage(): MaybeInaccessibleMessage|stdClass|null
    {
        return $this->poll_message;
    }

    /**
     * @param MaybeInaccessibleMessage $poll_message
     *
     * @return $this
     */
    public function setPollMessage(MaybeInaccessibleMessage|stdClass|null $poll_message): static
    {
        $this->poll_message = $poll_message;

        return $this;
    }

    /**
     * @return string
     */
    public function getOptionPersistentId(): ?string
    {
        return $this->option_persistent_id;
    }

    /**
     * @param string $option_persistent_id
     *
     * @return $this
     */
    public function setOptionPersistentId(?string $option_persistent_id): static
    {
        $this->option_persistent_id = $option_persistent_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getOptionText(): ?string
    {
        return $this->option_text;
    }

    /**
     * @param string $option_text
     *
     * @return $this
     */
    public function setOptionText(?string $option_text): static
    {
        $this->option_text = $option_text;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getOptionTextEntities(): ?array
    {
        return $this->option_text_entities;
    }

    /**
     * @param MessageEntity[] $option_text_entities
     *
     * @return $this
     */
    public function setOptionTextEntities(?array $option_text_entities): static
    {
        $this->option_text_entities = $option_text_entities;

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
        $this->checkVarAndSet('option_persistent_id');
        $this->checkVarAndSet('option_text');

        $this->checkVarAndSet('poll_message', true, MaybeInaccessibleMessage::class);
        $this->checkVarArrayAndSet('option_text_entities', true, MessageEntity::class);
    }
}
