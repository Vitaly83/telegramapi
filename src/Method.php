<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2025 Vitaly Khatlamadzhiyan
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

/**
 * Method definition
 *
 * @package Telegram
 */
class Method
{
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_STRING  = 'string';
    const TYPE_INTEGER = 'integer';

    /**
     * @var array
     */
    private $required;

    /**
     * @var array
     */
    private $optional;

    /**
     * @var array
     */
    private $type;

    /**
     * @var boolean
     */
    private $isArray;

    /**
     * Method constructor.
     *
     * @param array   $required
     * @param array   $optional
     * @param array   $type
     * @param boolean $isArray
     */
    public function __construct(array $required, array $optional, array $type, $isArray = false)
    {
        $this->required = $required;
        $this->optional = $optional;
        $this->type = $type;
        $this->isArray = $isArray;
    }

    /**
     * Prepare request data
     *
     * @param array $params
     *
     * @return array
     * @throws Exception
     */
    public function prepareRequestData(array $params)
    {
        $keys = array_merge($this->required, $this->optional);
        if (count($keys) > count($params)) {
            $keys = array_slice($keys, 0, count($params));
        }
        $data = array_combine($keys, $params);

        foreach ($this->required as $item) {
            if (!is_object($data[$item]) && ($data[$item] === null || (string)$data[$item] === '')) {
                throw new Exception(sprintf('Required param "%s" is empty', $item));
            }
        }
        foreach ($this->optional as $item) {
            if (array_key_exists($item, $data) && $data[$item] === API::DEFAULT_OPTIONAL_VALUE) {
                unset($data[$item]);
            }
        }

        return $data;
    }

    /**
     * @param stdClass $result
     *
     * @return mixed
     */
    public function castResult(stdClass $result)
    {
        if (is_array($result)) {
            foreach ($result as $key => $value) {
                $result[$key] = $this->castType($value);
            }
        } else {
            $result = array($this->castType($result));
        }

        return $result;
    }

    /**
     * @param mixed $value
     *
     * @return mixed
     */
    public function castType($value) {
        $result = $value;

        foreach ($this->type as $type) {
            try {
                switch ($type) {
                    case self::TYPE_BOOLEAN:
                        $result = (boolean)$value;
                        break;
                    case self::TYPE_INTEGER:
                        $result = (integer)$value;
                        break;
                    case self::TYPE_STRING:
                        $result = (string)$value;
                        break;
                    default:
                        $result = new $type($value);
                }
                break;
            } catch (\Exception $e) {
                continue;
            }
        }

        return $result;
    }
}
