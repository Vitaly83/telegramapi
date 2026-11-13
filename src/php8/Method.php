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

use CURLFile;
use stdClass;
use Telegram\Type\Generic;

/**
 * Method definition
 *
 * @package Telegram
 */
class Method
{
    const string TYPE_BOOLEAN = 'boolean';
    const string TYPE_STRING  = 'string';
    const string TYPE_INTEGER = 'integer';
    const string TYPE_FLOAT   = 'float';

    /**
     * Names of required params
     *
     * @var string[]
     */
    private array $required;

    /**
     * Names of optional params
     *
     * @var string[]
     */
    private array $optional;

    /**
     * Possible types of the result
     *
     * @var string[]
     */
    private array $type;

    /**
     * Result is an array
     *
     * @var boolean
     */
    private bool $isArray;

    /**
     * Order of params in calls, if it differs from "required, then optional"
     *
     * @var string[]|null
     */
    private ?array $order;

    /**
     * Method constructor.
     *
     * @param string[]      $required
     * @param string[]      $optional
     * @param string[]      $type
     * @param boolean       $isArray
     * @param string[]|null $order    Order of params in calls, if it differs from "required, then optional"
     */
    public function __construct(
        array $required,
        array $optional,
        array $type,
        bool $isArray = false,
        ?array $order = null
    ) {
        $this->required = $required;
        $this->optional = $optional;
        $this->type = $type;
        $this->isArray = $isArray;
        $this->order = $order;
    }

    /**
     * @return string[]
     */
    public function getRequired(): array
    {
        return $this->required;
    }

    /**
     * @return string[]
     */
    public function getOptional(): array
    {
        return $this->optional;
    }

    /**
     * @return string[]
     */
    public function getType(): array
    {
        return $this->type;
    }

    /**
     * @return boolean
     */
    public function isArray(): bool
    {
        return $this->isArray;
    }

    /**
     * Prepare request data
     *
     * @param array $params Values of params in order: required, optional
     *
     * @return array
     * @throws Exception
     */
    public function prepareRequestData(array $params): array
    {
        $keys = $this->order !== null ? $this->order : array_merge($this->required, $this->optional);
        $params = array_values($params);
        if (count($params) > count($keys)) {
            throw new Exception(sprintf('Too many params: %d given, %d expected', count($params), count($keys)));
        }
        $data = count($params) > 0 ? array_combine(array_slice($keys, 0, count($params)), $params) : [];

        foreach ($this->required as $item) {
            $value = array_key_exists($item, $data) ? $data[$item] : null;
            if ($value === null || $value === '' || $value === []) {
                throw new Exception(sprintf('Required param "%s" is empty', $item));
            }
        }

        $result = [];
        $files = [];
        foreach ($data as $key => $value) {
            if ($value !== API::DEFAULT_OPTIONAL_VALUE) {
                $result[$key] = self::serialize($key, $value, $files);
            }
        }
        // Files inside objects (InputMedia, InputSticker, ...) are uploaded as "attach://<name>"
        foreach ($files as $name => $file) {
            $result[$name] = $file;
        }

        return $result;
    }

    /**
     * @param mixed $result
     *
     * @return mixed
     */
    public function castResult(mixed $result): mixed
    {
        if ($this->isArray && is_array($result)) {
            $cast = array();
            foreach ($result as $key => $value) {
                $cast[$key] = $this->castType($value);
            }
            return $cast;
        }

        return $this->castType($result);
    }

    /**
     * @param mixed $value
     *
     * @return mixed
     * @throws Exception
     */
    public function castType(mixed $value): mixed
    {
        foreach ($this->type as $type) {
            switch ($type) {
                case self::TYPE_BOOLEAN:
                    if (is_bool($value)) {
                        return $value;
                    }
                    break;
                case self::TYPE_INTEGER:
                    if (is_int($value)) {
                        return $value;
                    }
                    break;
                case self::TYPE_FLOAT:
                    if (is_float($value) || is_int($value)) {
                        return (float)$value;
                    }
                    break;
                case self::TYPE_STRING:
                    if (is_string($value)) {
                        return $value;
                    }
                    break;
                default:
                    if ($value instanceof stdClass) {
                        return Generic::create($type, $value);
                    }
            }
        }

        return $value;
    }

    /**
     * Value of the request param: objects and arrays are JSON-serialized, files are sent as is
     *
     * @param string $key
     * @param mixed  $value
     * @param array  $files Files inside objects: [attach name => file]
     *
     * @return mixed
     * @throws Exception
     */
    private static function serialize(string $key, mixed $value, array &$files): mixed
    {
        if ($value instanceof CURLFile) {
            return $value;
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_array($value) || is_object($value)) {
            $json = json_encode(self::normalize($value, $files), JSON_UNESCAPED_UNICODE);
            if ($json === false) {
                throw new Exception(sprintf('Unable to encode param "%s" as JSON: %s', $key, json_last_error_msg()));
            }
            return $json;
        }

        return $value;
    }

    /**
     * @param mixed $value
     * @param array $files Files inside objects: [attach name => file]
     *
     * @return mixed
     * @throws Exception
     */
    private static function normalize(mixed $value, array &$files): mixed
    {
        if ($value instanceof CURLFile) {
            $name = 'file' . count($files);
            $files[$name] = $value;
            return 'attach://' . $name;
        }
        if ($value instanceof Generic) {
            $value = $value->__toArray();
        } elseif ($value instanceof stdClass) {
            $value = (array)$value;
        }
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::normalize($item, $files);
            }
        }

        return $value;
    }
}
