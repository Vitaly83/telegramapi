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
 * This object represents a sticker.
 *
 * @see     https://core.telegram.org/bots/api#sticker
 *
 * @package Telegram\Type
 */
class Sticker extends Generic
{
    const string TYPE_REGULAR      = 'regular';
    const string TYPE_MASK         = 'mask';
    const string TYPE_CUSTOM_EMOJI = 'custom_emoji';

    /**
     * Identifier for this file, which can be used to download or reuse the file
     *
     * @var string
     */
    protected ?string $file_id = null;

    /**
     * Unique identifier for this file, which is supposed to be the same over time and for different bots. Can't be used
     * to download or reuse the file.
     *
     * @var string
     */
    protected ?string $file_unique_id = null;

    /**
     * Type of the sticker, currently one of “regular”, “mask”, “custom_emoji”. The type of the sticker is independent
     * from its format, which is determined by the fields is_animated and is_video.
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Sticker width
     *
     * @var integer
     */
    protected ?int $width = null;

    /**
     * Sticker height
     *
     * @var integer
     */
    protected ?int $height = null;

    /**
     * True, if the sticker is animated
     *
     * @see https://telegram.org/blog/animated-stickers
     *
     * @var boolean
     */
    protected ?bool $is_animated = null;

    /**
     * True, if the sticker is a video sticker
     *
     * @see https://telegram.org/blog/video-stickers-better-reactions
     *
     * @var boolean
     */
    protected ?bool $is_video = null;

    /**
     * Optional. Sticker thumbnail in the .WEBP or .JPG format
     *
     * @var PhotoSize
     */
    protected ?PhotoSize $thumbnail = null;

    /**
     * Optional. Emoji associated with the sticker
     *
     * @var string
     */
    protected ?string $emoji = null;

    /**
     * Optional. Name of the sticker set to which the sticker belongs
     *
     * @var string
     */
    protected ?string $set_name = null;

    /**
     * Optional. For premium regular stickers, premium animation for the sticker
     *
     * @var File
     */
    protected ?File $premium_animation = null;

    /**
     * Optional. For mask stickers, the position where the mask should be placed
     *
     * @var MaskPosition
     */
    protected ?MaskPosition $mask_position = null;

    /**
     * Optional. For custom emoji stickers, unique identifier of the custom emoji
     *
     * @var string
     */
    protected ?string $custom_emoji_id = null;

    /**
     * Optional. True, if the sticker must be repainted to a text color in messages, the color of the Telegram Premium
     * badge in emoji status, white color on chat photos, or another appropriate color in other places
     *
     * @var boolean
     */
    protected ?bool $needs_repainting = null;

    /**
     * Optional. File size in bytes
     *
     * @var integer
     */
    protected ?int $file_size = null;

    /**
     * @return string
     */
    public function getFileId(): ?string
    {
        return $this->file_id;
    }

    /**
     * @param string $file_id
     *
     * @return $this
     */
    public function setFileId(?string $file_id): static
    {
        $this->file_id = $file_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getFileUniqueId(): ?string
    {
        return $this->file_unique_id;
    }

    /**
     * @param string $file_unique_id
     *
     * @return $this
     */
    public function setFileUniqueId(?string $file_unique_id): static
    {
        $this->file_unique_id = $file_unique_id;

        return $this;
    }

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return integer
     */
    public function getWidth(): ?int
    {
        return $this->width;
    }

    /**
     * @param integer $width
     *
     * @return $this
     */
    public function setWidth(?int $width): static
    {
        $this->width = $width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getHeight(): ?int
    {
        return $this->height;
    }

    /**
     * @param integer $height
     *
     * @return $this
     */
    public function setHeight(?int $height): static
    {
        $this->height = $height;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAnimated(): ?bool
    {
        return $this->is_animated;
    }

    /**
     * @param boolean $is_animated
     *
     * @return $this
     */
    public function setIsAnimated(?bool $is_animated): static
    {
        $this->is_animated = $is_animated;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsVideo(): ?bool
    {
        return $this->is_video;
    }

    /**
     * @param boolean $is_video
     *
     * @return $this
     */
    public function setIsVideo(?bool $is_video): static
    {
        $this->is_video = $is_video;

        return $this;
    }

    /**
     * @return PhotoSize
     */
    public function getThumbnail(): ?PhotoSize
    {
        return $this->thumbnail;
    }

    /**
     * @param PhotoSize $thumbnail
     *
     * @return $this
     */
    public function setThumbnail(?PhotoSize $thumbnail): static
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmoji(): ?string
    {
        return $this->emoji;
    }

    /**
     * @param string $emoji
     *
     * @return $this
     */
    public function setEmoji(?string $emoji): static
    {
        $this->emoji = $emoji;

        return $this;
    }

    /**
     * @return string
     */
    public function getSetName(): ?string
    {
        return $this->set_name;
    }

    /**
     * @param string $set_name
     *
     * @return $this
     */
    public function setSetName(?string $set_name): static
    {
        $this->set_name = $set_name;

        return $this;
    }

    /**
     * @return File
     */
    public function getPremiumAnimation(): ?File
    {
        return $this->premium_animation;
    }

    /**
     * @param File $premium_animation
     *
     * @return $this
     */
    public function setPremiumAnimation(?File $premium_animation): static
    {
        $this->premium_animation = $premium_animation;

        return $this;
    }

    /**
     * @return MaskPosition
     */
    public function getMaskPosition(): ?MaskPosition
    {
        return $this->mask_position;
    }

    /**
     * @param MaskPosition $mask_position
     *
     * @return $this
     */
    public function setMaskPosition(?MaskPosition $mask_position): static
    {
        $this->mask_position = $mask_position;

        return $this;
    }

    /**
     * @return string
     */
    public function getCustomEmojiId(): ?string
    {
        return $this->custom_emoji_id;
    }

    /**
     * @param string $custom_emoji_id
     *
     * @return $this
     */
    public function setCustomEmojiId(?string $custom_emoji_id): static
    {
        $this->custom_emoji_id = $custom_emoji_id;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedsRepainting(): ?bool
    {
        return $this->needs_repainting;
    }

    /**
     * @param boolean $needs_repainting
     *
     * @return $this
     */
    public function setNeedsRepainting(?bool $needs_repainting): static
    {
        $this->needs_repainting = $needs_repainting;

        return $this;
    }

    /**
     * @return integer
     */
    public function getFileSize(): ?int
    {
        return $this->file_size;
    }

    /**
     * @param integer $file_size
     *
     * @return $this
     */
    public function setFileSize(?int $file_size): static
    {
        $this->file_size = $file_size;

        return $this;
    }

    /**
     * Alias of isIsAnimated()
     *
     * @return boolean
     */
    public function isAnimated(): ?bool
    {
        return $this->is_animated;
    }

    /**
     * Alias of isIsVideo()
     *
     * @return boolean
     */
    public function isVideo(): ?bool
    {
        return $this->is_video;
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
        $this->checkVarAndSet('file_id');
        $this->checkVarAndSet('file_unique_id');
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('width');
        $this->checkVarAndSet('height');
        $this->checkVarAndSet('is_animated');
        $this->checkVarAndSet('is_video');

        $this->checkVarAndSet('thumbnail', true, PhotoSize::class);
        $this->checkVarAndSet('emoji', true);
        $this->checkVarAndSet('set_name', true);
        $this->checkVarAndSet('premium_animation', true, File::class);
        $this->checkVarAndSet('mask_position', true, MaskPosition::class);
        $this->checkVarAndSet('custom_emoji_id', true);
        $this->checkVarAndSet('needs_repainting', true);
        $this->checkVarAndSet('file_size', true);
    }
}
