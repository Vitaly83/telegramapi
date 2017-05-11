<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:19
 */

namespace Telegram\Type;

/**
 * This object represents a phone contact.
 *
 * @package Telegram
 */
class Contact extends Generic
{
    /**
     * Contact's phone number
     *
     * @var string
     */
    public $phone_number;

    /**
     * Contact's first name
     *
     * @var string
     */
    public $first_name;

    /**
     * Optional. Contact's last name
     *
     * @var string
     */
    public $last_name;

    /**
     * Optional. Contact's user identifier in Telegram
     *
     * @var integer
     */
    public $user_id;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('phone_number');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
        $this->checkVarAndSet('user_id', true);
    }
}
