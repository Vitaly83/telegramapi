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
 * Describes Telegram Passport data shared with the bot by the user.
 *
 * @see     https://core.telegram.org/bots/api#passportdata
 *
 * @package Telegram\Type
 */
class PassportData extends Generic
{
    /**
     * Array with information about documents and other Telegram Passport elements that was shared with the bot
     *
     * @var EncryptedPassportElement[]
     */
    protected ?array $data = null;

    /**
     * Encrypted credentials required to decrypt the data
     *
     * @var EncryptedCredentials
     */
    protected ?EncryptedCredentials $credentials = null;

    /**
     * @return EncryptedPassportElement[]
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    /**
     * @param EncryptedPassportElement[] $data
     *
     * @return $this
     */
    public function setData(?array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return EncryptedCredentials
     */
    public function getCredentials(): ?EncryptedCredentials
    {
        return $this->credentials;
    }

    /**
     * @param EncryptedCredentials $credentials
     *
     * @return $this
     */
    public function setCredentials(?EncryptedCredentials $credentials): static
    {
        $this->credentials = $credentials;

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
        $this->checkVarArrayAndSet('data', false, EncryptedPassportElement::class);
        $this->checkVarAndSet('credentials', false, EncryptedCredentials::class);
    }
}
