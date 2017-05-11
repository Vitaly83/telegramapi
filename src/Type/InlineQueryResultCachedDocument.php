<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 14.01.17
 * Time: 0:10
 */

namespace Telegram\Type;

/**
 * Represents a link to a file stored on the Telegram servers. By default, this file will be sent by the user with an optional caption. Alternatively, you can use input_message_content to send a message with the specified content instead of the file.
 * Note: This will only work in Telegram versions released after 9 April, 2016. Older clients will ignore them.
 *
 * @package Telegram
 */
class InlineQueryResultCachedDocument extends InlineQueryResult
{
    /**
     * Type of the result, must be document
     *
     * @var string
     */
    public $type;

    /**
     * Unique identifier for this result, 1-64 bytes
     *
     * @var string
     */
    public $id;

    /**
     * Title for the result
     *
     * @var string
     */
    public $title;

    /**
     * A valid file identifier for the file
     *
     * @var string
     */
    public $document_file_id;

    /**
     * Optional. Short description of the result
     *
     * @var string
     */
    public $description;

    /**
     * Optional. Caption of the document to be sent, 0-200 characters
     *
     * @var string
     */
    public $caption;

    /**
     * Optional. Inline keyboard attached to the message
     *
     * @var InlineKeyboardMarkup
     */
    public $reply_markup;

    /**
     * Optional. Content of the message to be sent instead of the file
     *
     * @var InputMessageContent
     */
    public $input_message_content;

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
        $this->checkVarAndSet('document_file_id');

        $this->checkVarAndSet('description', true);
        $this->checkVarAndSet('caption', true);
        $this->checkVarAndSet('reply_markup', true, 'InlineKeyboardMarkup');
        $this->checkVarAndSet('input_message_content', true, 'InputMessageContent');
    }
}
