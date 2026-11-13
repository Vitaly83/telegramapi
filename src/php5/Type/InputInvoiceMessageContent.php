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
    protected $title;

    /**
     * Product description, 1-255 characters
     *
     * @var string
     */
    protected $description;

    /**
     * Bot-defined invoice payload, 1-128 bytes. This will not be displayed to the user, use it for your internal
     * processes.
     *
     * @var string
     */
    protected $payload;

    /**
     * Optional. Payment provider token, obtained via @BotFather. Pass an empty string for payments in Telegram Stars.
     *
     * @see https://t.me/botfather
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected $provider_token;

    /**
     * Three-letter ISO 4217 currency code, see more on currencies. Pass “XTR” for payments in Telegram Stars.
     *
     * @see https://core.telegram.org/bots/payments#supported-currencies
     * @see https://t.me/BotNews/90
     *
     * @var string
     */
    protected $currency;

    /**
     * Price breakdown, a JSON-serialized list of components (e.g. product price, tax, discount, delivery cost, delivery
     * tax, bonus, etc.). Must contain exactly one item for payments in Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var LabeledPrice[]
     */
    protected $prices;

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
    protected $max_tip_amount;

    /**
     * Optional. A JSON-serialized Array of suggested amounts of tip in the smallest units of the currency (integer, not
     * float/double). At most 4 suggested tip amounts can be specified. The suggested tip amounts must be positive,
     * passed in a strictly increased order and must not exceed max_tip_amount.
     *
     * @var integer[]
     */
    protected $suggested_tip_amounts;

    /**
     * Optional. A JSON-serialized object for data about the invoice, which will be shared with the payment provider. A
     * detailed description of the required fields should be provided by the payment provider.
     *
     * @var string
     */
    protected $provider_data;

    /**
     * Optional. URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a
     * service.
     *
     * @var string
     */
    protected $photo_url;

    /**
     * Optional. Photo size in bytes
     *
     * @var integer
     */
    protected $photo_size;

    /**
     * Optional. Photo width
     *
     * @var integer
     */
    protected $photo_width;

    /**
     * Optional. Photo height
     *
     * @var integer
     */
    protected $photo_height;

    /**
     * Optional. Pass True if you require the user's full name to complete the order. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $need_name;

    /**
     * Optional. Pass True if you require the user's phone number to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $need_phone_number;

    /**
     * Optional. Pass True if you require the user's email address to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $need_email;

    /**
     * Optional. Pass True if you require the user's shipping address to complete the order. Ignored for payments in
     * Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $need_shipping_address;

    /**
     * Optional. Pass True if the user's phone number should be sent to the provider. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $send_phone_number_to_provider;

    /**
     * Optional. Pass True if the user's email address should be sent to the provider. Ignored for payments in Telegram
     * Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $send_email_to_provider;

    /**
     * Optional. Pass True if the final price depends on the shipping method. Ignored for payments in Telegram Stars.
     *
     * @see https://t.me/BotNews/90
     *
     * @var boolean
     */
    protected $is_flexible;

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     *
     * @return $this
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     *
     * @return $this
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string
     */
    public function getPayload()
    {
        return $this->payload;
    }

    /**
     * @param string $payload
     *
     * @return $this
     */
    public function setPayload($payload)
    {
        $this->payload = $payload;

        return $this;
    }

    /**
     * @return string
     */
    public function getProviderToken()
    {
        return $this->provider_token;
    }

    /**
     * @param string $provider_token
     *
     * @return $this
     */
    public function setProviderToken($provider_token)
    {
        $this->provider_token = $provider_token;

        return $this;
    }

    /**
     * @return string
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency($currency)
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return LabeledPrice[]
     */
    public function getPrices()
    {
        return $this->prices;
    }

    /**
     * @param LabeledPrice[] $prices
     *
     * @return $this
     */
    public function setPrices($prices)
    {
        $this->prices = $prices;

        return $this;
    }

    /**
     * @return integer
     */
    public function getMaxTipAmount()
    {
        return $this->max_tip_amount;
    }

    /**
     * @param integer $max_tip_amount
     *
     * @return $this
     */
    public function setMaxTipAmount($max_tip_amount)
    {
        $this->max_tip_amount = $max_tip_amount;

        return $this;
    }

    /**
     * @return integer[]
     */
    public function getSuggestedTipAmounts()
    {
        return $this->suggested_tip_amounts;
    }

    /**
     * @param integer[] $suggested_tip_amounts
     *
     * @return $this
     */
    public function setSuggestedTipAmounts($suggested_tip_amounts)
    {
        $this->suggested_tip_amounts = $suggested_tip_amounts;

        return $this;
    }

    /**
     * @return string
     */
    public function getProviderData()
    {
        return $this->provider_data;
    }

    /**
     * @param string $provider_data
     *
     * @return $this
     */
    public function setProviderData($provider_data)
    {
        $this->provider_data = $provider_data;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhotoUrl()
    {
        return $this->photo_url;
    }

    /**
     * @param string $photo_url
     *
     * @return $this
     */
    public function setPhotoUrl($photo_url)
    {
        $this->photo_url = $photo_url;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoSize()
    {
        return $this->photo_size;
    }

    /**
     * @param integer $photo_size
     *
     * @return $this
     */
    public function setPhotoSize($photo_size)
    {
        $this->photo_size = $photo_size;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoWidth()
    {
        return $this->photo_width;
    }

    /**
     * @param integer $photo_width
     *
     * @return $this
     */
    public function setPhotoWidth($photo_width)
    {
        $this->photo_width = $photo_width;

        return $this;
    }

    /**
     * @return integer
     */
    public function getPhotoHeight()
    {
        return $this->photo_height;
    }

    /**
     * @param integer $photo_height
     *
     * @return $this
     */
    public function setPhotoHeight($photo_height)
    {
        $this->photo_height = $photo_height;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedName()
    {
        return $this->need_name;
    }

    /**
     * @param boolean $need_name
     *
     * @return $this
     */
    public function setNeedName($need_name)
    {
        $this->need_name = $need_name;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedPhoneNumber()
    {
        return $this->need_phone_number;
    }

    /**
     * @param boolean $need_phone_number
     *
     * @return $this
     */
    public function setNeedPhoneNumber($need_phone_number)
    {
        $this->need_phone_number = $need_phone_number;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedEmail()
    {
        return $this->need_email;
    }

    /**
     * @param boolean $need_email
     *
     * @return $this
     */
    public function setNeedEmail($need_email)
    {
        $this->need_email = $need_email;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNeedShippingAddress()
    {
        return $this->need_shipping_address;
    }

    /**
     * @param boolean $need_shipping_address
     *
     * @return $this
     */
    public function setNeedShippingAddress($need_shipping_address)
    {
        $this->need_shipping_address = $need_shipping_address;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSendPhoneNumberToProvider()
    {
        return $this->send_phone_number_to_provider;
    }

    /**
     * @param boolean $send_phone_number_to_provider
     *
     * @return $this
     */
    public function setSendPhoneNumberToProvider($send_phone_number_to_provider)
    {
        $this->send_phone_number_to_provider = $send_phone_number_to_provider;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isSendEmailToProvider()
    {
        return $this->send_email_to_provider;
    }

    /**
     * @param boolean $send_email_to_provider
     *
     * @return $this
     */
    public function setSendEmailToProvider($send_email_to_provider)
    {
        $this->send_email_to_provider = $send_email_to_provider;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsFlexible()
    {
        return $this->is_flexible;
    }

    /**
     * @param boolean $is_flexible
     *
     * @return $this
     */
    public function setIsFlexible($is_flexible)
    {
        $this->is_flexible = $is_flexible;

        return $this;
    }

    /**
     * Alias of isIsFlexible()
     *
     * @return boolean
     */
    public function isFlexible()
    {
        return $this->is_flexible;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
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
