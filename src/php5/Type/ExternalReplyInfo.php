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
 * This object contains information about a message that is being replied to, which may come from another chat or forum
 * topic.
 *
 * @see     https://core.telegram.org/bots/api#externalreplyinfo
 *
 * @package Telegram\Type
 */
class ExternalReplyInfo extends Generic
{
    /**
     * Origin of the message replied to by the given message
     *
     * @var MessageOrigin
     */
    protected $origin;

    /**
     * Optional. Chat the original message belongs to. Available only if the chat is a supergroup or a channel.
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Optional. Unique message identifier inside the original chat. Available only if the original chat is a supergroup
     * or a channel.
     *
     * @var integer
     */
    protected $message_id;

    /**
     * Optional. Options used for link preview generation for the original message, if it is a text message
     *
     * @var LinkPreviewOptions
     */
    protected $link_preview_options;

    /**
     * Optional. Message is an animation, information about the animation
     *
     * @var Animation
     */
    protected $animation;

    /**
     * Optional. Message is an audio file, information about the file
     *
     * @var Audio
     */
    protected $audio;

    /**
     * Optional. Message is a general file, information about the file
     *
     * @var Document
     */
    protected $document;

    /**
     * Optional. Message is a live photo, information about the live photo
     *
     * @var LivePhoto
     */
    protected $live_photo;

    /**
     * Optional. Message contains paid media; information about the paid media
     *
     * @var PaidMediaInfo
     */
    protected $paid_media;

    /**
     * Optional. Message is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected $photo;

    /**
     * Optional. Message is a sticker, information about the sticker
     *
     * @var Sticker
     */
    protected $sticker;

    /**
     * Optional. Message is a forwarded story
     *
     * @var Story
     */
    protected $story;

    /**
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    protected $video;

    /**
     * Optional. Message is a video note, information about the video message
     *
     * @see https://telegram.org/blog/video-messages-and-telescope
     *
     * @var VideoNote
     */
    protected $video_note;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    protected $voice;

    /**
     * Optional. Message is an HTML widget, information about the widget
     *
     * @var Widget
     */
    protected $widget;

    /**
     * Optional. True, if the message media is covered by a spoiler animation
     *
     * @var boolean
     */
    protected $has_media_spoiler;

    /**
     * Optional. Message is a checklist
     *
     * @var Checklist
     */
    protected $checklist;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected $contact;

    /**
     * Optional. Message is a dice with random value
     *
     * @var Dice
     */
    protected $dice;

    /**
     * Optional. Message is a game, information about the game. More about games »
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    protected $game;

    /**
     * Optional. Message is a scheduled giveaway, information about the giveaway
     *
     * @var Giveaway
     */
    protected $giveaway;

    /**
     * Optional. A giveaway with public winners was completed
     *
     * @var GiveawayWinners
     */
    protected $giveaway_winners;

    /**
     * Optional. Message is an invoice for a payment, information about the invoice. More about payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var Invoice
     */
    protected $invoice;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    protected $location;

    /**
     * Optional. Message is a native poll, information about the poll
     *
     * @var Poll
     */
    protected $poll;

    /**
     * Optional. Message is a venue, information about the venue
     *
     * @var Venue
     */
    protected $venue;

    /**
     * @return MessageOrigin
     */
    public function getOrigin()
    {
        return $this->origin;
    }

    /**
     * @param MessageOrigin $origin
     *
     * @return $this
     */
    public function setOrigin($origin)
    {
        $this->origin = $origin;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat($chat)
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageId()
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId($message_id)
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return LinkPreviewOptions
     */
    public function getLinkPreviewOptions()
    {
        return $this->link_preview_options;
    }

    /**
     * @param LinkPreviewOptions $link_preview_options
     *
     * @return $this
     */
    public function setLinkPreviewOptions($link_preview_options)
    {
        $this->link_preview_options = $link_preview_options;

        return $this;
    }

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
     * @return PaidMediaInfo
     */
    public function getPaidMedia()
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMediaInfo $paid_media
     *
     * @return $this
     */
    public function setPaidMedia($paid_media)
    {
        $this->paid_media = $paid_media;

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
     * @return Story
     */
    public function getStory()
    {
        return $this->story;
    }

    /**
     * @param Story $story
     *
     * @return $this
     */
    public function setStory($story)
    {
        $this->story = $story;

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
     * @return VideoNote
     */
    public function getVideoNote()
    {
        return $this->video_note;
    }

    /**
     * @param VideoNote $video_note
     *
     * @return $this
     */
    public function setVideoNote($video_note)
    {
        $this->video_note = $video_note;

        return $this;
    }

    /**
     * @return Voice
     */
    public function getVoice()
    {
        return $this->voice;
    }

    /**
     * @param Voice $voice
     *
     * @return $this
     */
    public function setVoice($voice)
    {
        $this->voice = $voice;

        return $this;
    }

    /**
     * @return Widget
     */
    public function getWidget()
    {
        return $this->widget;
    }

    /**
     * @param Widget $widget
     *
     * @return $this
     */
    public function setWidget($widget)
    {
        $this->widget = $widget;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMediaSpoiler()
    {
        return $this->has_media_spoiler;
    }

    /**
     * @param boolean $has_media_spoiler
     *
     * @return $this
     */
    public function setHasMediaSpoiler($has_media_spoiler)
    {
        $this->has_media_spoiler = $has_media_spoiler;

        return $this;
    }

    /**
     * @return Checklist
     */
    public function getChecklist()
    {
        return $this->checklist;
    }

    /**
     * @param Checklist $checklist
     *
     * @return $this
     */
    public function setChecklist($checklist)
    {
        $this->checklist = $checklist;

        return $this;
    }

    /**
     * @return Contact
     */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * @param Contact $contact
     *
     * @return $this
     */
    public function setContact($contact)
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return Dice
     */
    public function getDice()
    {
        return $this->dice;
    }

    /**
     * @param Dice $dice
     *
     * @return $this
     */
    public function setDice($dice)
    {
        $this->dice = $dice;

        return $this;
    }

    /**
     * @return Game
     */
    public function getGame()
    {
        return $this->game;
    }

    /**
     * @param Game $game
     *
     * @return $this
     */
    public function setGame($game)
    {
        $this->game = $game;

        return $this;
    }

    /**
     * @return Giveaway
     */
    public function getGiveaway()
    {
        return $this->giveaway;
    }

    /**
     * @param Giveaway $giveaway
     *
     * @return $this
     */
    public function setGiveaway($giveaway)
    {
        $this->giveaway = $giveaway;

        return $this;
    }

    /**
     * @return GiveawayWinners
     */
    public function getGiveawayWinners()
    {
        return $this->giveaway_winners;
    }

    /**
     * @param GiveawayWinners $giveaway_winners
     *
     * @return $this
     */
    public function setGiveawayWinners($giveaway_winners)
    {
        $this->giveaway_winners = $giveaway_winners;

        return $this;
    }

    /**
     * @return Invoice
     */
    public function getInvoice()
    {
        return $this->invoice;
    }

    /**
     * @param Invoice $invoice
     *
     * @return $this
     */
    public function setInvoice($invoice)
    {
        $this->invoice = $invoice;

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
     * @return Poll
     */
    public function getPoll()
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll($poll)
    {
        $this->poll = $poll;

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
     * Alias of isHasMediaSpoiler()
     *
     * @return boolean
     */
    public function hasMediaSpoiler()
    {
        return $this->has_media_spoiler;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('origin', false, MessageOrigin::class);

        $this->checkVarAndSet('chat', true, Chat::class);
        $this->checkVarAndSet('message_id', true);
        $this->checkVarAndSet('link_preview_options', true, LinkPreviewOptions::class);
        $this->checkVarAndSet('animation', true, Animation::class);
        $this->checkVarAndSet('audio', true, Audio::class);
        $this->checkVarAndSet('document', true, Document::class);
        $this->checkVarAndSet('live_photo', true, LivePhoto::class);
        $this->checkVarAndSet('paid_media', true, PaidMediaInfo::class);
        $this->checkVarArrayAndSet('photo', true, PhotoSize::class);
        $this->checkVarAndSet('sticker', true, Sticker::class);
        $this->checkVarAndSet('story', true, Story::class);
        $this->checkVarAndSet('video', true, Video::class);
        $this->checkVarAndSet('video_note', true, VideoNote::class);
        $this->checkVarAndSet('voice', true, Voice::class);
        $this->checkVarAndSet('widget', true, Widget::class);
        $this->checkVarAndSet('has_media_spoiler', true);
        $this->checkVarAndSet('checklist', true, Checklist::class);
        $this->checkVarAndSet('contact', true, Contact::class);
        $this->checkVarAndSet('dice', true, Dice::class);
        $this->checkVarAndSet('game', true, Game::class);
        $this->checkVarAndSet('giveaway', true, Giveaway::class);
        $this->checkVarAndSet('giveaway_winners', true, GiveawayWinners::class);
        $this->checkVarAndSet('invoice', true, Invoice::class);
        $this->checkVarAndSet('location', true, Location::class);
        $this->checkVarAndSet('poll', true, Poll::class);
        $this->checkVarAndSet('venue', true, Venue::class);
    }
}
