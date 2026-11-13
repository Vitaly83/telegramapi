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
 * This object represents a block in a rich formatted message to be sent. Currently, it can be any of the following
 * types:
 *  - InputRichBlockParagraph
 *  - InputRichBlockSectionHeading
 *  - InputRichBlockPreformatted
 *  - InputRichBlockFooter
 *  - InputRichBlockDivider
 *  - InputRichBlockMathematicalExpression
 *  - InputRichBlockAnchor
 *  - InputRichBlockList
 *  - InputRichBlockBlockQuotation
 *  - InputRichBlockExpandableBlockQuotation
 *  - InputRichBlockPullQuotation
 *  - InputRichBlockCollage
 *  - InputRichBlockSlideshow
 *  - InputRichBlockTable
 *  - InputRichBlockDetails
 *  - InputRichBlockMap
 *  - InputRichBlockButtons
 *  - InputRichBlockAnimation
 *  - InputRichBlockAudio
 *  - InputRichBlockDocument
 *  - InputRichBlockPhoto
 *  - InputRichBlockVideo
 *  - InputRichBlockVoiceNote
 *  - InputRichBlockThinking
 *
 * @see     https://core.telegram.org/bots/api#inputrichblock
 *
 * @package Telegram\Type
 */
abstract class InputRichBlock extends Generic
{
    const TYPE_PARAGRAPH               = 'paragraph';
    const TYPE_HEADING                 = 'heading';
    const TYPE_PRE                     = 'pre';
    const TYPE_FOOTER                  = 'footer';
    const TYPE_DIVIDER                 = 'divider';
    const TYPE_MATHEMATICAL_EXPRESSION = 'mathematical_expression';
    const TYPE_ANCHOR                  = 'anchor';
    const TYPE_LIST                    = 'list';
    const TYPE_BLOCKQUOTE              = 'blockquote';
    const TYPE_EXPANDABLE_BLOCKQUOTE   = 'expandable_blockquote';
    const TYPE_PULLQUOTE               = 'pullquote';
    const TYPE_COLLAGE                 = 'collage';
    const TYPE_SLIDESHOW               = 'slideshow';
    const TYPE_TABLE                   = 'table';
    const TYPE_DETAILS                 = 'details';
    const TYPE_MAP                     = 'map';
    const TYPE_BUTTONS                 = 'buttons';
    const TYPE_ANIMATION               = 'animation';
    const TYPE_AUDIO                   = 'audio';
    const TYPE_DOCUMENT                = 'document';
    const TYPE_PHOTO                   = 'photo';
    const TYPE_VIDEO                   = 'video';
    const TYPE_VOICE_NOTE              = 'voice_note';
    const TYPE_THINKING                = 'thinking';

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
                return InputRichBlockParagraph::class;
            case self::TYPE_HEADING:
                return InputRichBlockSectionHeading::class;
            case self::TYPE_PRE:
                return InputRichBlockPreformatted::class;
            case self::TYPE_FOOTER:
                return InputRichBlockFooter::class;
            case self::TYPE_DIVIDER:
                return InputRichBlockDivider::class;
            case self::TYPE_MATHEMATICAL_EXPRESSION:
                return InputRichBlockMathematicalExpression::class;
            case self::TYPE_ANCHOR:
                return InputRichBlockAnchor::class;
            case self::TYPE_LIST:
                return InputRichBlockList::class;
            case self::TYPE_BLOCKQUOTE:
                return InputRichBlockBlockQuotation::class;
            case self::TYPE_EXPANDABLE_BLOCKQUOTE:
                return InputRichBlockExpandableBlockQuotation::class;
            case self::TYPE_PULLQUOTE:
                return InputRichBlockPullQuotation::class;
            case self::TYPE_COLLAGE:
                return InputRichBlockCollage::class;
            case self::TYPE_SLIDESHOW:
                return InputRichBlockSlideshow::class;
            case self::TYPE_TABLE:
                return InputRichBlockTable::class;
            case self::TYPE_DETAILS:
                return InputRichBlockDetails::class;
            case self::TYPE_MAP:
                return InputRichBlockMap::class;
            case self::TYPE_BUTTONS:
                return InputRichBlockButtons::class;
            case self::TYPE_ANIMATION:
                return InputRichBlockAnimation::class;
            case self::TYPE_AUDIO:
                return InputRichBlockAudio::class;
            case self::TYPE_DOCUMENT:
                return InputRichBlockDocument::class;
            case self::TYPE_PHOTO:
                return InputRichBlockPhoto::class;
            case self::TYPE_VIDEO:
                return InputRichBlockVideo::class;
            case self::TYPE_VOICE_NOTE:
                return InputRichBlockVoiceNote::class;
            case self::TYPE_THINKING:
                return InputRichBlockThinking::class;
            default:
                return null;
        }
    }
}
