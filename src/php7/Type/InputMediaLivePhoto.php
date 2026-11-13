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
 * Represents a live photo to be sent.
 *
 * @see     https://core.telegram.org/bots/api#inputmedialivephoto
 *
 * @package Telegram\Type
 */
class InputMediaLivePhoto extends InputMedia
{
    /**
     * Type of the media, must be live_photo
     *
     * @var string
     */
    protected ?string $type = self::TYPE_LIVE_PHOTO;

    /**
     * Video of the live photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended)
     * or pass “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name>
     * name. More information on Sending Files ». Sending live photos by a URL is currently unsupported.
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $media = null;

    /**
     * The static photo to send. Pass a file_id to send a file that exists on the Telegram servers (recommended) or pass
     * “attach://<file_attach_name>” to upload a new one using multipart/form-data under <file_attach_name> name. More
     * information on Sending Files ». Sending live photos by a URL is currently unsupported.
     *
     * @see https://core.telegram.org/bots/api#sending-files
     *
     * @var InputFile|string
     */
    protected $photo = null;

    /**
     * Optional. Caption of the live photo to be sent, 0-1024 characters after entities parsing
     *
     * @var string
     */
    protected ?string $caption = null;

    /**
     * Optional. Mode for parsing entities in the live photo caption. See formatting options for more details.
     *
     * @see https://core.telegram.org/bots/api#formatting-options
     *
     * @var string
     */
    protected ?string $parse_mode = null;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var MessageEntity[]
     */
    protected ?array $caption_entities = null;

    /**
     * Optional. Pass True if the caption must be shown above the message media
     *
     * @var boolean
     */
    protected ?bool $show_caption_above_media = null;

    /**
     * Optional. Pass True if the live photo needs to be covered with a spoiler animation
     *
     * @var boolean
     */
    protected ?bool $has_spoiler = null;

    /**
     * @return InputFile|string
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param InputFile|string $media
     *
     * @return $this
     */
    public function setMedia($media): self
    {
        $this->media = $media;

        return $this;
    }

    /**
     * @return InputFile|string
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param InputFile|string $photo
     *
     * @return $this
     */
    public function setPhoto($photo): self
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return string
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @param string $caption
     *
     * @return $this
     */
    public function setCaption(?string $caption): self
    {
        $this->caption = $caption;

        return $this;
    }

    /**
     * @return string
     */
    public function getParseMode(): ?string
    {
        return $this->parse_mode;
    }

    /**
     * @param string $parse_mode
     *
     * @return $this
     */
    public function setParseMode(?string $parse_mode): self
    {
        $this->parse_mode = $parse_mode;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getCaptionEntities(): ?array
    {
        return $this->caption_entities;
    }

    /**
     * @param MessageEntity[] $caption_entities
     *
     * @return $this
     */
    public function setCaptionEntities(?array $caption_entities): self
    {
        $this->caption_entities = $caption_entities;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isShowCaptionAboveMedia(): ?bool
    {
        return $this->show_caption_above_media;
    }

    /**
     * @param boolean $show_caption_above_media
     *
     * @return $this
     */
    public function setShowCaptionAboveMedia(?bool $show_caption_above_media): self
    {
        $this->show_caption_above_media = $show_caption_above_media;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasSpoiler(): ?bool
    {
        return $this->has_spoiler;
    }

    /**
     * @param boolean $has_spoiler
     *
     * @return $this
     */
    public function setHasSpoiler(?bool $has_spoiler): self
    {
        $this->has_spoiler = $has_spoiler;

        return $this;
    }

    /**
     * Alias of isHasSpoiler()
     *
     * @return boolean
     */
    public function hasSpoiler(): ?bool
    {
        return $this->has_spoiler;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check(): void
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('media');
        $this->checkVarAndSet('photo');

        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarArrayAndSet('caption_entities', true, MessageEntity::class);
        $this->checkVarAndSet('show_caption_above_media', true);
        $this->checkVarAndSet('has_spoiler', true);
    }
}
