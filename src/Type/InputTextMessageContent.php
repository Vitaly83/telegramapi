<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:27
 */

namespace Telegram\Type;

/**
 * Represents the content of a text message to be sent as the result of an inline query.
 *
 * @package Telegram
 */
class InputTextMessageContent extends InputMessageContent
{
    /**
     * Text of the message to be sent, 1-4096 characters
     *
     * @var string
     */
    public $message_text;

    /**
     * Optional. Send Markdown or HTML, if you want Telegram apps to show bold, italic, fixed-width text or inline URLs in your bot's message.
     *
     * @var string
     */
    public $parse_mode;

    /**
     * Optional. Disables link previews for links in the sent message
     *
     * @var boolean
     */
    public $disable_web_page_preview;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('message_text');

        $this->checkVarAndSet('parse_mode', true);
        $this->checkVarAndSet('disable_web_page_preview', true);
    }
}
