<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:06
 */

namespace Telegram\Type;

/**
 * Represents a Game.
 * Note: This will only work in Telegram versions released after October 1, 2016. Older clients will not display any inline results if a game result is among them.
 *
 * @package Telegram
 */
class InlineQueryResultGame extends InlineQueryResult
{
    /**
     * Type of the result, must be game
     *
     * @var string
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    public $id;

    /**
     * Short name of the game
     *
     * @var string
     */
    public $game_short_name;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('game_short_name');

        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
    }
}
