<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:22
 */

namespace Telegram\Type;

/**
 * Upon receiving a message with this object, Telegram clients will display a reply interface to the user (act as if the user has selected the bot‘s message and tapped ’Reply'). This can be extremely useful if you want to create user-friendly step-by-step interfaces without having to sacrifice privacy mode.
 *
 * @package Telegram
 */
class ForceReply extends Generic
{
    /**
     * Shows reply interface to the user, as if they manually selected the bot‘s message and tapped ’Reply'
     *
     * @var boolean
     */
    public $force_reply = true;

    /**
     * Optional. Use this parameter if you want to force reply from specific users only.
     * Targets:
     * 1) users that are @mentioned in the text of the Message object;
     * 2) if the bot's message is a reply (has reply_to_message_id), sender of the original message.
     *
     * @var boolean
     */
    public $selective;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('force_reply');

        $this->checkVarAndSet('selective', true);
    }
}
