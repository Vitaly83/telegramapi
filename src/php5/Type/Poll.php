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
    const TYPE_REGULAR = 'regular';
    const TYPE_QUIZ    = 'quiz';

    /**
     * Unique poll identifier
     *
     * @var string
     */
    protected $id;

    /**
     * Poll question, 1-300 characters
     *
     * @var string
     */
    protected $question;

    /**
     * Optional. Special entities that appear in the question. Currently, only custom emoji entities are allowed in poll
     * questions
     *
     * @var MessageEntity[]
     */
    protected $question_entities;

    /**
     * List of poll options
     *
     * @var PollOption[]
     */
    protected $options;

    /**
     * Total number of users that voted in the poll
     *
     * @var integer
     */
    protected $total_voter_count;

    /**
     * True, if the poll is closed
     *
     * @var boolean
     */
    protected $is_closed;

    /**
     * True, if the poll is anonymous
     *
     * @var boolean
     */
    protected $is_anonymous;

    /**
     * Poll type, currently can be “regular” or “quiz”
     *
     * @var string
     */
    protected $type;

    /**
     * True, if the poll allows multiple answers
     *
     * @var boolean
     */
    protected $allows_multiple_answers;

    /**
     * True, if the poll allows to change the chosen answer options
     *
     * @var boolean
     */
    protected $allows_revoting;

    /**
     * True if voting is limited to users who have been members of the chat where the poll was originally sent for more
     * than 24 hours
     *
     * @var boolean
     */
    protected $members_only;

    /**
     * Optional. A list of two-letter ISO 3166-1 alpha-2 country codes indicating the countries from which users can
     * vote in the poll. The country code “FT” is used for users with anonymous numbers. If omitted, then users from any
     * country can participate in the poll.
     *
     * @see https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2
     *
     * @var string[]
     */
    protected $country_codes;

    /**
     * Optional. Array of 0-based identifiers of the correct answer options. Available only for polls in quiz mode which
     * are closed or were sent (not forwarded) by the bot or to the private chat with the bot.
     *
     * @var integer[]
     */
    protected $correct_option_ids;

    /**
     * Optional. Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a quiz-style
     * poll, 0-200 characters
     *
     * @var string
     */
    protected $explanation;

    /**
     * Optional. Special entities like usernames, URLs, bot commands, etc. that appear in the explanation
     *
     * @var MessageEntity[]
     */
    protected $explanation_entities;

    /**
     * Optional. Media added to the quiz explanation
     *
     * @var PollMedia
     */
    protected $explanation_media;

    /**
     * Optional. Amount of time in seconds the poll will be active after creation
     *
     * @var integer
     */
    protected $open_period;

    /**
     * Optional. Point in time (Unix timestamp) when the poll will be automatically closed
     *
     * @var integer
     */
    protected $close_date;

    /**
     * Optional. Description of the poll; for polls inside the Message object only
     *
     * @var string
     */
    protected $description;

    /**
     * Optional. Special entities like usernames, URLs, bot commands, etc. that appear in the description
     *
     * @var MessageEntity[]
     */
    protected $description_entities;

    /**
     * Optional. Media added to the poll description; for polls inside the Message object only
     *
     * @var PollMedia
     */
    protected $media;

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     *
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function getQuestion()
    {
        return $this->question;
    }

    /**
     * @param string $question
     *
     * @return $this
     */
    public function setQuestion($question)
    {
        $this->question = $question;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getQuestionEntities()
    {
        return $this->question_entities;
    }

    /**
     * @param MessageEntity[] $question_entities
     *
     * @return $this
     */
    public function setQuestionEntities($question_entities)
    {
        $this->question_entities = $question_entities;

        return $this;
    }

    /**
     * @return PollOption[]
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * @param PollOption[] $options
     *
     * @return $this
     */
    public function setOptions($options)
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @return integer
     */
    public function getTotalVoterCount()
    {
        return $this->total_voter_count;
    }

    /**
     * @param integer $total_voter_count
     *
     * @return $this
     */
    public function setTotalVoterCount($total_voter_count)
    {
        $this->total_voter_count = $total_voter_count;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsClosed()
    {
        return $this->is_closed;
    }

    /**
     * @param boolean $is_closed
     *
     * @return $this
     */
    public function setIsClosed($is_closed)
    {
        $this->is_closed = $is_closed;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsAnonymous()
    {
        return $this->is_anonymous;
    }

    /**
     * @param boolean $is_anonymous
     *
     * @return $this
     */
    public function setIsAnonymous($is_anonymous)
    {
        $this->is_anonymous = $is_anonymous;

        return $this;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowsMultipleAnswers()
    {
        return $this->allows_multiple_answers;
    }

    /**
     * @param boolean $allows_multiple_answers
     *
     * @return $this
     */
    public function setAllowsMultipleAnswers($allows_multiple_answers)
    {
        $this->allows_multiple_answers = $allows_multiple_answers;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isAllowsRevoting()
    {
        return $this->allows_revoting;
    }

    /**
     * @param boolean $allows_revoting
     *
     * @return $this
     */
    public function setAllowsRevoting($allows_revoting)
    {
        $this->allows_revoting = $allows_revoting;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isMembersOnly()
    {
        return $this->members_only;
    }

    /**
     * @param boolean $members_only
     *
     * @return $this
     */
    public function setMembersOnly($members_only)
    {
        $this->members_only = $members_only;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getCountryCodes()
    {
        return $this->country_codes;
    }

    /**
     * @param string[] $country_codes
     *
     * @return $this
     */
    public function setCountryCodes($country_codes)
    {
        $this->country_codes = $country_codes;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getCorrectOptionIds()
    {
        return $this->correct_option_ids;
    }

    /**
     * @param integer[] $correct_option_ids
     *
     * @return $this
     */
    public function setCorrectOptionIds($correct_option_ids)
    {
        $this->correct_option_ids = $correct_option_ids;

        return $this;
    }

    /**
     * @return string
     */
    public function getExplanation()
    {
        return $this->explanation;
    }

    /**
     * @param string $explanation
     *
     * @return $this
     */
    public function setExplanation($explanation)
    {
        $this->explanation = $explanation;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getExplanationEntities()
    {
        return $this->explanation_entities;
    }

    /**
     * @param MessageEntity[] $explanation_entities
     *
     * @return $this
     */
    public function setExplanationEntities($explanation_entities)
    {
        $this->explanation_entities = $explanation_entities;

        return $this;
    }

    /**
     * @return PollMedia
     */
    public function getExplanationMedia()
    {
        return $this->explanation_media;
    }

    /**
     * @param PollMedia $explanation_media
     *
     * @return $this
     */
    public function setExplanationMedia($explanation_media)
    {
        $this->explanation_media = $explanation_media;

        return $this;
    }

    /**
     * @return integer
     */
    public function getOpenPeriod()
    {
        return $this->open_period;
    }

    /**
     * @param integer $open_period
     *
     * @return $this
     */
    public function setOpenPeriod($open_period)
    {
        $this->open_period = $open_period;

        return $this;
    }

    /**
     * @return integer
     */
    public function getCloseDate()
    {
        return $this->close_date;
    }

    /**
     * @param integer $close_date
     *
     * @return $this
     */
    public function setCloseDate($close_date)
    {
        $this->close_date = $close_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return MessageEntity[]
     */
    public function getDescriptionEntities()
    {
        return $this->description_entities;
    }

    /**
     * @param MessageEntity[] $description_entities
     *
     * @return $this
     */
    public function setDescriptionEntities($description_entities)
    {
        $this->description_entities = $description_entities;

        return $this;
    }

    /**
     * @return PollMedia
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param PollMedia $media
     *
     * @return $this
     */
    public function setMedia($media)
    {
        $this->media = $media;

        return $this;
    }

    /**
     * Alias of isIsClosed()
     *
     * @return boolean
     */
    public function isClosed()
    {
        return $this->is_closed;
    }

    /**
     * Alias of isIsAnonymous()
     *
     * @return boolean
     */
    public function isAnonymous()
    {
        return $this->is_anonymous;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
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
