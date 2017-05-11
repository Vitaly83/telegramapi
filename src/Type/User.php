<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 18:11
 */

namespace Telegram\Type;

/**
 * This object represents a Telegram user or bot.
 *
 * @package Telegram
 */
class User extends Generic
{
    /**
     * Unique identifier for this user or bot
     *
     * @var integer
     */
    public $id;

    /**
     * User‘s or bot’s first name
     *
     * @var string
     */
    public $first_name;

    /**
     * Optional. User‘s or bot’s last name
     *
     * @var string
     */
    public $last_name;

    /**
     * Optional. User‘s or bot’s username
     *
     * @var string
     */
    public $username;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('username', true);
    }
}
