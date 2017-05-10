<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 17.01.17
 * Time: 23:51
 */

namespace Telegram;

/**
 * Class Exception
 * @package Telegram
 */
class Exception extends \Exception
{
    /**
     * @return string
     */
    public function __toString()
    {
        return 'TELEGRAM_API: ' . parent::__toString();
    }
}
