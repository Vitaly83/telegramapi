<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:14
 */

namespace Telegram\Type;

/**
 * This object represents a video file.
 *
 * @package Telegram
 */
class Video extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    public $file_id;

    /**
     * Video width as defined by sender
     *
     * @var integer
     */
    public $width;

    /**
     * Video height as defined by sender
     *
     * @var integer
     */
    public $height;

    /**
     * Duration of the video in seconds as defined by sender
     *
     * @var integer
     */
    public $duration;

    /**
     * Optional. Video thumbnail
     *
     * @var PhotoSize
     */
    public $thumb;

    /**
     * Optional. Mime type of a file as defined by sender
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
        $this->checkVarAndSet('width');
        $this->checkVarAndSet('height');
        $this->checkVarAndSet('duration');

        $this->checkVarAndSet('thumb', true, 'PhotoSize');
        $this->checkVarAndSet('mime_type', true);
        $this->checkVarAndSet('file_size', true);
    }
}
