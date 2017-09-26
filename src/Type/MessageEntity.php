<?php
/*
 * MIT License
 *
 * Copyright (c) 2017 Vitaly Khatlamadzhiyan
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

/**
 * This object represents one special entity in a text message. For example, hashtags, usernames, URLs, etc.
 *
 * @package Telegram
 */
class MessageEntity extends Generic
{
    /**
     * @username
     */
    const TYPE_MENTION     = 'mention';
    const TYPE_HASHTAG     = 'hashtag';
    const TYPE_BOT_COMMAND = 'bot_command';
    const TYPE_URL         = 'url';
    const TYPE_EMAIL       = 'email';
    /**
     * bold text
     */
    const TYPE_BOLD = 'bold';
    /**
     * italic text
     */
    const TYPE_ITALIC = 'italic';
    /**
     * monowidth string
     */
    const TYPE_CODE = 'code';
    /**
     * monowidth block
     */
    const TYPE_PRE = 'pre';
    /**
     * for clickable text URLs
     */
    const TYPE_TEXT_LINK = 'text_link';
    /**
     * for users without usernames
     */
    const TYPE_TEXT_MENTION = 'text_mention';

    /**
     * Type of the entity. Can be mention (@username), hashtag, bot_command, url, email, bold (bold text), italic (italic text), code (monowidth string), pre (monowidth block), text_link (for clickable text URLs), text_mention (for users without usernames)
     *
     * @var string
     */
    public $type;

    /**
     * Offset in UTF-16 code units to the start of the entity
     *
     * @var integer
     */
    public $offset;

    /**
     * Length of the entity in UTF-16 code units
     *
     * @var integer
     */
    public $length;

    /**
     * Optional. For “text_link” only, url that will be opened after user taps on the text
     *
     * @var string
     */
    public $url;

    /**
     * Optional. For “text_mention” only, the mentioned user
     *
     * @var User
     */
    public $user;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('length');

        $this->checkVarAndSet('offset', true);
        $this->checkVarAndSet('url', true);
        $this->checkVarAndSet('user', true, 'User');
    }
}
