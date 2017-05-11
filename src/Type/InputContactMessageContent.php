<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:36
 */

namespace Telegram\Type;

/**
 * Represents the content of a contact message to be sent as the result of an inline query.
 *
 * @package Telegram
 */
class InputContactMessageContent extends InputMessageContent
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
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('phone_number');
        $this->checkVarAndSet('first_name');

        $this->checkVarAndSet('last_name', true);
    }
}
