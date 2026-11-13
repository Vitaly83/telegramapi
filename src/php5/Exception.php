<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2026 Vitaly Khatlamadzhiyan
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

namespace Telegram;

use stdClass;
use Telegram\Type\ResponseParameters;

/**
 * Class Exception
 *
 * @see     https://core.telegram.org/bots/api#responseparameters
 *
 * @package Telegram
 */
class Exception extends \Exception
{
    /**
     * @var array
     */
    private $request = [];

    /**
     * @var array
     */
    private $response = [];

    /**
     * Exception constructor.
     *
     * @param string          $message
     * @param integer         $code
     * @param stdClass|array  $request
     * @param stdClass|array  $response
     * @param \Throwable|null $previous
     */
    public function __construct(
        $message = '',
        $code = 0,
        $request = null,
        $response = null,
        $previous = null
    ) {
        parent::__construct($message, (int)$code, $previous instanceof \Exception ? $previous : null);

        $this->request = (array)$request;
        $this->response = (array)$response;
    }

    /**
     * @return array
     */
    public function getRequest()
    {
        return $this->request;
    }

    /**
     * @return array
     */
    public function getResponse()
    {
        return $this->response;
    }

    /**
     * Information about why a request was unsuccessful (flood control, chat migration)
     *
     * @return ResponseParameters|null
     */
    public function getParameters()
    {
        if (!isset($this->response['parameters']) || !$this->response['parameters'] instanceof stdClass) {
            return null;
        }

        return new ResponseParameters($this->response['parameters']);
    }

    /**
     * In case of exceeding flood control (error 429), the number of seconds left to wait before the request
     * can be repeated
     *
     * @return integer|null
     */
    public function getRetryAfter()
    {
        $parameters = $this->getParameters();

        return $parameters === null || $parameters->getRetryAfter() === null ? null : (int)$parameters->getRetryAfter();
    }

    /**
     * The group has been migrated to a supergroup with the specified identifier
     *
     * @return integer|null
     */
    public function getMigrateToChatId()
    {
        $parameters = $this->getParameters();

        return $parameters === null || $parameters->getMigrateToChatId() === null
            ? null
            : (int)$parameters->getMigrateToChatId();
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return 'TELEGRAM_API: ' . parent::__toString();
    }
}
