<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:28
 */

namespace Telegram\Type;

/**
 * This object represent a user's profile pictures.
 *
 * @package Telegram
 */
class UserProfilePhotos extends Generic
{
    /**
     * Total number of profile pictures the target user has
     *
     * @var integer
     */
    public $total_count;

    /**
     * Requested profile pictures (in up to 4 sizes each)
     *
     * @var PhotoSize[][]
     */
    public $photos;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('total_count');
        if ($this->checkVar('photos')) {
            $this->photos = array();
            foreach ($this->_data->photos as $photo) {
                $arr = array();
                foreach ($photo as $item) {
                    $arr[] = new PhotoSize($item);
                }
                $this->photos[] = $arr;
            }
        }
    }
}
