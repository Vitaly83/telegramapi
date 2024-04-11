<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2024 Vitaly Khatlamadzhiyan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */

namespace Telegram\Type;

use Telegram\Exception;

/**
 * This object represent a user's profile pictures.
 *
 * @see     https://core.telegram.org/bots/api#userprofilephotos
 *
 * @package Telegram\Type
 */
class UserProfilePhotos extends Generic
{
    /**
     * Total number of profile pictures the target user has
     *
     * @var integer
     */
    protected $total_count;

    /**
     * Requested profile pictures (in up to 4 sizes each)
     *
     * @var PhotoSize[][]
     */
    protected $photos;

    /**
     * @return integer
     */
    public function getTotalCount()
    {
        return $this->total_count;
    }

    /**
     * @param integer $total_count
     *
     * @return $this
     */
    public function setTotalCount($total_count)
    {
        $this->total_count = $total_count;

        return $this;
    }

    /**
     * @return PhotoSize[][]
     */
    public function getPhotos()
    {
        return $this->photos;
    }

    /**
     * @param PhotoSize[][] $photos
     *
     * @return $this
     */
    public function setPhotos($photos)
    {
        $this->photos = $photos;

        return $this;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        $this->checkVarAndSet('total_count');
        $this->checkVar('photos', false, function ($var) {
            $this->$var = array_map(function ($arr) {
                return array_map(function ($item) {
                    return new PhotoSize($item);
                }, $arr);
            }, $this->_data->$var);
        });
    }
}
