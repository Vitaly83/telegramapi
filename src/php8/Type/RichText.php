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

/**
 * This object represents a rich formatted text. Currently, it can be either a String for plain text, an Array of
 * RichText, or any of the following types:
 *  - RichTextBold
 *  - RichTextItalic
 *  - RichTextUnderline
 *  - RichTextStrikethrough
 *  - RichTextSpoiler
 *  - RichTextDateTime
 *  - RichTextTextMention
 *  - RichTextSubscript
 *  - RichTextSuperscript
 *  - RichTextMarked
 *  - RichTextCode
 *  - RichTextCustomEmoji
 *  - RichTextMathematicalExpression
 *  - RichTextUrl
 *  - RichTextEmailAddress
 *  - RichTextPhoneNumber
 *  - RichTextBankCardNumber
 *  - RichTextTonAddress
 *  - RichTextMention
 *  - RichTextHashtag
 *  - RichTextCashtag
 *  - RichTextBotCommand
 *  - RichTextButton
 *  - RichTextAnchor
 *  - RichTextAnchorLink
 *  - RichTextReference
 *  - RichTextReferenceLink
 *
 * @see     https://core.telegram.org/bots/api#richtext
 *
 * @package Telegram\Type
 */
abstract class RichText extends Generic
{
    const string TYPE_BOLD                    = 'bold';
    const string TYPE_ITALIC                  = 'italic';
    const string TYPE_UNDERLINE               = 'underline';
    const string TYPE_STRIKETHROUGH           = 'strikethrough';
    const string TYPE_SPOILER                 = 'spoiler';
    const string TYPE_DATE_TIME               = 'date_time';
    const string TYPE_TEXT_MENTION            = 'text_mention';
    const string TYPE_SUBSCRIPT               = 'subscript';
    const string TYPE_SUPERSCRIPT             = 'superscript';
    const string TYPE_MARKED                  = 'marked';
    const string TYPE_CODE                    = 'code';
    const string TYPE_CUSTOM_EMOJI            = 'custom_emoji';
    const string TYPE_MATHEMATICAL_EXPRESSION = 'mathematical_expression';
    const string TYPE_URL                     = 'url';
    const string TYPE_EMAIL_ADDRESS           = 'email_address';
    const string TYPE_PHONE_NUMBER            = 'phone_number';
    const string TYPE_BANK_CARD_NUMBER        = 'bank_card_number';
    const string TYPE_TON_ADDRESS             = 'ton_address';
    const string TYPE_MENTION                 = 'mention';
    const string TYPE_HASHTAG                 = 'hashtag';
    const string TYPE_CASHTAG                 = 'cashtag';
    const string TYPE_BOT_COMMAND             = 'bot_command';
    const string TYPE_BUTTON                  = 'button';
    const string TYPE_ANCHOR                  = 'anchor';
    const string TYPE_ANCHOR_LINK             = 'anchor_link';
    const string TYPE_REFERENCE               = 'reference';
    const string TYPE_REFERENCE_LINK          = 'reference_link';

    /**
     * Type of the rich text
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass || !isset($data->type)) {
            return null;
        }

        switch ($data->type) {
            case self::TYPE_BOLD:
                return RichTextBold::class;
            case self::TYPE_ITALIC:
                return RichTextItalic::class;
            case self::TYPE_UNDERLINE:
                return RichTextUnderline::class;
            case self::TYPE_STRIKETHROUGH:
                return RichTextStrikethrough::class;
            case self::TYPE_SPOILER:
                return RichTextSpoiler::class;
            case self::TYPE_DATE_TIME:
                return RichTextDateTime::class;
            case self::TYPE_TEXT_MENTION:
                return RichTextTextMention::class;
            case self::TYPE_SUBSCRIPT:
                return RichTextSubscript::class;
            case self::TYPE_SUPERSCRIPT:
                return RichTextSuperscript::class;
            case self::TYPE_MARKED:
                return RichTextMarked::class;
            case self::TYPE_CODE:
                return RichTextCode::class;
            case self::TYPE_CUSTOM_EMOJI:
                return RichTextCustomEmoji::class;
            case self::TYPE_MATHEMATICAL_EXPRESSION:
                return RichTextMathematicalExpression::class;
            case self::TYPE_URL:
                return RichTextUrl::class;
            case self::TYPE_EMAIL_ADDRESS:
                return RichTextEmailAddress::class;
            case self::TYPE_PHONE_NUMBER:
                return RichTextPhoneNumber::class;
            case self::TYPE_BANK_CARD_NUMBER:
                return RichTextBankCardNumber::class;
            case self::TYPE_TON_ADDRESS:
                return RichTextTonAddress::class;
            case self::TYPE_MENTION:
                return RichTextMention::class;
            case self::TYPE_HASHTAG:
                return RichTextHashtag::class;
            case self::TYPE_CASHTAG:
                return RichTextCashtag::class;
            case self::TYPE_BOT_COMMAND:
                return RichTextBotCommand::class;
            case self::TYPE_BUTTON:
                return RichTextButton::class;
            case self::TYPE_ANCHOR:
                return RichTextAnchor::class;
            case self::TYPE_ANCHOR_LINK:
                return RichTextAnchorLink::class;
            case self::TYPE_REFERENCE:
                return RichTextReference::class;
            case self::TYPE_REFERENCE_LINK:
                return RichTextReferenceLink::class;
            default:
                return null;
        }
    }
}
