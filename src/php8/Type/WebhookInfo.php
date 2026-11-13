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

use Telegram\Exception;

/**
 * Describes the current status of a webhook.
 *
 * @see     https://core.telegram.org/bots/api#webhookinfo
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
    protected ?string $url = null;

    /**
     * True, if a custom certificate was provided for webhook certificate checks
     *
     * @var boolean
     */
    protected ?bool $has_custom_certificate = null;

    /**
     * Number of updates awaiting delivery
     *
     * @var integer
     */
    protected ?int $pending_update_count = null;

    /**
     * Optional. Currently used webhook IP address
     *
     * @var string
     */
    protected ?string $ip_address = null;

    /**
     * Optional. Unix time for the most recent error that happened when trying to deliver an update via webhook
     *
     * @var integer
     */
    protected ?int $last_error_date = null;

    /**
     * Optional. Error message in human-readable format for the most recent error that happened when trying to deliver
     * an update via webhook
     *
     * @var string
     */
    protected ?string $last_error_message = null;

    /**
     * Optional. Unix time of the most recent error that happened when trying to synchronize available updates with
     * Telegram datacenters
     *
     * @var integer
     */
    protected ?int $last_synchronization_error_date = null;

    /**
     * Optional. The maximum allowed number of simultaneous HTTPS connections to the webhook for update delivery
     *
     * @var integer
     */
    protected ?int $max_connections = null;

    /**
     * Optional. A list of update types the bot is subscribed to. Defaults to all update types except chat_member,
     * message_reaction, and message_reaction_count.
     *
     * @var string[]
     */
    protected ?array $allowed_updates = null;

    /**
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string $url
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isHasCustomCertificate(): ?bool
    {
        return $this->has_custom_certificate;
    }

    /**
     * @param boolean $has_custom_certificate
     *
     * @return $this
     */
    public function setHasCustomCertificate(?bool $has_custom_certificate): static
    {
        $this->has_custom_certificate = $has_custom_certificate;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPendingUpdateCount(): ?int
    {
        return $this->pending_update_count;
    }

    /**
     * @param integer $pending_update_count
     *
     * @return $this
     */
    public function setPendingUpdateCount(?int $pending_update_count): static
    {
        $this->pending_update_count = $pending_update_count;

        return $this;
    }

    /**
     * @return string
     */
    public function getIpAddress(): ?string
    {
        return $this->ip_address;
    }

    /**
     * @param string $ip_address
     *
     * @return $this
     */
    public function setIpAddress(?string $ip_address): static
    {
        $this->ip_address = $ip_address;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLastErrorDate(): ?int
    {
        return $this->last_error_date;
    }

    /**
     * @param integer $last_error_date
     *
     * @return $this
     */
    public function setLastErrorDate(?int $last_error_date): static
    {
        $this->last_error_date = $last_error_date;

        return $this;
    }

    /**
     * @return string
     */
    public function getLastErrorMessage(): ?string
    {
        return $this->last_error_message;
    }

    /**
     * @param string $last_error_message
     *
     * @return $this
     */
    public function setLastErrorMessage(?string $last_error_message): static
    {
        $this->last_error_message = $last_error_message;

        return $this;
    }

    /**
     * @return integer
     */
    public function getLastSynchronizationErrorDate(): ?int
    {
        return $this->last_synchronization_error_date;
    }

    /**
     * @param integer $last_synchronization_error_date
     *
     * @return $this
     */
    public function setLastSynchronizationErrorDate(?int $last_synchronization_error_date): static
    {
        $this->last_synchronization_error_date = $last_synchronization_error_date;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxConnections(): ?int
    {
        return $this->max_connections;
    }

    /**
     * @param integer $max_connections
     *
     * @return $this
     */
    public function setMaxConnections(?int $max_connections): static
    {
        $this->max_connections = $max_connections;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getAllowedUpdates(): ?array
    {
        return $this->allowed_updates;
    }

    /**
     * @param string[] $allowed_updates
     *
     * @return $this
     */
    public function setAllowedUpdates(?array $allowed_updates): static
    {
        $this->allowed_updates = $allowed_updates;

        return $this;
    }

    /**
     * Alias of isHasCustomCertificate()
     *
     * @return boolean
     */
    public function hasCustomCertificate(): ?bool
    {
        return $this->has_custom_certificate;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    #[\Override]
    protected function _check(): void
    {
        $this->checkVarAndSet('url');
        $this->checkVarAndSet('has_custom_certificate');
        $this->checkVarAndSet('pending_update_count');

        $this->checkVarAndSet('ip_address', true);
        $this->checkVarAndSet('last_error_date', true);
        $this->checkVarAndSet('last_error_message', true);
        $this->checkVarAndSet('last_synchronization_error_date', true);
        $this->checkVarAndSet('max_connections', true);
        $this->checkVarAndSet('allowed_updates', true);
    }
}
