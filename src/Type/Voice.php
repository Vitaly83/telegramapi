<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:16
 */

namespace Telegram\Type;

/**
 * This object represents a voice note.
 *
 * @package Telegram
 */
class Voice extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    public $file_id;

    /**
     * Duration of the audio in seconds as defined by sender
     *
     * @var integer
     */
    public $duration;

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
        $this->checkVarAndSet('duration');

        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
