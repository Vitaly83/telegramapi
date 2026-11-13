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
    protected $is_disabled;

    /**
     * Optional. URL to use for the link preview. If empty, then the first URL found in the message text will be used.
     *
     * @var string
     */
    protected $url;

    /**
     * Optional. True, if the media in the link preview is supposed to be shrunk; ignored if the URL isn't explicitly
     * specified or media size change isn't supported for the preview
     *
     * @var boolean
     */
    protected $prefer_small_media;

    /**
     * Optional. True, if the media in the link preview is supposed to be enlarged; ignored if the URL isn't explicitly
     * specified or media size change isn't supported for the preview
     *
     * @var boolean
     */
    protected $prefer_large_media;

    /**
     * Optional. True, if the link preview must be shown above the message text; otherwise, the link preview will be
     * shown below the message text
     *
     * @var boolean
     */
    protected $show_above_text;

    /**
     * @return boolean
     */
    public function isIsDisabled()
    {
        return $this->is_disabled;
    }

    /**
     * @param boolean $is_disabled
     *
     * @return $this
     */
    public function setIsDisabled($is_disabled)
    {
        $this->is_disabled = $is_disabled;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPreferSmallMedia()
    {
        return $this->prefer_small_media;
    }

    /**
     * @param boolean $prefer_small_media
     *
     * @return $this
     */
    public function setPreferSmallMedia($prefer_small_media)
    {
        $this->prefer_small_media = $prefer_small_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isPreferLargeMedia()
    {
        return $this->prefer_large_media;
    }

    /**
     * @param boolean $prefer_large_media
     *
     * @return $this
     */
    public function setPreferLargeMedia($prefer_large_media)
    {
        $this->prefer_large_media = $prefer_large_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowAboveText()
    {
        return $this->show_above_text;
    }

    /**
     * @param boolean $show_above_text
     *
     * @return $this
     */
    public function setShowAboveText($show_above_text)
    {
        $this->show_above_text = $show_above_text;

        return $this;
    }

    /**
     * Alias of isIsDisabled()
     *
     * @return boolean
     */
    public function isDisabled()
    {
        return $this->is_disabled;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('is_disabled', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('prefer_small_media', true);
        $this->checkVarAndSet('prefer_large_media', true);
        $this->checkVarAndSet('show_above_text', true);
    }
}
