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
 * Describes the options used for link preview generation.
 *
 * @see     https://core.telegram.org/bots/api#linkpreviewoptions
 *
 * @package Telegram\Type
 */
class LinkPreviewOptions extends Generic
{
    /**
     * Optional. True, if the link preview is disabled
     *
     * @var boolean
     */
    protected ?bool $is_disabled = null;

    /**
     * Optional. URL to use for the link preview. If empty, then the first URL found in the message text will be used.
     *
     * @var string
     */
    protected ?string $url = null;

    /**
     * Optional. True, if the media in the link preview is supposed to be shrunk; ignored if the URL isn't explicitly
     * specified or media size change isn't supported for the preview
     *
     * @var boolean
     */
    protected ?bool $prefer_small_media = null;

    /**
     * Optional. True, if the media in the link preview is supposed to be enlarged; ignored if the URL isn't explicitly
     * specified or media size change isn't supported for the preview
     *
     * @var boolean
     */
    protected ?bool $prefer_large_media = null;

    /**
     * Optional. True, if the link preview must be shown above the message text; otherwise, the link preview will be
     * shown below the message text
     *
     * @var boolean
     */
    protected ?bool $show_above_text = null;

    /**
     * @return boolean
     */
    public function isIsDisabled(): ?bool
    {
        return $this->is_disabled;
    }

    /**
     * @param boolean $is_disabled
     *
     * @return $this
     */
    public function setIsDisabled(?bool $is_disabled): static
    {
        $this->is_disabled = $is_disabled;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPreferSmallMedia(): ?bool
    {
        return $this->prefer_small_media;
    }

    /**
     * @param boolean $prefer_small_media
     *
     * @return $this
     */
    public function setPreferSmallMedia(?bool $prefer_small_media): static
    {
        $this->prefer_small_media = $prefer_small_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPreferLargeMedia(): ?bool
    {
        return $this->prefer_large_media;
    }

    /**
     * @param boolean $prefer_large_media
     *
     * @return $this
     */
    public function setPreferLargeMedia(?bool $prefer_large_media): static
    {
        $this->prefer_large_media = $prefer_large_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowAboveText(): ?bool
    {
        return $this->show_above_text;
    }

    /**
     * @param boolean $show_above_text
     *
     * @return $this
     */
    public function setShowAboveText(?bool $show_above_text): static
    {
        $this->show_above_text = $show_above_text;

        return $this;
    }

    /**
     * Alias of isIsDisabled()
     *
     * @return boolean
     */
    public function isDisabled(): ?bool
    {
        return $this->is_disabled;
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
        $this->checkVarAndSet('is_disabled', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('prefer_small_media', true);
        $this->checkVarAndSet('prefer_large_media', true);
        $this->checkVarAndSet('show_above_text', true);
    }
}
