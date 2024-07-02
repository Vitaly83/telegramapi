<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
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
 * Represents a link to a video animation (H.264/MPEG-4 AVC video without sound) stored on the Telegram servers. By
 * default, this animated MPEG-4 file will be sent by the user with an optional caption. Alternatively, you can use
 * input_message_content to send a message with the specified content instead of the animation.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresultcachedmpeg4gif
 *
 * @package Telegram\Type
 */
class InlineQueryResultCachedMpeg4Gif extends InlineQueryResult
{
    /**
     * Type of the result, must be mpeg4_gif
     *
     * @var string
     */
    protected $type = self::TYPE_MPEG4_GIF;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    protected $id;

    /**
     * A valid file identifier for the MP4 file
     *
     * @var string
     */
    protected $mpeg4_file_id;

    /**
     * Optional. Title for the result
     *
     * @var string
     */
    protected $title;

    /**
     * Optional. Caption of the MPEG-4 file to be sent, 0-1024 characters
     *
     * @var string
     */
    protected $caption;

    /**
     * Optional. Send Markdown or HTML, if you want Telegram apps to show bold, italic, fixed-width text or inline URLs
     * in the media caption.
     *
     * @see https://core.telegram.org/bots/api#markdown-style
     * @see https://core.telegram.org/bots/api#html-style
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected $parse_mode;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var MessageEntity[]
     */
    protected $caption_entities;

    /**
     * Optional. Pass True, if the caption must be shown above the message media
     *
     * @var boolean
     */
    protected $show_caption_above_media;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InlineKeyboardMarkup
     */
    protected $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the video animation
     *
     * @see https://core.telegram.org/bots#inline-keyboards-and-on-the-fly-updating
     *
     * @var InputMessageContent
     */
    protected $input_message_content;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getMpeg4FileId()
    {
        return $this->mpeg4_file_id;
    }

    /**
     * @param string $mpeg4_file_id
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setMpeg4FileId($mpeg4_file_id)
    {
        $this->mpeg4_file_id = $mpeg4_file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode()
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setParseMode($parse_mode)
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities()
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities($caption_entities)
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia()
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia($show_caption_above_media)
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
    }

    /**
     * @return InlineKeyboardMarkup
     */
    public function getReplyMarkup()
    {
        return $this->reply_markup;
    }

    /**
     * @param InlineKeyboardMarkup $reply_markup
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setReplyMarkup($reply_markup)
    {
        $this->reply_markup = $reply_markup;

        return $this;
    }

    /**
     * @return InputMessageContent
     */
    public function getInputMessageContent()
    {
        return $this->input_message_content;
    }

    /**
     * @param InputMessageContent $input_message_content
     *
     * @return InlineQueryResultCachedMpeg4Gif
     */
    public function setInputMessageContent($input_message_content)
    {
        $this->input_message_content = $input_message_content;

        return $this;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('mpeg4_file_id');

        $this->checkVarAndSet('title', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('reply_markup', true, InlineKeyboardMarkup::class);
        $this->checkVarAndSet('input_message_content', true, InputMessageContent::class);
    }
}
