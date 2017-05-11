<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 07.01.17
 * Time: 19:29
 */

namespace Telegram\Type;

/**
 * This object represents a file ready to be downloaded. The file can be downloaded via the link https://api.telegram.org/file/bot<token>/<file_path>. It is guaranteed that the link will be valid for at least 1 hour. When the link expires, a new one can be requested by calling getFile [https://core.telegram.org/bots/api#getfile].
 * Maximum file size to download is 20 MB
 *
 * @package Telegram
 */
class File extends Generic
{
    /**
     * Unique identifier for this file
     *
     * @var string
     */
    public $file_id;

    /**
     * Optional. File size, if known
     *
     * @var integer
     */
    public $file_size;

    /**
     * Optional. File path. Use https://api.telegram.org/file/bot<token>/<file_path> to get the file.
     *
     * @var string
     */
    public $file_path;

    /**
     * @return string
     * @throws Exception
     */
    public function getFileLink() {
        $api = API::getInstance();
        $token = $api->getBotToken();
        if (!empty($token)) {
            throw new Exception('Bot token is not set');
        }
        return sprintf('https://api.telegram.org/file/bot%s/%s', $token, $this->file_path);
    }

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('file_id');

        $this->checkVarAndSet('file_size', true);
        $this->checkVarAndSet('file_path', true);
    }
}
