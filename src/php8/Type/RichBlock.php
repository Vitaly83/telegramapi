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
 * This object represents a block in a rich formatted message. Currently, it can be any of the following types:
 *  - RichBlockParagraph
 *  - RichBlockSectionHeading
 *  - RichBlockPreformatted
 *  - RichBlockFooter
 *  - RichBlockDivider
 *  - RichBlockMathematicalExpression
 *  - RichBlockAnchor
 *  - RichBlockList
 *  - RichBlockBlockQuotation
 *  - RichBlockExpandableBlockQuotation
 *  - RichBlockPullQuotation
 *  - RichBlockCollage
 *  - RichBlockSlideshow
 *  - RichBlockTable
 *  - RichBlockDetails
 *  - RichBlockMap
 *  - RichBlockButtons
 *  - RichBlockAnimation
 *  - RichBlockAudio
 *  - RichBlockDocument
 *  - RichBlockPhoto
 *  - RichBlockVideo
 *  - RichBlockVoiceNote
 *  - RichBlockThinking
 *
 * @see     https://core.telegram.org/bots/api#richblock
 *
 * @package Telegram\Type
 */
abstract class RichBlock extends Generic
{
    const string TYPE_PARAGRAPH               = 'paragraph';
    const string TYPE_HEADING                 = 'heading';
    const string TYPE_PRE                     = 'pre';
    const string TYPE_FOOTER                  = 'footer';
    const string TYPE_DIVIDER                 = 'divider';
    const string TYPE_MATHEMATICAL_EXPRESSION = 'mathematical_expression';
    const string TYPE_ANCHOR                  = 'anchor';
    const string TYPE_LIST                    = 'list';
    const string TYPE_BLOCKQUOTE              = 'blockquote';
    const string TYPE_EXPANDABLE_BLOCKQUOTE   = 'expandable_blockquote';
    const string TYPE_PULLQUOTE               = 'pullquote';
    const string TYPE_COLLAGE                 = 'collage';
    const string TYPE_SLIDESHOW               = 'slideshow';
    const string TYPE_TABLE                   = 'table';
    const string TYPE_DETAILS                 = 'details';
    const string TYPE_MAP                     = 'map';
    const string TYPE_BUTTONS                 = 'buttons';
    const string TYPE_ANIMATION               = 'animation';
    const string TYPE_AUDIO                   = 'audio';
    const string TYPE_DOCUMENT                = 'document';
    const string TYPE_PHOTO                   = 'photo';
    const string TYPE_VIDEO                   = 'video';
    const string TYPE_VOICE_NOTE              = 'voice_note';
    const string TYPE_THINKING                = 'thinking';

    /**
     * Type of the block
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
            case self::TYPE_PARAGRAPH:
                return RichBlockParagraph::class;
            case self::TYPE_HEADING:
                return RichBlockSectionHeading::class;
            case self::TYPE_PRE:
                return RichBlockPreformatted::class;
            case self::TYPE_FOOTER:
                return RichBlockFooter::class;
            case self::TYPE_DIVIDER:
                return RichBlockDivider::class;
            case self::TYPE_MATHEMATICAL_EXPRESSION:
                return RichBlockMathematicalExpression::class;
            case self::TYPE_ANCHOR:
                return RichBlockAnchor::class;
            case self::TYPE_LIST:
                return RichBlockList::class;
            case self::TYPE_BLOCKQUOTE:
                return RichBlockBlockQuotation::class;
            case self::TYPE_EXPANDABLE_BLOCKQUOTE:
                return RichBlockExpandableBlockQuotation::class;
            case self::TYPE_PULLQUOTE:
                return RichBlockPullQuotation::class;
            case self::TYPE_COLLAGE:
                return RichBlockCollage::class;
            case self::TYPE_SLIDESHOW:
                return RichBlockSlideshow::class;
            case self::TYPE_TABLE:
                return RichBlockTable::class;
            case self::TYPE_DETAILS:
                return RichBlockDetails::class;
            case self::TYPE_MAP:
                return RichBlockMap::class;
            case self::TYPE_BUTTONS:
                return RichBlockButtons::class;
            case self::TYPE_ANIMATION:
                return RichBlockAnimation::class;
            case self::TYPE_AUDIO:
                return RichBlockAudio::class;
            case self::TYPE_DOCUMENT:
                return RichBlockDocument::class;
            case self::TYPE_PHOTO:
                return RichBlockPhoto::class;
            case self::TYPE_VIDEO:
                return RichBlockVideo::class;
            case self::TYPE_VOICE_NOTE:
                return RichBlockVoiceNote::class;
            case self::TYPE_THINKING:
                return RichBlockThinking::class;
            default:
                return null;
        }
    }
}
