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

/**
 * Autoloader of the Telegram Bot API library: the variant of the code for the current PHP version
 *
 *  - src/php8: PHP 8.5+
 *  - src/php7: PHP 7.4+, below 8.5
 *  - src/php5: PHP 5.6+, below 7.4
 *
 * The file is generated: the thresholds are the target versions of the variants.
 */
spl_autoload_register(function ($class) {
    static $dir = null;

    if (strpos($class, 'Telegram\\') !== 0) {
        return;
    }
    if ($dir === null) {
        if (PHP_VERSION_ID >= 80500) {
            $dir = __DIR__ . '/php8';
        } elseif (PHP_VERSION_ID >= 70400) {
            $dir = __DIR__ . '/php7';
        } else {
            $dir = __DIR__ . '/php5';
        }
    }
    $file = $dir . '/' . str_replace('\\', '/', substr($class, strlen('Telegram\\'))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});
