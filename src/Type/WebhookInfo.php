<?php
/**
 * Created by PhpStorm.
 * User: vitaly
 * Date: 11.01.17
 * Time: 23:07
 */

namespace Telegram\Type;

/**
 * Contains information about the current status of a webhook.
 *
 * @package Telegram
 */
class WebhookInfo extends Generic
{
    /**
     * Webhook URL, may be empty if webhook is not set up
     *
     * @var string
     */
    public $url;

    /**
     * True, if a custom certificate was provided for webhook certificate checks
     *
     * @var boolean
     */
    public $has_custom_certificate;

    /**
     * Number of updates awaiting delivery
     *
     * @var integer
     */
    public $pending_update_count;

    /**
     * Optional. Unix time for the most recent error that happened when trying to deliver an update via webhook
     *
     * @var integer
     */
    public $last_error_date;

    /**
     * Optional. Error message in human-readable format for the most recent error that happened when trying to deliver an update via webhook
     *
     * @var string
     */
    public $last_error_message;

    /**
     * Optional. Maximum allowed number of simultaneous HTTPS connections to the webhook for update delivery
     *
     * @var integer
     */
    public $max_connections;

    /**
     * Optional. A list of update types the bot is subscribed to. Defaults to all update types
     *
     * @var string[]
     */
    public $allowed_updates;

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
