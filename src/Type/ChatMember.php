<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:24
 */

namespace Telegram\Type;

/**
 * This object contains information about one member of the chat.
 *
 * @package Telegram
 */
class ChatMember extends Generic
{
    const STATUS_CREATOR       = 'creator';
    const STATUS_ADMINISTRATOR = 'administrator';
    const STATUS_MEMBER        = 'member';
    const STATUS_LEFT          = 'left';
    const STATUS_KICKED        = 'kicked';

    /**
     * Information about the user
     *
     * @var User
     */
    public $user;

    /**
     * The member's status in the chat. Can be “creator”, “administrator”, “member”, “left” or “kicked”
     *
     * @var string
     */
    public $status;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('user', false, 'User');
        $this->checkVarAndSet('status');
    }
}
