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

namespace Telegram\Type;

use ReflectionClass;
use ReflectionException;
use stdClass;
use Telegram\Exception;

/**
 * Base class of all types
 *
 * Received data is checked softly by default: a missing required field stays null, so a change of the API
 * (a required field became optional) does not break processing of updates. Objects created for sending are always
 * checked strictly. Strict checks of received data: Generic::setStrictData(true).
 *
 * @method array toArray(bool $all = false) Fields as an array (nested objects too), $all - including empty fields
 *
 * @package Telegram\Type
 */
abstract class Generic
{
    /**
     * Received data
     *
     * @var stdClass|null
     */
    protected ?stdClass $_data = null;

    /**
     * Strict checks of received data: an exception for a missing required field
     *
     * @var boolean
     */
    private static bool $_strictData = false;

    /**
     * @param boolean $strict
     */
    public static function setStrictData(bool $strict): void
    {
        self::$_strictData = (bool)$strict;
    }

    /**
     * @return boolean
     */
    public static function isStrictData(): bool
    {
        return self::$_strictData;
    }

    /**
     * Received data as is: including fields, which are not described in this version of the library
     *
     * @return stdClass|null
     */
    public function getRawData(): ?stdClass
    {
        return $this->_data;
    }

    /**
     * Type constructor.
     *
     * @param stdClass|null $data
     *
     * @throws Exception
     */
    public function __construct(?stdClass $data = null)
    {
        if ($data instanceof stdClass) {
            $this->_data = $data;

            $this->_check();
        }
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    abstract protected function _check(): void;

    /**
     * Create an object of the type, for abstract types the child type is chosen by getClass().
     * Data of unknown child types is returned as is.
     *
     * @param string $className
     * @param mixed  $data
     *
     * @return Generic|mixed
     * @throws Exception
     */
    public static function create(string $className, mixed $data): mixed
    {
        if (!$data instanceof stdClass) {
            return $data;
        }
        try {
            $class = new ReflectionClass($className);
        } catch (ReflectionException $e) {
            throw new Exception(sprintf('Class "%s" doesn\'t exist', $className));
        }
        if ($class->isAbstract()) {
            if (!$class->hasMethod('getClass')) {
                throw new Exception(sprintf('Abstract class "%s" doesn\'t contain method getClass()', $className));
            }
            $className = $className::getClass($data);
            if ($className === null) {
                return $data;
            }
        }

        return new $className($data);
    }

    /**
     * @param string  $className
     * @param mixed   $data
     * @param integer $depth
     *
     * @return array|mixed
     * @throws Exception
     */
    public static function createArray(string $className, mixed $data, int $depth = 1): mixed
    {
        if ($depth <= 0) {
            return self::create($className, $data);
        }
        if (!is_array($data)) {
            return $data;
        }
        $result = array();
        foreach ($data as $key => $item) {
            $result[$key] = self::createArray($className, $item, $depth - 1);
        }

        return $result;
    }

    /**
     * @param string $name
     * @param array  $arguments
     *
     * @return $this|array|boolean|mixed
     * @throws Exception
     */
    public function __call(string $name, array $arguments): mixed
    {
        if ($name === 'toArray') {
            return $this->__toArray(reset($arguments));
        } elseif (substr($name, 0, 2) === 'is') {
            $var = self::propertyName(substr($name, 2));
            if (property_exists($this, $var)) {
                return (bool)$this->$var;
            }
            throw new Exception(sprintf('Variable "%s" not exists', $var));
        }
        $action = substr($name, 0, 3);
        if ($action === 'get' || $action === 'set') {
            $var = self::propertyName(substr($name, 3));
            if (!property_exists($this, $var)) {
                throw new Exception(sprintf('Variable "%s" not exists', $var));
            }
            if ($action === 'get') {
                return $this->$var;
            }
            $this->$var = reset($arguments);
            return $this;
        }
        throw new Exception(sprintf('Method "%s" not exists', $name));
    }

    /**
     * @param string $name
     *
     * @return string
     */
    private static function propertyName(string $name): string
    {
        return ltrim(preg_replace_callback('~([A-Z])~', function ($match) {
            return '_' . strtolower($match[1]);
        }, $name), '_');
    }

    /**
     * @param boolean $all Include empty fields
     *
     * @return array
     * @throws Exception
     */
    public function __toArray(bool $all = false): array
    {
        if ($this->_data === null) {
            $this->_check();
        }
        $data = array();
        foreach (get_object_vars($this) as $key => $value) {
            if ($key[0] !== '_' && ($all || $value !== null)) {
                $data[$key] = self::export($value, $all);
            }
        }

        return $data;
    }

    /**
     * @param mixed   $value
     * @param boolean $all
     *
     * @return mixed
     * @throws Exception
     */
    private static function export(mixed $value, bool $all): mixed
    {
        if ($value instanceof Generic) {
            return $value->__toArray($all);
        }
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::export($item, $all);
            }
        }

        return $value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        try {
            return (string)json_encode($this->__toArray(), JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Check the field and set its value (as object of $className)
     *
     * @param string      $var
     * @param boolean     $optional
     * @param string|null $className
     *
     * @throws Exception
     */
    protected function checkVarAndSet(string $var, bool $optional = false, ?string $className = null): void
    {
        $this->checkVar($var, $optional, function ($var) use ($className) {
            $value = $this->_data !== null ? $this->_data->$var : $this->$var;
            $this->assign($var, $className === null ? $value : self::create($className, $value));
        });
    }

    /**
     * Set the field value: received data of an unexpected type does not break processing (null, see getRawData())
     *
     * @param string $var
     * @param mixed  $value
     */
    private function assign(string $var, mixed $value): void
    {
        try {
            $this->$var = $value;
        } catch (\TypeError $e) {
            if ($this->_data === null || self::$_strictData) {
                throw $e;
            }
            $this->$var = null;
        }
    }

    /**
     * Check the array field and set its value (as array of objects of $className)
     *
     * @param string      $var
     * @param boolean     $optional
     * @param string|null $className
     * @param integer     $depth     Depth of the array: 2 for "Array of Array of ..."
     *
     * @throws Exception
     */
    protected function checkVarArrayAndSet(
        string $var,
        bool $optional = false,
        ?string $className = null,
        int $depth = 1
    ): void {
        $this->checkVar($var, $optional, function ($var) use ($className, $depth) {
            $value = $this->_data !== null ? $this->_data->$var : $this->$var;
            if ($value !== null && !is_array($value)) {
                if ($this->_data !== null && !self::$_strictData) {
                    // Received data of an unexpected type: null, see getRawData()
                    $this->$var = null;
                    return;
                }
                throw new Exception(sprintf('Variable "%s" must be an array', $var));
            }
            $this->assign($var, $className === null ? $value : self::createArray($className, $value, $depth));
        });
    }

    /**
     * @param string        $var
     * @param boolean       $optional
     * @param callable|null $callback
     *
     * @throws Exception
     */
    protected function checkVar(string $var, bool $optional = false, ?callable $callback = null): void
    {
        if ($this->_data !== null) {
            if (!isset($this->_data->$var)) {
                if ($optional === false && self::$_strictData) {
                    throw new Exception(sprintf('Variable "%s" expected in data', $var));
                }
                return;
            }
        } elseif (!isset($this->$var)) {
            if ($optional === false) {
                throw new Exception(sprintf('Variable "%s" is required', $var));
            }
            return;
        }

        if ($callback !== null) {
            if (!is_callable($callback)) {
                throw new Exception('Callable parameter is not a valid callable');
            }
            $callback($var);
        }
    }

    /**
     * @param string[] $vars
     *
     * @throws Exception
     */
    protected function checkOneOf(array $vars): void
    {
        if (count($vars) < 2) {
            throw new Exception('"checkOneOf" must get list with 2 or more entities');
        }
        $isset = false;
        foreach ($vars as $var) {
            $isset = $isset || ($this->_data !== null ? isset($this->_data->$var) : isset($this->$var));
        }
        if ($isset === false) {
            $last = array_pop($vars);
            throw new Exception(
                sprintf('Exactly one of the fields "%s" or "%s" will be present', implode('", "', $vars), $last)
            );
        }
    }
}
