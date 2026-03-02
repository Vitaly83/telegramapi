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
     * Optional. Special entities that appear in the question. Currently, only custom emoji entities are allowed in
     * poll questions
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
     * Optional. 0-based identifier of the correct answer option. Available only for polls in the quiz mode, which are
     * closed, or was sent (not forwarded) by the bot or to the private chat with the bot.
     *
     * @var integer
     */
    protected $correct_option_id;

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
     * @return integer
     */
    public function getCorrectOptionId()
    {
        return $this->correct_option_id;
    }

    /**
     * @param integer $correct_option_id
     *
     * @return $this
     */
    public function setCorrectOptionId($correct_option_id)
    {
        $this->correct_option_id = $correct_option_id;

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

        $this->checkVarAndSet('correct_option_id', true);
        $this->checkVarAndSet('explanation', true);
        $this->checkVarArrayAndSet('question_entities', true, MessageEntity::class);
        $this->checkVarArrayAndSet('explanation_entities', true, MessageEntity::class);
        $this->checkVarArrayAndSet('open_period', true);
        $this->checkVarArrayAndSet('close_date', true);
    }
}
