<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:07
 */

namespace Telegram\Type;

/**
 * You can provide an animation for your game so that it looks stylish in chats (check out Lumberjack for an example). This object represents an animation file to be displayed in the message containing a game.
 *
 * @package Telegram
 */
class Animation extends Generic
{
    /**
     * Unique file identifier
     *
     * @var string
     */
    public $file_id;

    /**
     * Optional. Animation thumbnail as defined by sender
     *
     * @var PhotoSize
     */
    public $thumb;

    /**
     * Optional. Original animation filename as defined by sender
     *
     * @var string
     */
    public $file_name;

    /**
     * Optional. MIME type of the file as defined by sender
     *
     * @var string
     */
    public $mime_type;

    /**
     * Optional. File size
     *
     * @var integer
     */
    public $file_size;

    /**
     * @inheritdoc
     */
    public function _check()
    {
        $this->checkVarAndSet('file_id');

        $this->checkVarAndSet('thumb', true);
        $this->checkVarAndSet('file_name', true);
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
