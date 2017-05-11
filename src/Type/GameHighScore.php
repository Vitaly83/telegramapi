<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:38
 */

namespace Telegram\Type;

/**
 * This object represents one row of the high scores table for a game.
 *
 * @package Telegram
 */
class GameHighScore extends Generic
{
    /**
     * Position in high score table for the game
     *
     * @var integer
     */
    public $position;

    /**
     * User
     *
     * @var User
     */
    public $user;

    /**
     * Score
     *
     * @var integer
     */
    public $score;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('position');
        $this->checkVarAndSet('user', false, 'User');
        $this->checkVarAndSet('score');
    }
}
