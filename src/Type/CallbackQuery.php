<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:14
 */

namespace Telegram\Type;

/**
 * This object represents an incoming callback query from a callback button in an inline keyboard. If the button that originated the query was attached to a message sent by the bot, the field message will be present. If the button was attached to a message sent via the bot (in inline mode), the field inline_message_id will be present. Exactly one of the fields data or game_short_name will be present.
 *
 * @package Telegram
 */
class CallbackQuery extends Generic
{
    /**
     * Unique identifier for this query
     *
     * @var string
     */
    public $id;

    /**
     * Sender
     *
     * @var User
     */
    public $from;

    /**
     * Optional. Message with the callback button that originated the query. Note that message content and message date will not be available if the message is too old
     *
     * @var Message
     */
    public $message;

    /**
     * Optional. Identifier of the message sent via the bot in inline mode, that originated the query.
     *
     * @var string
     */
    public $inline_message_id;

    /**
     * Global identifier, uniquely corresponding to the chat to which the message with the callback button was sent. Useful for high scores in games.
     *
     * @var string
     */
    public $chat_instance;

    /**
     * Optional. Data associated with the callback button. Be aware that a bad client can send arbitrary data in this field.
     *
     * @var string
     */
    public $data;

    /**
     * Optional. Short name of a Game to be returned, serves as the unique identifier for the game
     *
     * @var string
     */
    public $game_short_name;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, 'User');
        $this->checkVarAndSet('chat_instance');

        $this->checkVarAndSet('message', true, 'Message');
        $this->checkVarAndSet('inline_message_id', true);
        $this->checkVarAndSet('data', true);
        $this->checkVarAndSet('game_short_name', true);

        $this->checkOneOf(array(
            'data',
            'game_short_name',
        ));
    }
}
