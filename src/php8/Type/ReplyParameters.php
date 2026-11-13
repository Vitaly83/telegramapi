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
 * Describes reply parameters for the message that is being sent.
 *
 * @see     https://core.telegram.org/bots/api#replyparameters
 *
 * @package Telegram\Type
 */
class ReplyParameters extends Generic
{
    /**
     * Optional. Identifier of the message that will be replied to in the current chat, or in the chat chat_id if it is
     * specified. Required if ephemeral_message_id isn't specified.
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * Optional. If the message to be replied to is from a different chat, unique identifier for the chat or username of
     * the bot, supergroup, or channel in the format @username. Not supported for messages sent on behalf of a business
     * account, messages from channel direct messages chats and ephemeral messages.
     *
     * @var integer|string
     */
    protected int|string|null $chat_id = null;

    /**
     * Optional. Identifier of the incoming ephemeral message that will be replied to in the current chat. A reply to an
     * ephemeral message must itself be an ephemeral message. An ephemeral message may only be replied to within 15
     * seconds of being sent. Required if message_id isn't specified.
     *
     * @var integer
     */
    protected ?int $ephemeral_message_id = null;

    /**
     * Optional. Pass True if the message should be sent even if the specified message to be replied to is not found.
     * Always False for replies in another chat or forum topic, and sent ephemeral messages. Always True for messages
     * sent on behalf of a business account.
     *
     * @var boolean
     */
    protected ?bool $allow_sending_without_reply = null;

    /**
     * Optional. Quoted part of the message to be replied to; 0-1024 characters after entities parsing. The quote must
     * be an exact substring of the message to be replied to, including bold, italic, underline, strikethrough, spoiler,
     * custom_emoji, and date_time entities. The message will fail to send if the quote isn't found in the original
     * message. Ignored for ephemeral messages.
     *
     * @var string
     */
    protected ?string $quote = null;

    /**
     * Optional. Mode for parsing entities in the quote. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $quote_parse_mode = null;

    /**
     * Optional. A JSON-serialized list of special entities that appear in the quote. It can be specified instead of
     * quote_parse_mode.
     *
     * @var MessageEntity[]
     */
    protected ?array $quote_entities = null;

    /**
     * Optional. A JSON-serialized list of quoted parts of the rich message to be replied to. Must contain one element
     * for each quoted text of the message in the order of their appearance. Each of the following is a separate quoted
     * text: the text of a paragraph, a heading, a preformatted block, a footer, or a mathematical expression; the text
     * and the credit of a block quotation or a pull quotation; the summary of a details block; the caption and each
     * cell of a table; the text and the credit of a caption of a media block, a collage, a slideshow, or a map. Texts
     * of blocks nested in lists, block quotations, details, collages, and slideshows are separate quoted texts too. The
     * first and the last elements can contain only a part of the corresponding text; all other elements must contain
     * the whole text. Formatting of the quoted parts must be kept, and rich texts must be nested in the same way as in
     * the message received from the server. Mathematical expressions must be quoted entirely. Buttons in
     * RichBlockButtons, anchors and dividers can't be quoted. Up to 32 quoted texts with total length up to 1024
     * characters can be specified. Only plain text, RichTextBold, RichTextItalic, RichTextUnderline,
     * RichTextStrikethrough, RichTextSpoiler, RichTextSubscript, RichTextSuperscript, RichTextDateTime,
     * RichTextCustomEmoji, RichTextMathematicalExpression, and arrays of them are kept in the quote; other rich text
     * types are replaced with their text. If non-empty, then quote, quote_parse_mode and quote_entities are ignored.
     *
     * @var RichText[]
     */
    protected ?array $quote_rich_texts = null;

    /**
     * Optional. Position of the quote in the original message in UTF-16 code units. For quotes from rich messages, it
     * is the position in the text formed by joining plain texts of all quotable texts of the message, separated by line
     * feeds.
     *
     * @var integer
     */
    protected ?int $quote_position = null;

    /**
     * Optional. Identifier of the specific checklist task to be replied to
     *
     * @var integer
     */
    protected ?int $checklist_task_id = null;

    /**
     * Optional. Persistent identifier of the specific poll option to be replied to
     *
     * @var string
     */
    protected ?string $poll_option_id = null;

    /**
     * @return integer
     */
    public function getMessageId(): ?int
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId(?int $message_id): static
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return integer|string
     */
    public function getChatId(): int|string|null
    {
        return $this->chat_id;
    }

    /**
     * @param integer|string $chat_id
     *
     * @return $this
     */
    public function setChatId(int|string|null $chat_id): static
    {
        $this->chat_id = $chat_id;

        return $this;
    }

    /**
     * @return integer
     */
    public function getEphemeralMessageId(): ?int
    {
        return $this->ephemeral_message_id;
    }

    /**
     * @param integer $ephemeral_message_id
     *
     * @return $this
     */
    public function setEphemeralMessageId(?int $ephemeral_message_id): static
    {
        $this->ephemeral_message_id = $ephemeral_message_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowSendingWithoutReply(): ?bool
    {
        return $this->allow_sending_without_reply;
    }

    /**
     * @param boolean $allow_sending_without_reply
     *
     * @return $this
     */
    public function setAllowSendingWithoutReply(?bool $allow_sending_without_reply): static
    {
        $this->allow_sending_without_reply = $allow_sending_without_reply;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuote(): ?string
    {
        return $this->quote;
    }

    /**
     * @param string $quote
     *
     * @return $this
     */
    public function setQuote(?string $quote): static
    {
        $this->quote = $quote;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuoteParseMode(): ?string
    {
        return $this->quote_parse_mode;
    }

    /**
     * @param string $quote_parse_mode
     *
     * @return $this
     */
    public function setQuoteParseMode(?string $quote_parse_mode): static
    {
        $this->quote_parse_mode = $quote_parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getQuoteEntities(): ?array
    {
        return $this->quote_entities;
    }

    /**
     * @param MessageEntity[] $quote_entities
     *
     * @return $this
     */
    public function setQuoteEntities(?array $quote_entities): static
    {
        $this->quote_entities = $quote_entities;

        return $this;
    }

    /**
     * @return RichText[]
     */
    public function getQuoteRichTexts(): ?array
    {
        return $this->quote_rich_texts;
    }

    /**
     * @param RichText[] $quote_rich_texts
     *
     * @return $this
     */
    public function setQuoteRichTexts(?array $quote_rich_texts): static
    {
        $this->quote_rich_texts = $quote_rich_texts;

        return $this;
    }

    /**
     * @return integer
     */
    public function getQuotePosition(): ?int
    {
        return $this->quote_position;
    }

    /**
     * @param integer $quote_position
     *
     * @return $this
     */
    public function setQuotePosition(?int $quote_position): static
    {
        $this->quote_position = $quote_position;

        return $this;
    }

    /**
     * @return integer
     */
    public function getChecklistTaskId(): ?int
    {
        return $this->checklist_task_id;
    }

    /**
     * @param integer $checklist_task_id
     *
     * @return $this
     */
    public function setChecklistTaskId(?int $checklist_task_id): static
    {
        $this->checklist_task_id = $checklist_task_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getPollOptionId(): ?string
    {
        return $this->poll_option_id;
    }

    /**
     * @param string $poll_option_id
     *
     * @return $this
     */
    public function setPollOptionId(?string $poll_option_id): static
    {
        $this->poll_option_id = $poll_option_id;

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
        $this->checkVarAndSet('message_id', true);
        $this->checkVarAndSet('chat_id', true);
        $this->checkVarAndSet('ephemeral_message_id', true);
        $this->checkVarAndSet('allow_sending_without_reply', true);
        $this->checkVarAndSet('quote', true);
        $this->checkVarAndSet('quote_parse_mode', true);
        $this->checkVarArrayAndSet('quote_entities', true, MessageEntity::class);
        $this->checkVarArrayAndSet('quote_rich_texts', true, RichText::class);
        $this->checkVarAndSet('quote_position', true);
        $this->checkVarAndSet('checklist_task_id', true);
        $this->checkVarAndSet('poll_option_id', true);
    }
}
