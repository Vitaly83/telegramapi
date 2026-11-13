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
 * A block with a general file, corresponding to the custom HTML tag <tg-document>.
 *
 * @see     https://core.telegram.org/bots/api#inputrichblockdocument
 *
 * @package Telegram\Type
 */
class InputRichBlockDocument extends InputRichBlock
{
    /**
     * Type of the block, always “document”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_DOCUMENT;

    /**
     * The document. Caption is ignored.
     *
     * @var InputMediaDocument
     */
    protected ?InputMediaDocument $document = null;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption
     */
    protected ?RichBlockCaption $caption = null;

    /**
     * @return InputMediaDocument
     */
    public function getDocument(): ?InputMediaDocument
    {
        return $this->document;
    }

    /**
     * @param InputMediaDocument $document
     *
     * @return $this
     */
    public function setDocument(?InputMediaDocument $document): static
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return RichBlockCaption
     */
    public function getCaption(): ?RichBlockCaption
    {
        return $this->caption;
    }

    /**
     * @param RichBlockCaption $caption
     *
     * @return $this
     */
    public function setCaption(?RichBlockCaption $caption): static
    {
        $this->caption = $caption;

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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('document', false, InputMediaDocument::class);

        $this->checkVarAndSet('caption', true, RichBlockCaption::class);
    }
}
