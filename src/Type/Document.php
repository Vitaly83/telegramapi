<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:02
 */

namespace Telegram\Type;

/**
 * This object represents a general file (as opposed to photos, voice messages and audio files).
 *
 * @package Telegram
 */
class Document extends Generic
{
    /**
     * Unique file identifier
     *
     * @var string
     */
    public $file_id;

    /**
     * Optional. Document thumbnail as defined by sender
     *
     * @var PhotoSize
     */
    public $thumb;

    /**
     * Optional. Original filename as defined by sender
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
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('file_id');

        $this->checkVarAndSet('thumb', true, 'PhotoSize');
        $this->checkVarAndSet('file_name', true);
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
