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
 * The query contains data signed by a TON wallet of the user who sent the query. The data is signed for the domain
 * bot<bot_id>, where <bot_id> is the identifier of the bot.
 *
 * @see     https://core.telegram.org/bots/api#widgetquerytypesigndata
 *
 * @package Telegram\Type
 */
class WidgetQueryTypeSignData extends WidgetQueryType
{
    /**
     * Type of the query, always “sign_data”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_SIGN_DATA;

    /**
     * The wallet that signed the data
     *
     * @var WidgetQueryWallet
     */
    protected ?WidgetQueryWallet $wallet = null;

    /**
     * JSON-serialized signed data
     *
     * @var string
     */
    protected ?string $sign_data = null;

    /**
     * @return WidgetQueryWallet
     */
    public function getWallet(): ?WidgetQueryWallet
    {
        return $this->wallet;
    }

    /**
     * @param WidgetQueryWallet $wallet
     *
     * @return $this
     */
    public function setWallet(?WidgetQueryWallet $wallet): static
    {
        $this->wallet = $wallet;

        return $this;
    }

    /**
     * @return string
     */
    public function getSignData(): ?string
    {
        return $this->sign_data;
    }

    /**
     * @param string $sign_data
     *
     * @return $this
     */
    public function setSignData(?string $sign_data): static
    {
        $this->sign_data = $sign_data;

        return $this;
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
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('wallet', false, WidgetQueryWallet::class);
        $this->checkVarAndSet('sign_data');
    }
}
