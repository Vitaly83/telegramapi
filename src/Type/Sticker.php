<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:11
 */

namespace Telegram\Type;

/**
 * This object represents a sticker.
 *
 * @package Telegram
 */
class Sticker extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    public $file_id;

    /**
     * Sticker width
     *
     * @var integer
     */
    public $width;

    /**
     * Sticker height
     *
     * @var integer
     */
    public $height;

    /**
     * Optional. Sticker thumbnail in .webp or .jpg format
     *
     * @var PhotoSize
     */
    public $thumb;

    /**
     * Optional. Emoji associated with the sticker
     *
     * @var string
     */
    public $emoji;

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

        $this->checkVarAndSet('thumb', true, 'PhotoSize');
        $this->checkVarAndSet('emoji', true);
        $this->checkVarAndSet('file_size', true);
    }
}
