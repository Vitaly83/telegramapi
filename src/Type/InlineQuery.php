<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:44
 */

namespace Telegram\Type;

/**
 * This object represents an incoming inline query. When the user sends an empty query, your bot could return some default or trending results.
 *
 * @package Telegram
 */
class InlineQuery extends Generic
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
     * Optional. Sender location, only for bots that request user location
     *
     * @var Location
     */
    public $location;

    /**
     * Text of the query (up to 512 characters)
     *
     * @var string
     */
    public $query;

    /**
     * Offset of the results to be returned, can be controlled by the bot
     *
     * @var string
     */
    public $offset;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('from', false, 'User');
        $this->checkVarAndSet('query');
        $this->checkVarAndSet('offset');

        $this->checkVarAndSet('location', true, 'Location');
    }
}
