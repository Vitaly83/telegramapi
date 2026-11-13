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

use stdClass;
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
    protected MessageOrigin|stdClass|null $origin = null;

    /**
     * Optional. Chat the original message belongs to. Available only if the chat is a supergroup or a channel.
     *
     * @var Chat
     */
    protected ?Chat $chat = null;

    /**
     * Optional. Unique message identifier inside the original chat. Available only if the original chat is a supergroup
     * or a channel.
     *
     * @var integer
     */
    protected ?int $message_id = null;

    /**
     * Optional. Options used for link preview generation for the original message, if it is a text message
     *
     * @var LinkPreviewOptions
     */
    protected ?LinkPreviewOptions $link_preview_options = null;

    /**
     * Optional. Message is an animation, information about the animation
     *
     * @var Animation
     */
    protected ?Animation $animation = null;

    /**
     * Optional. Message is an audio file, information about the file
     *
     * @var Audio
     */
    protected ?Audio $audio = null;

    /**
     * Optional. Message is a general file, information about the file
     *
     * @var Document
     */
    protected ?Document $document = null;

    /**
     * Optional. Message is a live photo, information about the live photo
     *
     * @var LivePhoto
     */
    protected ?LivePhoto $live_photo = null;

    /**
     * Optional. Message contains paid media; information about the paid media
     *
     * @var PaidMediaInfo
     */
    protected ?PaidMediaInfo $paid_media = null;

    /**
     * Optional. Message is a photo, available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected ?array $photo = null;

    /**
     * Optional. Message is a sticker, information about the sticker
     *
     * @var Sticker
     */
    protected ?Sticker $sticker = null;

    /**
     * Optional. Message is a forwarded story
     *
     * @var Story
     */
    protected ?Story $story = null;

    /**
     * Optional. Message is a video, information about the video
     *
     * @var Video
     */
    protected ?Video $video = null;

    /**
     * Optional. Message is a video note, information about the video message
     *
     * @see https://telegram.org/blog/video-messages-and-telescope
     *
     * @var VideoNote
     */
    protected ?VideoNote $video_note = null;

    /**
     * Optional. Message is a voice message, information about the file
     *
     * @var Voice
     */
    protected ?Voice $voice = null;

    /**
     * Optional. Message is an HTML widget, information about the widget
     *
     * @var Widget
     */
    protected ?Widget $widget = null;

    /**
     * Optional. True, if the message media is covered by a spoiler animation
     *
     * @var boolean
     */
    protected ?bool $has_media_spoiler = null;

    /**
     * Optional. Message is a checklist
     *
     * @var Checklist
     */
    protected ?Checklist $checklist = null;

    /**
     * Optional. Message is a shared contact, information about the contact
     *
     * @var Contact
     */
    protected ?Contact $contact = null;

    /**
     * Optional. Message is a dice with random value
     *
     * @var Dice
     */
    protected ?Dice $dice = null;

    /**
     * Optional. Message is a game, information about the game. More about games »
     *
     * @see https://core.telegram.org/bots/api#games
     *
     * @var Game
     */
    protected ?Game $game = null;

    /**
     * Optional. Message is a scheduled giveaway, information about the giveaway
     *
     * @var Giveaway
     */
    protected ?Giveaway $giveaway = null;

    /**
     * Optional. A giveaway with public winners was completed
     *
     * @var GiveawayWinners
     */
    protected ?GiveawayWinners $giveaway_winners = null;

    /**
     * Optional. Message is an invoice for a payment, information about the invoice. More about payments »
     *
     * @see https://core.telegram.org/bots/api#payments
     *
     * @var Invoice
     */
    protected ?Invoice $invoice = null;

    /**
     * Optional. Message is a shared location, information about the location
     *
     * @var Location
     */
    protected ?Location $location = null;

    /**
     * Optional. Message is a native poll, information about the poll
     *
     * @var Poll
     */
    protected ?Poll $poll = null;

    /**
     * Optional. Message is a venue, information about the venue
     *
     * @var Venue
     */
    protected ?Venue $venue = null;

    /**
     * @return MessageOrigin
     */
    public function getOrigin(): MessageOrigin|stdClass|null
    {
        return $this->origin;
    }

    /**
     * @param MessageOrigin $origin
     *
     * @return $this
     */
    public function setOrigin(MessageOrigin|stdClass|null $origin): static
    {
        $this->origin = $origin;

        return $this;
    }

    /**
     * @return Chat
     */
    public function getChat(): ?Chat
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     *
     * @return $this
     */
    public function setChat(?Chat $chat): static
    {
        $this->chat = $chat;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMessageId(): ?int
    {
        return $this->message_id;
    }

    /**
     * @param integer $message_id
     *
     * @return $this
     */
    public function setMessageId(?int $message_id): static
    {
        $this->message_id = $message_id;

        return $this;
    }

    /**
     * @return LinkPreviewOptions
     */
    public function getLinkPreviewOptions(): ?LinkPreviewOptions
    {
        return $this->link_preview_options;
    }

    /**
     * @param LinkPreviewOptions $link_preview_options
     *
     * @return $this
     */
    public function setLinkPreviewOptions(?LinkPreviewOptions $link_preview_options): static
    {
        $this->link_preview_options = $link_preview_options;

        return $this;
    }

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
     * @return PaidMediaInfo
     */
    public function getPaidMedia(): ?PaidMediaInfo
    {
        return $this->paid_media;
    }

    /**
     * @param PaidMediaInfo $paid_media
     *
     * @return $this
     */
    public function setPaidMedia(?PaidMediaInfo $paid_media): static
    {
        $this->paid_media = $paid_media;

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
     * @return Story
     */
    public function getStory(): ?Story
    {
        return $this->story;
    }

    /**
     * @param Story $story
     *
     * @return $this
     */
    public function setStory(?Story $story): static
    {
        $this->story = $story;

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
     * @return VideoNote
     */
    public function getVideoNote(): ?VideoNote
    {
        return $this->video_note;
    }

    /**
     * @param VideoNote $video_note
     *
     * @return $this
     */
    public function setVideoNote(?VideoNote $video_note): static
    {
        $this->video_note = $video_note;

        return $this;
    }

    /**
     * @return Voice
     */
    public function getVoice(): ?Voice
    {
        return $this->voice;
    }

    /**
     * @param Voice $voice
     *
     * @return $this
     */
    public function setVoice(?Voice $voice): static
    {
        $this->voice = $voice;

        return $this;
    }

    /**
     * @return Widget
     */
    public function getWidget(): ?Widget
    {
        return $this->widget;
    }

    /**
     * @param Widget $widget
     *
     * @return $this
     */
    public function setWidget(?Widget $widget): static
    {
        $this->widget = $widget;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasMediaSpoiler(): ?bool
    {
        return $this->has_media_spoiler;
    }

    /**
     * @param boolean $has_media_spoiler
     *
     * @return $this
     */
    public function setHasMediaSpoiler(?bool $has_media_spoiler): static
    {
        $this->has_media_spoiler = $has_media_spoiler;

        return $this;
    }

    /**
     * @return Checklist
     */
    public function getChecklist(): ?Checklist
    {
        return $this->checklist;
    }

    /**
     * @param Checklist $checklist
     *
     * @return $this
     */
    public function setChecklist(?Checklist $checklist): static
    {
        $this->checklist = $checklist;

        return $this;
    }

    /**
     * @return Contact
     */
    public function getContact(): ?Contact
    {
        return $this->contact;
    }

    /**
     * @param Contact $contact
     *
     * @return $this
     */
    public function setContact(?Contact $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return Dice
     */
    public function getDice(): ?Dice
    {
        return $this->dice;
    }

    /**
     * @param Dice $dice
     *
     * @return $this
     */
    public function setDice(?Dice $dice): static
    {
        $this->dice = $dice;

        return $this;
    }

    /**
     * @return Game
     */
    public function getGame(): ?Game
    {
        return $this->game;
    }

    /**
     * @param Game $game
     *
     * @return $this
     */
    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }

    /**
     * @return Giveaway
     */
    public function getGiveaway(): ?Giveaway
    {
        return $this->giveaway;
    }

    /**
     * @param Giveaway $giveaway
     *
     * @return $this
     */
    public function setGiveaway(?Giveaway $giveaway): static
    {
        $this->giveaway = $giveaway;

        return $this;
    }

    /**
     * @return GiveawayWinners
     */
    public function getGiveawayWinners(): ?GiveawayWinners
    {
        return $this->giveaway_winners;
    }

    /**
     * @param GiveawayWinners $giveaway_winners
     *
     * @return $this
     */
    public function setGiveawayWinners(?GiveawayWinners $giveaway_winners): static
    {
        $this->giveaway_winners = $giveaway_winners;

        return $this;
    }

    /**
     * @return Invoice
     */
    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    /**
     * @param Invoice $invoice
     *
     * @return $this
     */
    public function setInvoice(?Invoice $invoice): static
    {
        $this->invoice = $invoice;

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
     * @return Poll
     */
    public function getPoll(): ?Poll
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll(?Poll $poll): static
    {
        $this->poll = $poll;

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
     * Alias of isHasMediaSpoiler()
     *
     * @return boolean
     */
    public function hasMediaSpoiler(): ?bool
    {
        return $this->has_media_spoiler;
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
