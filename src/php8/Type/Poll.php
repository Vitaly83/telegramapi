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
 * This object contains information about a poll.
 *
 * @see     https://core.telegram.org/bots/api#poll
 *
 * @package Telegram\Type
 */
class Poll extends Generic
{
    const string TYPE_REGULAR = 'regular';
    const string TYPE_QUIZ    = 'quiz';

    /**
     * Unique poll identifier
     *
     * @var string
     */
    protected ?string $id = null;

    /**
     * Poll question, 1-300 characters
     *
     * @var string
     */
    protected ?string $question = null;

    /**
     * Optional. Special entities that appear in the question. Currently, only custom emoji entities are allowed in poll
     * questions
     *
     * @var MessageEntity[]
     */
    protected ?array $question_entities = null;

    /**
     * List of poll options
     *
     * @var PollOption[]
     */
    protected ?array $options = null;

    /**
     * Total number of users that voted in the poll
     *
     * @var integer
     */
    protected ?int $total_voter_count = null;

    /**
     * True, if the poll is closed
     *
     * @var boolean
     */
    protected ?bool $is_closed = null;

    /**
     * True, if the poll is anonymous
     *
     * @var boolean
     */
    protected ?bool $is_anonymous = null;

    /**
     * Poll type, currently can be “regular” or “quiz”
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * True, if the poll allows multiple answers
     *
     * @var boolean
     */
    protected ?bool $allows_multiple_answers = null;

    /**
     * True, if the poll allows to change the chosen answer options
     *
     * @var boolean
     */
    protected ?bool $allows_revoting = null;

    /**
     * True if voting is limited to users who have been members of the chat where the poll was originally sent for more
     * than 24 hours
     *
     * @var boolean
     */
    protected ?bool $members_only = null;

    /**
     * Optional. A list of two-letter ISO 3166-1 alpha-2 country codes indicating the countries from which users can
     * vote in the poll. The country code “FT” is used for users with anonymous numbers. If omitted, then users from any
     * country can participate in the poll.
     *
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @var string[]
     */
    protected ?array $country_codes = null;

    /**
     * Optional. Array of 0-based identifiers of the correct answer options. Available only for polls in quiz mode which
     * are closed or were sent (not forwarded) by the bot or to the private chat with the bot.
     *
     * @var integer[]
     */
    protected ?array $correct_option_ids = null;

    /**
     * Optional. Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a quiz-style
     * poll, 0-200 characters
     *
     * @var string
     */
    protected ?string $explanation = null;

    /**
     * Optional. Special entities like usernames, URLs, bot commands, etc. that appear in the explanation
     *
     * @var MessageEntity[]
     */
    protected ?array $explanation_entities = null;

    /**
     * Optional. Media added to the quiz explanation
     *
     * @var PollMedia
     */
    protected ?PollMedia $explanation_media = null;

    /**
     * Optional. Amount of time in seconds the poll will be active after creation
     *
     * @var integer
     */
    protected ?int $open_period = null;

    /**
     * Optional. Point in time (Unix timestamp) when the poll will be automatically closed
     *
     * @var integer
     */
    protected ?int $close_date = null;

    /**
     * Optional. Description of the poll; for polls inside the Message object only
     *
     * @var string
     */
    protected ?string $description = null;

    /**
     * Optional. Special entities like usernames, URLs, bot commands, etc. that appear in the description
     *
     * @var MessageEntity[]
     */
    protected ?array $description_entities = null;

    /**
     * Optional. Media added to the poll description; for polls inside the Message object only
     *
     * @var PollMedia
     */
    protected ?PollMedia $media = null;

    /**
     * @return string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuestion(): ?string
    {
        return $this->question;
    }

    /**
     * @param string $question
     *
     * @return $this
     */
    public function setQuestion(?string $question): static
    {
        $this->question = $question;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getQuestionEntities(): ?array
    {
        return $this->question_entities;
    }

    /**
     * @param MessageEntity[] $question_entities
     *
     * @return $this
     */
    public function setQuestionEntities(?array $question_entities): static
    {
        $this->question_entities = $question_entities;

        return $this;
    }

    /**
     * @return PollOption[]
     */
    public function getOptions(): ?array
    {
        return $this->options;
    }

    /**
     * @param PollOption[] $options
     *
     * @return $this
     */
    public function setOptions(?array $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTotalVoterCount(): ?int
    {
        return $this->total_voter_count;
    }

    /**
     * @param integer $total_voter_count
     *
     * @return $this
     */
    public function setTotalVoterCount(?int $total_voter_count): static
    {
        $this->total_voter_count = $total_voter_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsClosed(): ?bool
    {
        return $this->is_closed;
    }

    /**
     * @param boolean $is_closed
     *
     * @return $this
     */
    public function setIsClosed(?bool $is_closed): static
    {
        $this->is_closed = $is_closed;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAnonymous(): ?bool
    {
        return $this->is_anonymous;
    }

    /**
     * @param boolean $is_anonymous
     *
     * @return $this
     */
    public function setIsAnonymous(?bool $is_anonymous): static
    {
        $this->is_anonymous = $is_anonymous;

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
     * @return boolean
     */
    public function isAllowsMultipleAnswers(): ?bool
    {
        return $this->allows_multiple_answers;
    }

    /**
     * @param boolean $allows_multiple_answers
     *
     * @return $this
     */
    public function setAllowsMultipleAnswers(?bool $allows_multiple_answers): static
    {
        $this->allows_multiple_answers = $allows_multiple_answers;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowsRevoting(): ?bool
    {
        return $this->allows_revoting;
    }

    /**
     * @param boolean $allows_revoting
     *
     * @return $this
     */
    public function setAllowsRevoting(?bool $allows_revoting): static
    {
        $this->allows_revoting = $allows_revoting;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isMembersOnly(): ?bool
    {
        return $this->members_only;
    }

    /**
     * @param boolean $members_only
     *
     * @return $this
     */
    public function setMembersOnly(?bool $members_only): static
    {
        $this->members_only = $members_only;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getCountryCodes(): ?array
    {
        return $this->country_codes;
    }

    /**
     * @param string[] $country_codes
     *
     * @return $this
     */
    public function setCountryCodes(?array $country_codes): static
    {
        $this->country_codes = $country_codes;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getCorrectOptionIds(): ?array
    {
        return $this->correct_option_ids;
    }

    /**
     * @param integer[] $correct_option_ids
     *
     * @return $this
     */
    public function setCorrectOptionIds(?array $correct_option_ids): static
    {
        $this->correct_option_ids = $correct_option_ids;

        return $this;
    }

    /**
     * @return string
     */
    public function getExplanation(): ?string
    {
        return $this->explanation;
    }

    /**
     * @param string $explanation
     *
     * @return $this
     */
    public function setExplanation(?string $explanation): static
    {
        $this->explanation = $explanation;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getExplanationEntities(): ?array
    {
        return $this->explanation_entities;
    }

    /**
     * @param MessageEntity[] $explanation_entities
     *
     * @return $this
     */
    public function setExplanationEntities(?array $explanation_entities): static
    {
        $this->explanation_entities = $explanation_entities;

        return $this;
    }

    /**
     * @return PollMedia
     */
    public function getExplanationMedia(): ?PollMedia
    {
        return $this->explanation_media;
    }

    /**
     * @param PollMedia $explanation_media
     *
     * @return $this
     */
    public function setExplanationMedia(?PollMedia $explanation_media): static
    {
        $this->explanation_media = $explanation_media;

        return $this;
    }

    /**
     * @return integer
     */
    public function getOpenPeriod(): ?int
    {
        return $this->open_period;
    }

    /**
     * @param integer $open_period
     *
     * @return $this
     */
    public function setOpenPeriod(?int $open_period): static
    {
        $this->open_period = $open_period;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCloseDate(): ?int
    {
        return $this->close_date;
    }

    /**
     * @param integer $close_date
     *
     * @return $this
     */
    public function setCloseDate(?int $close_date): static
    {
        $this->close_date = $close_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getDescriptionEntities(): ?array
    {
        return $this->description_entities;
    }

    /**
     * @param MessageEntity[] $description_entities
     *
     * @return $this
     */
    public function setDescriptionEntities(?array $description_entities): static
    {
        $this->description_entities = $description_entities;

        return $this;
    }

    /**
     * @return PollMedia
     */
    public function getMedia(): ?PollMedia
    {
        return $this->media;
    }

    /**
     * @param PollMedia $media
     *
     * @return $this
     */
    public function setMedia(?PollMedia $media): static
    {
        $this->media = $media;

        return $this;
    }

    /**
     * Alias of isIsClosed()
     *
     * @return boolean
     */
    public function isClosed(): ?bool
    {
        return $this->is_closed;
    }

    /**
     * Alias of isIsAnonymous()
     *
     * @return boolean
     */
    public function isAnonymous(): ?bool
    {
        return $this->is_anonymous;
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
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('question');
        $this->checkVarArrayAndSet('options', false, PollOption::class);
        $this->checkVarAndSet('total_voter_count');
        $this->checkVarAndSet('is_closed');
        $this->checkVarAndSet('is_anonymous');
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('allows_multiple_answers');
        $this->checkVarAndSet('allows_revoting');
        $this->checkVarAndSet('members_only');

        $this->checkVarArrayAndSet('question_entities', true, MessageEntity::class);
        $this->checkVarAndSet('country_codes', true);
        $this->checkVarAndSet('correct_option_ids', true);
        $this->checkVarAndSet('explanation', true);
        $this->checkVarArrayAndSet('explanation_entities', true, MessageEntity::class);
        $this->checkVarAndSet('explanation_media', true, PollMedia::class);
        $this->checkVarAndSet('open_period', true);
        $this->checkVarAndSet('close_date', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarArrayAndSet('description_entities', true, MessageEntity::class);
        $this->checkVarAndSet('media', true, PollMedia::class);
    }
}
