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
 * This object contains information about the quoted part of a message that is replied to by the given message.
 *
 * @see     https://core.telegram.org/bots/api#textquote
 *
 * @package Telegram\Type
 */
class TextQuote extends Generic
{
    /**
     * Text of the quoted part of a message that is replied to by the given message; may be empty if the quote was
     * chosen from a rich message
     *
     * @var string
     */
    protected ?string $text = null;

    /**
     * Optional. Special entities that appear in the quote. Currently, only bold, italic, underline, strikethrough,
     * spoiler, custom_emoji, and date_time entities are kept in quotes.
     *
     * @var MessageEntity[]
     */
    protected ?array $entities = null;

    /**
     * Optional. Rich text of the quote if it was chosen from a rich message. May contain only plain text, RichTextBold,
     * RichTextItalic, RichTextUnderline, RichTextStrikethrough, RichTextSpoiler, RichTextSubscript,
     * RichTextSuperscript, RichTextDateTime, RichTextCustomEmoji, RichTextMathematicalExpression, and arrays of them.
     *
     * @var RichText[]
     */
    protected ?array $rich_texts = null;

    /**
     * Approximate quote position in the original message in UTF-16 code units as specified by the sender. For quotes
     * from rich messages, it is the position in the text formed by joining plain texts of all quotable texts of the
     * message, separated by line feeds.
     *
     * @var integer
     */
    protected ?int $position = null;

    /**
     * Optional. True, if the quote was chosen manually by the message sender. Otherwise, the quote was added
     * automatically by the server.
     *
     * @var boolean
     */
    protected ?bool $is_manual = null;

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
     * @return MessageEntity[]
     */
    public function getEntities(): ?array
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[] $entities
     *
     * @return $this
     */
    public function setEntities(?array $entities): static
    {
        $this->entities = $entities;

        return $this;
    }

    /**
     * @return RichText[]
     */
    public function getRichTexts(): ?array
    {
        return $this->rich_texts;
    }

    /**
     * @param RichText[] $rich_texts
     *
     * @return $this
     */
    public function setRichTexts(?array $rich_texts): static
    {
        $this->rich_texts = $rich_texts;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPosition(): ?int
    {
        return $this->position;
    }

    /**
     * @param integer $position
     *
     * @return $this
     */
    public function setPosition(?int $position): static
    {
        $this->position = $position;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsManual(): ?bool
    {
        return $this->is_manual;
    }

    /**
     * @param boolean $is_manual
     *
     * @return $this
     */
    public function setIsManual(?bool $is_manual): static
    {
        $this->is_manual = $is_manual;

        return $this;
    }

    /**
     * Alias of isIsManual()
     *
     * @return boolean
     */
    public function isManual(): ?bool
    {
        return $this->is_manual;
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
        $this->checkVarAndSet('position');

        $this->checkVarArrayAndSet('entities', true, MessageEntity::class);
        $this->checkVarArrayAndSet('rich_texts', true, RichText::class);
        $this->checkVarAndSet('is_manual', true);
    }
}
