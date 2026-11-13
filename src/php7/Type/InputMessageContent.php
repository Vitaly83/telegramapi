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
 * This object represents the content of a message to be sent as a result of an inline query. Telegram clients currently
 * support the following types:
 *  - InputTextMessageContent
 *  - InputRichMessageContent
 *  - InputLocationMessageContent
 *  - InputVenueMessageContent
 *  - InputContactMessageContent
 *  - InputInvoiceMessageContent
 *  - InputWidgetMessageContent
 *  - InputSharedWidgetMessageContent
 *
 * @see     https://core.telegram.org/bots/api#inputmessagecontent
 *
 * @package Telegram\Type
 */
abstract class InputMessageContent extends Generic
{
    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass) {
            return null;
        }

        switch (true) {
            case isset($data->message_text):
                return InputTextMessageContent::class;
            case isset($data->rich_message):
                return InputRichMessageContent::class;
            case isset($data->address):
                return InputVenueMessageContent::class;
            case isset($data->phone_number):
                return InputContactMessageContent::class;
            case isset($data->description):
                return InputInvoiceMessageContent::class;
            case isset($data->html):
                return InputWidgetMessageContent::class;
            case isset($data->widget_id):
                return InputSharedWidgetMessageContent::class;
            default:
                return InputLocationMessageContent::class;
        }
    }
}
