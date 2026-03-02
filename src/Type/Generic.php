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

namespace Telegram\Type;

use stdClass;
use Telegram\Exception;

/**
 * Abstract Class Type
 *
 * @package Telegram\Type
 */
abstract class Generic
{
    /**
     * Данные для обработки
     *
     * @var stdClass
     */
    protected $_data = null;

    /**
     * Type constructor.
     *
     * @param stdClass|null $data
     */
    public function __construct(stdClass $data = null)
    {
        if ($data !== null) {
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
    abstract protected function _check();

    /**
     * @param string $name
     * @param array  $arguments
     *
     * @return $this|array|boolean
     * @throws Exception
     */
    public function __call($name, array $arguments)
    {
        if ($name === 'toArray') {
            return $this->__toArray(reset($arguments));
        } elseif (substr($name, 0, 2) === 'is') {
            $var = preg_replace_callback('~([A-Z])~', function ($match) {
                return '_' . strtolower($match[1]);
            }, substr($name, 2));
            $var = ltrim($var, '_');
            if (property_exists($this, $var)) {
                return (boolean)$this->$var;
            } else {
                throw new Exception(sprintf('Variable "%s" not exists', $var));
            }
        } else {
            $action3 = substr($name, 0, 3);
            if ($action3 === 'get' || $action3 === 'set') {
                $var = preg_replace_callback('~([A-Z])~', function ($match) {
                    return '_' . strtolower($match[1]);
                }, substr($name, 3));
                $var = ltrim($var, '_');
                if (property_exists($this, $var)) {
                    if ($action3 === 'get') {
                        return $this->$var;
                    } elseif ($action3 === 'set') {
                        $this->$var = reset($arguments);
                        return $this;
                    }
                } else {
                    throw new Exception(sprintf('Variable "%s" not exists', $var));
                }
            }
        }
        return $this;
    }

    /**
     * @param boolean $all
     *
     * @return array
     */
    public function __toArray($all = false)
    {
        if ($this->_data === null) {
            $this->_check();
        }
        $data = array();
        foreach (get_class_vars(get_class($this)) as $key => $value) {
            if ($all || $this->$key !== null) {
                $data[$key] = $this->$key;
            }
        }
        return $data;
    }

    /**
     * @inheritdoc
     */
    public function __toString()
    {
        return json_encode($this->__toArray());
    }

    /**
     * @param             $var
     * @param boolean     $optional
     * @param string|null $className
     *
     * @throws Exception
     */
    protected function checkVarAndSet($var, $optional = false, $className = null)
    {
        $this->checkVar($var, $optional, function ($var) use ($className) {
            if ($this->_data !== null) {
                if ($className === null) {
                    $this->$var = $this->_data->$var;
                } else {
                    try {
                        $class = new \ReflectionClass($className);
                        if ($class->isAbstract()) {
                            $childClass = $className::getClass($this->_data->$var);
                            if ($childClass === null) {
                                throw new Exception("Abstract class '{$childClass}' doesn't contain method getClass()");
                            }
                            $className = $childClass;
                        }
                    } catch (\ReflectionException $re) {
                        throw new Exception("Class '{$className}' doesn't exist");
                    }
                    $this->$var = new $className($this->_data->$var);
                }
            } elseif ($className !== null) {
                if (get_class($this->$var) !== $className) {
                    $this->$var = new $className($this->$var);
                }
            }
        });
    }

    /**
     * @param               $var
     * @param boolean       $optional
     * @param callable|null $callback
     *
     * @throws Exception
     */
    protected function checkVar($var, $optional = false, callable $callback = null)
    {
        if ($this->_data !== null) {
            if (!isset($this->_data->$var)) {
                if ($optional === false) {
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
            if (!is_callable($callback, false)) {
                throw new Exception('Callable parameter is not a valid callable');
            }
            $callback($var);
        }
    }

    /**
     * @param             $var
     * @param boolean     $optional
     * @param string|null $className
     *
     * @throws Exception
     */
    protected function checkVarArrayAndSet($var, $optional = false, $className = null)
    {
        $this->checkVar($var, $optional, function ($var) use ($className) {
            if ($this->_data !== null) {
                if ($className === null) {
                    $this->$var = $this->_data->$var;
                } else {
                    $this->$var = array_map(function ($item) use ($className) {
                        return new $className($item);
                    }, $this->_data->$var);
                }
            } elseif ($className !== null) {
                if (get_class($this->$var) !== $className) {
                    $this->$var = array_map(function ($item) use ($className) {
                        return new $className($item);
                    }, $this->_data->$var);
                }
            }
        });
    }

    /**
     * @param array $vars
     *
     * @throws Exception
     */
    protected function checkOneOf(array $vars)
    {
        if (count($vars) < 2) {
            throw new Exception(sprintf('"checkOneOf" must get list with 2 or more entities'));
        }
        $isset = false;
        if ($this->_data !== null) {
            foreach ($vars as $var) {
                $isset = $isset || isset($this->_data->$var);
            }
        } else {
            foreach ($vars as $var) {
                $isset = $isset || isset($this->$var);
            }
        }
        if ($isset === false) {
            $last = array_pop($vars);
            throw new Exception(
                sprintf('Exactly one of the fields "%s" or "%s" will be present', implode('", "', $vars), $last)
            );
        }
    }
}
