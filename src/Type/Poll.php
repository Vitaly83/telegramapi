<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
     * Poll question, 1-255 characters
     *
     * @var string
     */
    protected $question;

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
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getQuestion()
    {
        return $this->question;
    }

    /**
     * @return PollOption[]
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * @return int
     */
    public function getTotalVoterCount()
    {
        return $this->total_voter_count;
    }

    /**
     * @return bool
     */
    public function isIsClosed()
    {
        return $this->is_closed;
    }

    /**
     * @return bool
     */
    public function isIsAnonymous()
    {
        return $this->is_anonymous;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @return bool
     */
    public function isAllowsMultipleAnswers()
    {
        return $this->allows_multiple_answers;
    }

    /**
     * @return int
     */
    public function getCorrectOptionId()
    {
        return $this->correct_option_id;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    public function _check()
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
    }
}
