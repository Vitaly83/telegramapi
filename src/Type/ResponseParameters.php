<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 22:28
 */

namespace Telegram\Type;

/**
 * Contains information about why a request was unsuccessfull.
 *
 * @package Telegram
 */
class ResponseParameters extends Generic
{
    /**
     * Optional. The group has been migrated to a supergroup with the specified identifier. This number may be greater than 32 bits and some programming languages may have difficulty/silent defects in interpreting it. But it is smaller than 52 bits, so a signed 64 bit integer or double-precision float type are safe for storing this identifier.
     *
     * @var integer
     */
    public $migrate_to_chat_id;

    /**
     * Optional. In case of exceeding flood control, the number of seconds left to wait before the request can be repeated
     *
     * @var integer
     */
    public $retry_after;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('migrate_to_chat_id', true);
        $this->checkVarAndSet('retry_after', true);
    }
}
