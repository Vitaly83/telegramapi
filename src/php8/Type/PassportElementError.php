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

use stdClass;

/**
 * This object represents an error in the Telegram Passport element which was submitted that should be resolved by the
 * user. It should be one of:
 *  - PassportElementErrorDataField
 *  - PassportElementErrorFrontSide
 *  - PassportElementErrorReverseSide
 *  - PassportElementErrorSelfie
 *  - PassportElementErrorFile
 *  - PassportElementErrorFiles
 *  - PassportElementErrorTranslationFile
 *  - PassportElementErrorTranslationFiles
 *  - PassportElementErrorUnspecified
 *
 * @see     https://core.telegram.org/bots/api#passportelementerror
 *
 * @package Telegram\Type
 */
abstract class PassportElementError extends Generic
{
    const string SOURCE_DATA              = 'data';
    const string SOURCE_FRONT_SIDE        = 'front_side';
    const string SOURCE_REVERSE_SIDE      = 'reverse_side';
    const string SOURCE_SELFIE            = 'selfie';
    const string SOURCE_FILE              = 'file';
    const string SOURCE_FILES             = 'files';
    const string SOURCE_TRANSLATION_FILE  = 'translation_file';
    const string SOURCE_TRANSLATION_FILES = 'translation_files';
    const string SOURCE_UNSPECIFIED       = 'unspecified';

    /**
     * Error source
     *
     * @var string
     */
    protected ?string $source = null;

    /**
     * @return string
     */
    public function getSource(): ?string
    {
        return $this->source;
    }

    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass || !isset($data->source)) {
            return null;
        }

        switch ($data->source) {
            case self::SOURCE_DATA:
                return PassportElementErrorDataField::class;
            case self::SOURCE_FRONT_SIDE:
                return PassportElementErrorFrontSide::class;
            case self::SOURCE_REVERSE_SIDE:
                return PassportElementErrorReverseSide::class;
            case self::SOURCE_SELFIE:
                return PassportElementErrorSelfie::class;
            case self::SOURCE_FILE:
                return PassportElementErrorFile::class;
            case self::SOURCE_FILES:
                return PassportElementErrorFiles::class;
            case self::SOURCE_TRANSLATION_FILE:
                return PassportElementErrorTranslationFile::class;
            case self::SOURCE_TRANSLATION_FILES:
                return PassportElementErrorTranslationFiles::class;
            case self::SOURCE_UNSPECIFIED:
                return PassportElementErrorUnspecified::class;
            default:
                return null;
        }
    }
}
