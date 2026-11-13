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
 * Describes a rich message to be sent. Exactly one of the fields html, markdown, or blocks must be used.
 *
 * @see     https://core.telegram.org/bots/api#inputrichmessage
 *
 * @package Telegram\Type
 */
class InputRichMessage extends Generic
{
    /**
     * Optional. Content of the rich message to send described as a list of blocks
     *
     * @var InputRichBlock[]
     */
    protected $blocks;

    /**
     * Optional. Content of the rich message to send described using HTML formatting. See rich message formatting
     * options for more details. Use media field to specify the media used in the message.
     *
     * @see https://core.telegram.org/bots/api#rich-message-formatting-options
     *
     * @var string
     */
    protected $html;

    /**
     * Optional. Content of the rich message to send described using Markdown formatting. See rich message formatting
     * options for more details. Use media field to specify the media used in the message.
     *
     * @see https://core.telegram.org/bots/api#rich-message-formatting-options
     *
     * @var string
     */
    protected $markdown;

    /**
     * Optional. List of media that are specified in the markdown or html fields using tg://photo?id=, tg://video?id=,
     * tg://document?id=, and tg://audio?id= links
     *
     * @var InputRichMessageMedia[]
     */
    protected $media;

    /**
     * Optional. Pass True if the rich message must be shown right-to-left
     *
     * @var boolean
     */
    protected $is_rtl;

    /**
     * Optional. Pass True to skip automatic detection of entities (e.g., URLs, email addresses, username mentions,
     * hashtags, cashtags, bot commands, or phone numbers) in the text
     *
     * @var boolean
     */
    protected $skip_entity_detection;

    /**
     * @return InputRichBlock[]
     */
    public function getBlocks()
    {
        return $this->blocks;
    }

    /**
     * @param InputRichBlock[] $blocks
     *
     * @return $this
     */
    public function setBlocks($blocks)
    {
        $this->blocks = $blocks;

        return $this;
    }

    /**
     * @return string
     */
    public function getHtml()
    {
        return $this->html;
    }

    /**
     * @param string $html
     *
     * @return $this
     */
    public function setHtml($html)
    {
        $this->html = $html;

        return $this;
    }

    /**
     * @return string
     */
    public function getMarkdown()
    {
        return $this->markdown;
    }

    /**
     * @param string $markdown
     *
     * @return $this
     */
    public function setMarkdown($markdown)
    {
        $this->markdown = $markdown;

        return $this;
    }

    /**
     * @return InputRichMessageMedia[]
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param InputRichMessageMedia[] $media
     *
     * @return $this
     */
    public function setMedia($media)
    {
        $this->media = $media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsRtl()
    {
        return $this->is_rtl;
    }

    /**
     * @param boolean $is_rtl
     *
     * @return $this
     */
    public function setIsRtl($is_rtl)
    {
        $this->is_rtl = $is_rtl;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSkipEntityDetection()
    {
        return $this->skip_entity_detection;
    }

    /**
     * @param boolean $skip_entity_detection
     *
     * @return $this
     */
    public function setSkipEntityDetection($skip_entity_detection)
    {
        $this->skip_entity_detection = $skip_entity_detection;

        return $this;
    }

    /**
     * Alias of isIsRtl()
     *
     * @return boolean
     */
    public function isRtl()
    {
        return $this->is_rtl;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarArrayAndSet('blocks', true, InputRichBlock::class);
        $this->checkVarAndSet('html', true);
        $this->checkVarAndSet('markdown', true);
        $this->checkVarArrayAndSet('media', true, InputRichMessageMedia::class);
        $this->checkVarAndSet('is_rtl', true);
        $this->checkVarAndSet('skip_entity_detection', true);
    }
}
