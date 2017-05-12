<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 08.01.17
 * Time: 0:07
 */

namespace Telegram\Type;

use Telegram\Exception;

/**
 * Abstract Class Type
 *
 * @package Telegram
 */
abstract class Generic
{
    /**
     * Данные для обработки
     *
     * @var \stdClass
     */
    protected $_data = null;

    /**
     * Run checks
     *
     * @return void
     */
    abstract public function _check();

    /**
     * Type constructor.
     *
     * @param \stdClass|null $data
     */
    public function __construct(\stdClass $data = null)
    {
        if ($data !== null) {
            $this->_data = $data;

            $this->_check();
        }
    }

    /**
     * @inheritdoc
     */
    public function __call($name, $arguments)
    {
        if ($name === 'toArray') {
            return $this->__toArray(reset($arguments));
        } elseif (substr($name, 0, 2) === 'is') {
            $var = preg_replace_callback('~([A-Z])~', function ($match) {
                return '_' . strtolower($match[1]);
            }, substr($name, 2));
            $var = ltrim($var, '_');
            if (property_exists($this, $var)) {
                return (bool)$this->$var;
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
     * @inheritdoc
     */
    public function __toString()
    {
        return json_encode($this->__toArray());
    }

    /**
     * @param bool $all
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
            if ($all || $value !== null) {
                $data[$key] = $value;
            }
        }
        return $data;
    }

    /**
     * @param $var
     * @param bool $optional
     *
     * @return bool
     * @throws Exception
     */
    protected function checkVar($var, $optional = false)
    {
        if ($this->_data !== null) {
            if (!isset($this->_data->$var)) {
                if ($optional === false) {
                    throw new Exception(sprintf('Variable "%s" expected in data', $var));
                }
                return false;
            }
        } elseif (!isset($this->$var)) {
            if ($optional === false) {
                throw new Exception(sprintf('Variable "%s" is required', $var));
            }
            return false;
        }
        //$this->$var = $this->_data->$var;
        return true;
    }

    /**
     * @param $var
     * @param bool $optional
     * @param string|null $className
     */
    protected function checkVarAndSet($var, $optional = false, $className = null)
    {
        if ($this->checkVar($var, $optional)) {
            if ($this->_data !== null) {
                if ($className === null) {
                    $this->$var = $this->_data->$var;
                } else {
                    $className = __NAMESPACE__ . '\\' . $className;
                    $this->$var = new $className($this->_data->$var);
                }
            } elseif ($className !== null) {
                $className = __NAMESPACE__ . '\\' . $className;
                if (get_class($this->$var) !== $className) {
                    $this->$var = new $className($this->$var);
                }
            }
        }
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
            throw new Exception(sprintf('Exactly one of the fields "%s" or "%s" will be present', implode('", "', $vars), $last));
        }
    }
}
