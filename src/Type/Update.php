<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:41
 */

namespace Telegram\Type;

/**
 * This object represents an incoming update.
 * At most one of the optional parameters can be present in any given update.
 *
 * @package Telegram
 */
class Update extends Generic
{
    /**
     * The update‘s unique identifier. Update identifiers start from a certain positive number and increase sequentially. This ID becomes especially handy if you’re using Webhooks, since it allows you to ignore repeated updates or to restore the correct update sequence, should they get out of order.
     *
     * @var integer
     */
    public $update_id;

    /**
     * Optional. New incoming message of any kind — text, photo, sticker, etc.
     *
     * @var Message
     */
    public $message;

    /**
     * Optional. New version of a message that is known to the bot and was edited
     *
     * @var Message
     */
    public $edited_message;

    /**
     * Optional. New incoming channel post of any kind — text, photo, sticker, etc.
     *
     * @var Message
     */
    public $channel_post;

    /**
     * Optional. New version of a channel post that is known to the bot and was edited
     *
     * @var Message
     */
    public $edited_channel_post;

    /**
     * Optional. New incoming inline query
     *
     * @var InlineQuery
     */
    public $inline_query;

    /**
     * Optional. The result of an inline query that was chosen by a user and sent to their chat partner.
     *
     * @var ChosenInlineResult
     */
    public $chosen_inline_result;

    /**
     * Optional. New incoming callback query
     *
     * @var CallbackQuery
     */
    public $callback_query;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('update_id');

        $this->checkVarAndSet('message', true, 'Message');
        $this->checkVarAndSet('edited_message', true, 'Message');
        $this->checkVarAndSet('channel_post', true, 'Message');
        $this->checkVarAndSet('edited_channel_post', true, 'Message');
        $this->checkVarAndSet('inline_query', true, 'InlineQuery');
        $this->checkVarAndSet('chosen_inline_result', true, 'ChosenInlineResult');
        $this->checkVarAndSet('callback_query', true, 'CallbackQuery');

        $this->checkOneOf(array(
            'message',
            'edited_message',
            'channel_post',
            'edited_channel_post',
            'inline_query',
            'chosen_inline_result',
            'callback_query',
        ));
    }
}
