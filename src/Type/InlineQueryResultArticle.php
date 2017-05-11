<?php
/**
 *
 *
 * @comment Created by PhpStorm.
 * @author: "Vitaly Khatlamadzhiyan" <vitaly.khatlamadzhiyan@orbitsoft.com>
 * @date: 13.01.17
 * @time: 8:25
 */

namespace Telegram\Type;

/**
 * Represents a link to an article or web page.
 *
 * @package Telegram
 */
class InlineQueryResultArticle extends InlineQueryResult
{
    /**
     * Type of the result, must be article
     *
     * @var string
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 Bytes
     *
     * @var string
     */
    public $id;

    /**
     * Title of the result
     *
     * @var string
     */
    public $title;

    /**
     * Content of the message to be sent
     *
     * @var InputMessageContent
     */
    public $input_message_content;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. URL of the result
     *
     * @var string
     */
    public $url;

    /**
     * Optional. Pass True, if you don't want the URL to be shown in the message
     *
     * @var boolean
     */
    public $hide_url;

    /**
     * Optional. Short description of the result
     *
     * @var string
     */
    public $description;

    /**
     * Optional. Url of the thumbnail for the result
     *
     * @var string
     */
    public $thumb_url;

    /**
     * Optional. Thumbnail width
     *
     * @var integer
     */
    public $thumb_width;

    /**
     * Optional. Thumbnail height
     *
     * @var integer
     */
    public $thumb_height;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('id');
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('input_message_content', false, 'InputMessageContent');

        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('hide_url', true);
        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('thumb_url', true);
        $this->checkVarAndSet('thumb_width', true);
        $this->checkVarAndSet('thumb_height', true);
    }
}
