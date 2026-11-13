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
 * Represents the content of an invoice message to be sent as the result of an inline query.
 *
 * @see     https://core.telegram.org/bots/api#inputinvoicemessagecontent
 *
 * @package Telegram\Type
 */
class InputInvoiceMessageContent extends InputMessageContent
{
    /**
     * Product name, 1-32 characters
     *
     * @var string
     */
    protected ?string $title = null;

    /**
     * Product description, 1-255 characters
     *
     * @var string
     */
    protected ?string $description = null;

    /**
     * Bot-defined invoice payload, 1-128 bytes. This will not be displayed to the user, use it for your internal
     * processes.
     *
     * @var string
     */
    protected ?string $payload = null;

    /**
     * Optional. Payment provider token, obtained via @BotFather. Pass an empty string for payments in Telegram Stars.
     *
     * @see https://t.me/botfather
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected ?string $provider_token = null;

    /**
     * Three-letter ISO 4217 currency code, see more on currencies. Pass “XTR” for payments in Telegram Stars.
     *
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected ?string $currency = null;

    /**
     * Price breakdown, a JSON-serialized list of components (e.g. product price, tax, discount, delivery cost, delivery
     * tax, bonus, etc.). Must contain exactly one item for payments in Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var LabeledPrice[]
     */
    protected ?array $prices = null;

    /**
     * Optional. The maximum accepted amount for tips in the smallest units of the currency (integer, not float/double).
     * For example, for a maximum tip of US$ 1.45 pass max_tip_amount = 145. See the exp parameter in currencies.json,
     * it shows the number of digits past the decimal point for each currency (2 for the majority of currencies).
     * Defaults to 0. Not supported for payments in Telegram Stars.
     *
     * @see https://core.telegram.org/bots/payments/currencies.json
     * @see https://t.me/BotNews/90
     *
     * @var integer
     */
    protected ?int $max_tip_amount = null;

    /**
     * Optional. A JSON-serialized Array of suggested amounts of tip in the smallest units of the currency (integer, not
     * float/double). At most 4 suggested tip amounts can be specified. The suggested tip amounts must be positive,
     * passed in a strictly increased order and must not exceed max_tip_amount.
     *
     * @var integer[]
     */
    protected ?array $suggested_tip_amounts = null;

    /**
     * Optional. A JSON-serialized object for data about the invoice, which will be shared with the payment provider. A
     * detailed description of the required fields should be provided by the payment provider.
     *
     * @var string
     */
    protected ?string $provider_data = null;

    /**
     * Optional. URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a
     * service.
     *
     * @var string
     */
    protected ?string $photo_url = null;

    /**
     * Optional. Photo size in bytes
     *
     * @var integer
     */
    protected ?int $photo_size = null;

    /**
     * Optional. Photo width
     *
     * @var integer
     */
    protected ?int $photo_width = null;

    /**
     * Optional. Photo height
     *
     * @var integer
     */
    protected ?int $photo_height = null;

    /**
     * Optional. Pass True if you require the user's full name to complete the order. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $need_name = null;

    /**
     * Optional. Pass True if you require the user's phone number to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $need_phone_number = null;

    /**
     * Optional. Pass True if you require the user's email address to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $need_email = null;

    /**
     * Optional. Pass True if you require the user's shipping address to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $need_shipping_address = null;

    /**
     * Optional. Pass True if the user's phone number should be sent to the provider. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $send_phone_number_to_provider = null;

    /**
     * Optional. Pass True if the user's email address should be sent to the provider. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $send_email_to_provider = null;

    /**
     * Optional. Pass True if the final price depends on the shipping method. Ignored for payments in Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected ?bool $is_flexible = null;

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string
     */
    public function getPayload(): ?string
    {
        return $this->payload;
    }

    /**
     * @param string $payload
     *
     * @return $this
     */
    public function setPayload(?string $payload): static
    {
        $this->payload = $payload;

        return $this;
    }

    /**
     * @return string
     */
    public function getProviderToken(): ?string
    {
        return $this->provider_token;
    }

    /**
     * @param string $provider_token
     *
     * @return $this
     */
    public function setProviderToken(?string $provider_token): static
    {
        $this->provider_token = $provider_token;

        return $this;
    }

    /**
     * @return string
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return LabeledPrice[]
     */
    public function getPrices(): ?array
    {
        return $this->prices;
    }

    /**
     * @param LabeledPrice[] $prices
     *
     * @return $this
     */
    public function setPrices(?array $prices): static
    {
        $this->prices = $prices;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxTipAmount(): ?int
    {
        return $this->max_tip_amount;
    }

    /**
     * @param integer $max_tip_amount
     *
     * @return $this
     */
    public function setMaxTipAmount(?int $max_tip_amount): static
    {
        $this->max_tip_amount = $max_tip_amount;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getSuggestedTipAmounts(): ?array
    {
        return $this->suggested_tip_amounts;
    }

    /**
     * @param integer[] $suggested_tip_amounts
     *
     * @return $this
     */
    public function setSuggestedTipAmounts(?array $suggested_tip_amounts): static
    {
        $this->suggested_tip_amounts = $suggested_tip_amounts;

        return $this;
    }

    /**
     * @return string
     */
    public function getProviderData(): ?string
    {
        return $this->provider_data;
    }

    /**
     * @param string $provider_data
     *
     * @return $this
     */
    public function setProviderData(?string $provider_data): static
    {
        $this->provider_data = $provider_data;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhotoUrl(): ?string
    {
        return $this->photo_url;
    }

    /**
     * @param string $photo_url
     *
     * @return $this
     */
    public function setPhotoUrl(?string $photo_url): static
    {
        $this->photo_url = $photo_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoSize(): ?int
    {
        return $this->photo_size;
    }

    /**
     * @param integer $photo_size
     *
     * @return $this
     */
    public function setPhotoSize(?int $photo_size): static
    {
        $this->photo_size = $photo_size;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoWidth(): ?int
    {
        return $this->photo_width;
    }

    /**
     * @param integer $photo_width
     *
     * @return $this
     */
    public function setPhotoWidth(?int $photo_width): static
    {
        $this->photo_width = $photo_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoHeight(): ?int
    {
        return $this->photo_height;
    }

    /**
     * @param integer $photo_height
     *
     * @return $this
     */
    public function setPhotoHeight(?int $photo_height): static
    {
        $this->photo_height = $photo_height;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedName(): ?bool
    {
        return $this->need_name;
    }

    /**
     * @param boolean $need_name
     *
     * @return $this
     */
    public function setNeedName(?bool $need_name): static
    {
        $this->need_name = $need_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedPhoneNumber(): ?bool
    {
        return $this->need_phone_number;
    }

    /**
     * @param boolean $need_phone_number
     *
     * @return $this
     */
    public function setNeedPhoneNumber(?bool $need_phone_number): static
    {
        $this->need_phone_number = $need_phone_number;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedEmail(): ?bool
    {
        return $this->need_email;
    }

    /**
     * @param boolean $need_email
     *
     * @return $this
     */
    public function setNeedEmail(?bool $need_email): static
    {
        $this->need_email = $need_email;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedShippingAddress(): ?bool
    {
        return $this->need_shipping_address;
    }

    /**
     * @param boolean $need_shipping_address
     *
     * @return $this
     */
    public function setNeedShippingAddress(?bool $need_shipping_address): static
    {
        $this->need_shipping_address = $need_shipping_address;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSendPhoneNumberToProvider(): ?bool
    {
        return $this->send_phone_number_to_provider;
    }

    /**
     * @param boolean $send_phone_number_to_provider
     *
     * @return $this
     */
    public function setSendPhoneNumberToProvider(?bool $send_phone_number_to_provider): static
    {
        $this->send_phone_number_to_provider = $send_phone_number_to_provider;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSendEmailToProvider(): ?bool
    {
        return $this->send_email_to_provider;
    }

    /**
     * @param boolean $send_email_to_provider
     *
     * @return $this
     */
    public function setSendEmailToProvider(?bool $send_email_to_provider): static
    {
        $this->send_email_to_provider = $send_email_to_provider;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsFlexible(): ?bool
    {
        return $this->is_flexible;
    }

    /**
     * @param boolean $is_flexible
     *
     * @return $this
     */
    public function setIsFlexible(?bool $is_flexible): static
    {
        $this->is_flexible = $is_flexible;

        return $this;
    }

    /**
     * Alias of isIsFlexible()
     *
     * @return boolean
     */
    public function isFlexible(): ?bool
    {
        return $this->is_flexible;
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
        $this->checkVarAndSet('title');
        $this->checkVarAndSet('description');
        $this->checkVarAndSet('payload');
        $this->checkVarAndSet('currency');
        $this->checkVarArrayAndSet('prices', false, LabeledPrice::class);

        $this->checkVarAndSet('provider_token', true);
        $this->checkVarAndSet('max_tip_amount', true);
        $this->checkVarAndSet('suggested_tip_amounts', true);
        $this->checkVarAndSet('provider_data', true);
        $this->checkVarAndSet('photo_url', true);
        $this->checkVarAndSet('photo_size', true);
        $this->checkVarAndSet('photo_width', true);
        $this->checkVarAndSet('photo_height', true);
        $this->checkVarAndSet('need_name', true);
        $this->checkVarAndSet('need_phone_number', true);
        $this->checkVarAndSet('need_email', true);
        $this->checkVarAndSet('need_shipping_address', true);
        $this->checkVarAndSet('send_phone_number_to_provider', true);
        $this->checkVarAndSet('send_email_to_provider', true);
        $this->checkVarAndSet('is_flexible', true);
    }
}
