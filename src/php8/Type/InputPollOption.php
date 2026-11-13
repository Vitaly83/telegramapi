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
 * This object contains information about one answer option in a poll to be sent.
 *
 * @see     https://core.telegram.org/bots/api#inputpolloption
 *
 * @package Telegram\Type
 */
class InputPollOption extends Generic
{
    /**
     * Option text, 1-100 characters
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Mode for parsing entities in the text. See formatting options for more details. Currently, only custom
     * emoji entities are allowed.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $text_parse_mode = null;

    /**
     * Optional. A JSON-serialized list of special entities that appear in the poll option text. It can be specified
     * instead of text_parse_mode.
     *
     * @var MessageEntity[]
     */
    protected ?array $text_entities = null;

    /**
     * Optional. Media added to the poll option
     *
     * @var InputPollOptionMedia
     */
    protected Generic|stdClass|null $media = null;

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
    public function getTextParseMode(): ?string
    {
        return $this->text_parse_mode;
    }

    /**
     * @param string $text_parse_mode
     *
     * @return $this
     */
    public function setTextParseMode(?string $text_parse_mode): static
    {
        $this->text_parse_mode = $text_parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getTextEntities(): ?array
    {
        return $this->text_entities;
    }

    /**
     * @param MessageEntity[] $text_entities
     *
     * @return $this
     */
    public function setTextEntities(?array $text_entities): static
    {
        $this->text_entities = $text_entities;

        return $this;
    }

    /**
     * @return InputPollOptionMedia
     */
    public function getMedia(): Generic|stdClass|null
    {
        return $this->media;
    }

    /**
     * @param InputPollOptionMedia $media
     *
     * @return $this
     */
    public function setMedia(Generic|stdClass|null $media): static
    {
        $this->media = $media;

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

        $this->checkVarAndSet('text_parse_mode', true);
        $this->checkVarArrayAndSet('text_entities', true, MessageEntity::class);
        $this->checkVarAndSet('media', true, InputPollOptionMedia::class);
    }
}
