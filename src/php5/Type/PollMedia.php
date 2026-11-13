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
    protected $animation;

    /**
     * Optional. Media is an audio file, information about the file; currently, can't be received in a poll option
     *
     * @var Audio
     */
    protected $audio;

    /**
     * Optional. Media is a general file, information about the file; currently, can't be received in a poll option
     *
     * @var Document
     */
    protected $document;

    /**
     * Optional. The HTTP link attached to the poll option
     *
     * @var Link
     */
    protected $link;

    /**
     * Optional. Media is a live photo, information about the live photo
     *
     * @var LivePhoto
     */
    protected $live_photo;

    /**
     * Optional. Media is a shared location, information about the location
     *
     * @var Location
     */
    protected $location;

    /**
     * Optional. Media is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected $photo;

    /**
     * Optional. Media is a sticker, information about the sticker; currently, for poll options only
     *
     * @var Sticker
     */
    protected $sticker;

    /**
     * Optional. Media is a venue, information about the venue
     *
     * @var Venue
     */
    protected $venue;

    /**
     * Optional. Media is a video, information about the video
     *
     * @var Video
     */
    protected $video;

    /**
     * @return Animation
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @param Animation $animation
     *
     * @return $this
     */
    public function setAnimation($animation)
    {
        $this->animation = $animation;

        return $this;
    }

    /**
     * @return Audio
     */
    public function getAudio()
    {
        return $this->audio;
    }

    /**
     * @param Audio $audio
     *
     * @return $this
     */
    public function setAudio($audio)
    {
        $this->audio = $audio;

        return $this;
    }

    /**
     * @return Document
     */
    public function getDocument()
    {
        return $this->document;
    }

    /**
     * @param Document $document
     *
     * @return $this
     */
    public function setDocument($document)
    {
        $this->document = $document;

        return $this;
    }

    /**
     * @return Link
     */
    public function getLink()
    {
        return $this->link;
    }

    /**
     * @param Link $link
     *
     * @return $this
     */
    public function setLink($link)
    {
        $this->link = $link;

        return $this;
    }

    /**
     * @return LivePhoto
     */
    public function getLivePhoto()
    {
        return $this->live_photo;
    }

    /**
     * @param LivePhoto $live_photo
     *
     * @return $this
     */
    public function setLivePhoto($live_photo)
    {
        $this->live_photo = $live_photo;

        return $this;
    }

    /**
     * @return Location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * @param Location $location
     *
     * @return $this
     */
    public function setLocation($location)
    {
        $this->location = $location;

        return $this;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     *
     * @return $this
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;

        return $this;
    }

    /**
     * @return Sticker
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param Sticker $sticker
     *
     * @return $this
     */
    public function setSticker($sticker)
    {
        $this->sticker = $sticker;

        return $this;
    }

    /**
     * @return Venue
     */
    public function getVenue()
    {
        return $this->venue;
    }

    /**
     * @param Venue $venue
     *
     * @return $this
     */
    public function setVenue($venue)
    {
        $this->venue = $venue;

        return $this;
    }

    /**
     * @return Video
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * @param Video $video
     *
     * @return $this
     */
    public function setVideo($video)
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
    protected function _check()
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
