<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:48
 */

namespace Telegram\Type;

/**
 * Represents a result of an inline query that was chosen by the user and sent to their chat partner.
 *
 * @package Telegram
 */
class ChosenInlineResult extends Generic
{
    /**
     * The unique identifier for the result that was chosen
     *
     * @var string
     */
    public $result_id;

    /**
     * The user that chose the result
     *
     * @var User
     */
    public $from;

    /**
     * Optional. Sender location, only for bots that require user location
     *
     * @var Location
     */
    public $location;

    /**
     * Optional. Identifier of the sent inline message. Available only if there is an inline keyboard attached to the message. Will be also received in callback queries and can be used to edit the message.
     *
     * @var string
     */
    public $inline_message_id;

    /**
     * The query that was used to obtain the result
     *
     * @var string
     */
    public $query;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('result_id');
        $this->checkVarAndSet('from', false, 'User');
        $this->checkVarAndSet('query');

        $this->checkVarAndSet('location', true, 'Location');
        $this->checkVarAndSet('inline_message_id', true);
    }
}
