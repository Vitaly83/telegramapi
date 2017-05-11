<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:42
 */

namespace Telegram\Type;

/**
 * This object represents an inline keyboard that appears right next to the message it belongs to.
 *
 * @package Telegram
 */
class InlineKeyboardMarkup extends Generic
{
    /**
     * Array of button rows, each represented by an Array of InlineKeyboardButton objects
     *
     * @var InlineKeyboardButton[][]
     */
    public $inline_keyboard;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        if ($this->checkVar('inline_keyboard', true)) {
            $this->inline_keyboard = array();
            foreach ($this->_data->inline_keyboard as $inline_keyboard) {
                $arr = array();
                foreach ($inline_keyboard as $item) {
                    $arr[] = new InlineKeyboardButton($item);
                }
                $this->inline_keyboard[] = $arr;
            }
        }
    }
}
