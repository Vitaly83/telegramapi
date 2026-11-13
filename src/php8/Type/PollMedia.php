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
 * At most one of the optional fields can be present in any given object.
 *
 * @see     https://core.telegram.org/bots/api#pollmedia
 *
 * @package Telegram\Type
 */
class PollMedia extends Generic
{
    /**
     * Optional. Media is an animation, information about the animation
     *
     * @var Animation
     */
    protected ?Animation $animation = null;

    /**
     * Optional. Media is an audio file, information about the file; currently, can't be received in a poll option
     *
     * @var Audio
     */
    protected ?Audio $audio = null;

    /**
     * Optional. Media is a general file, information about the file; currently, can't be received in a poll option
     *
     * @var Document
     */
    protected ?Document $document = null;

    /**
     * Optional. The HTTP link attached to the poll option
     *
     * @var Link
     */
    protected ?Link $link = null;

    /**
     * Optional. Media is a live photo, information about the live photo
     *
     * @var LivePhoto
     */
    protected ?LivePhoto $live_photo = null;

    /**
     * Optional. Media is a shared location, information about the location
     *
     * @var Location
     */
    protected ?Location $location = null;

    /**
     * Optional. Media is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected ?array $photo = null;

    /**
     * Optional. Media is a sticker, information about the sticker; currently, for poll options only
     *
     * @var Sticker
     */
    protected ?Sticker $sticker = null;

    /**
     * Optional. Media is a venue, information about the venue
     *
     * @var Venue
     */
    protected ?Venue $venue = null;

    /**
     * Optional. Media is a video, information about the video
     *
     * @var Video
     */
    protected ?Video $video = null;

    /**
     * @return Animation
     */
    public function getAnimation(): ?Animation
    {
        return $this->animation;
    }

    /**
     * @param Animation $animation
     *
     * @return $this
     */
    public function setAnimation(?Animation $animation): static
    {
        $this->animation = $animation;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getAudio(): ?Audio
    {
        return $this->audio;
    }

    /**
     * @param Audio $audio
     *
     * @return $this
     */
    public function setAudio(?Audio $audio): static
    {
        $this->audio = $audio;

        return $this;
    }

    /**
     * @return Document
     */
    public function getDocument(): ?Document
    {
        return $this->document;
    }

    /**
     * @param Document $document
     *
     * @return $this
     */
    public function setDocument(?Document $document): static
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return Link
     */
    public function getLink(): ?Link
    {
        return $this->link;
    }

    /**
     * @param Link $link
     *
     * @return $this
     */
    public function setLink(?Link $link): static
    {
        $this->link = $link;

        return $this;
    }

    /**
     * @return LivePhoto
     */
    public function getLivePhoto(): ?LivePhoto
    {
        return $this->live_photo;
    }

    /**
     * @param LivePhoto $live_photo
     *
     * @return $this
     */
    public function setLivePhoto(?LivePhoto $live_photo): static
    {
        $this->live_photo = $live_photo;

        return $this;
    }

    /**
     * @return Location
     */
    public function getLocation(): ?Location
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation(?Location $location): static
    {
        $this->location = $location;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto(): ?array
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto(?array $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return Sticker
     */
    public function getSticker(): ?Sticker
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker(?Sticker $sticker): static
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return Venue
     */
    public function getVenue(): ?Venue
    {
        return $this->venue;
    }

    /**
     * @param Venue $venue
     *
     * @return $this
     */
    public function setVenue(?Venue $venue): static
    {
        $this->venue = $venue;

        return $this;
    }

    /**
     * @return Video
     */
    public function getVideo(): ?Video
    {
        return $this->video;
    }

    /**
     * @param Video $video
     *
     * @return $this
     */
    public function setVideo(?Video $video): static
    {
        $this->video = $video;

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
        $this->checkVarAndSet('animation', true, Animation::class);
        $this->checkVarAndSet('audio', true, Audio::class);
        $this->checkVarAndSet('document', true, Document::class);
        $this->checkVarAndSet('link', true, Link::class);
        $this->checkVarAndSet('live_photo', true, LivePhoto::class);
        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
        $this->checkVarAndSet('sticker', true, Sticker::class);
        $this->checkVarAndSet('venue', true, Venue::class);
        $this->checkVarAndSet('video', true, Video::class);
    }
}
