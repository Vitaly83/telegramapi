<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 18:57
 */

namespace Telegram\Type;

/**
 * This object represents one size of a photo or a file / sticker thumbnail.
 *
 * @package Telegram
 */
class PhotoSize extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    public $file_id;

    /**
     * Photo width
     *
     * @var integer
     */
    public $width;

    /**
     * Photo height
     *
     * @var integer
     */
    public $height;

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

        $this->checkVarAndSet('file_size', true);
    }
}
