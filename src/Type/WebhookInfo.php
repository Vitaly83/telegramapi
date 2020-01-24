<?php
/*
 * MIT License
 *
 * Copyright (c) 2017-2020 Vitaly Khatlamadzhiyan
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
 * Contains information about the current status of a webhook.
 *
 * @package Telegram\Type
 */
class WebhookInfo extends Generic
{
    /**
     * Webhook URL, may be empty if webhook is not set up
     *
     * @var string
     */
    private $url;

    /**
     * True, if a custom certificate was provided for webhook certificate checks
     *
     * @var boolean
     */
    private $has_custom_certificate;

    /**
     * Number of updates awaiting delivery
     *
     * @var integer
     */
    private $pending_update_count;

    /**
     * Optional. Unix time for the most recent error that happened when trying to deliver an update via webhook
     *
     * @var integer
     */
    private $last_error_date;

    /**
     * Optional. Error message in human-readable format for the most recent error that happened when trying to deliver
     * an update via webhook
     *
     * @var string
     */
    private $last_error_message;

    /**
     * Optional. Maximum allowed number of simultaneous HTTPS connections to the webhook for update delivery
     *
     * @var integer
     */
    private $max_connections;

    /**
     * Optional. A list of update types the bot is subscribed to. Defaults to all update types
     *
     * @var string[]
     */
    private $allowed_updates;

    /**
     * Run checks
     *
     * @return void
     */
    public function _check()
    {
        $this->checkVarAndSet('url');
        $this->checkVarAndSet('has_custom_certificate');
        $this->checkVarAndSet('pending_update_count');

        $this->checkVarAndSet('last_error_date', true);
        $this->checkVarAndSet('last_error_message', true);
        $this->checkVarAndSet('max_connections', true);
        $this->checkVarAndSet('allowed_updates', true);
    }
}
