<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:36
 */

namespace Telegram\Type;

/**
 * This object represents one button of the reply keyboard. For simple text buttons String can be used instead of this object to specify text of the button. Optional fields are mutually exclusive.
 *
 * @package Telegram
 */
class KeyboardButton extends Generic
{
    /**
     * Text of the button. If none of the optional fields are used, it will be sent to the bot as a message when the button is pressed
     *
     * @var string
     */
    public $text;

    /**
     * Optional. If True, the user's phone number will be sent as a contact when the button is pressed. Available in private chats only
     *
     * @var boolean
     */
    public $request_contact;

    /**
     * Optional. If True, the user's current location will be sent when the button is pressed. Available in private chats only
     *
     * @var boolean
     */
    public $request_location;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('text');

        $this->checkVarAndSet('request_contact', true);
        $this->checkVarAndSet('request_location', true);
    }
}
