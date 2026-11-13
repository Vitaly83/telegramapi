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
 * Describes documents or other Telegram Passport elements shared with the bot by the user.
 *
 * @see     https://core.telegram.org/bots/api#encryptedpassportelement
 *
 * @package Telegram\Type
 */
class EncryptedPassportElement extends Generic
{
    const string TYPE_PERSONAL_DETAILS       = 'personal_details';
    const string TYPE_PASSPORT               = 'passport';
    const string TYPE_DRIVER_LICENSE         = 'driver_license';
    const string TYPE_IDENTITY_CARD          = 'identity_card';
    const string TYPE_INTERNAL_PASSPORT      = 'internal_passport';
    const string TYPE_ADDRESS                = 'address';
    const string TYPE_UTILITY_BILL           = 'utility_bill';
    const string TYPE_BANK_STATEMENT         = 'bank_statement';
    const string TYPE_RENTAL_AGREEMENT       = 'rental_agreement';
    const string TYPE_PASSPORT_REGISTRATION  = 'passport_registration';
    const string TYPE_TEMPORARY_REGISTRATION = 'temporary_registration';
    const string TYPE_PHONE_NUMBER           = 'phone_number';
    const string TYPE_EMAIL                  = 'email';

    /**
     * Element type. One of “personal_details”, “passport”, “driver_license”, “identity_card”, “internal_passport”,
     * “address”, “utility_bill”, “bank_statement”, “rental_agreement”, “passport_registration”,
     * “temporary_registration”, “phone_number”, “email”.
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * Optional. Base64-encoded encrypted Telegram Passport element data provided by the user; available only for
     * “personal_details”, “passport”, “driver_license”, “identity_card”, “internal_passport” and “address” types. Can
     * be decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var string
     */
    protected ?string $data = null;

    /**
     * Optional. User's verified phone number; available only for “phone_number” type
     *
     * @var string
     */
    protected ?string $phone_number = null;

    /**
     * Optional. User's verified email address; available only for “email” type
     *
     * @var string
     */
    protected ?string $email = null;

    /**
     * Optional. Array of encrypted files with documents provided by the user; available only for “utility_bill”,
     * “bank_statement”, “rental_agreement”, “passport_registration” and “temporary_registration” types. Files can be
     * decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile[]
     */
    protected ?array $files = null;

    /**
     * Optional. Encrypted file with the front side of the document, provided by the user; available only for
     * “passport”, “driver_license”, “identity_card” and “internal_passport”. The file can be decrypted and verified
     * using the accompanying EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected ?PassportFile $front_side = null;

    /**
     * Optional. Encrypted file with the reverse side of the document, provided by the user; available only for
     * “driver_license” and “identity_card”. The file can be decrypted and verified using the accompanying
     * EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected ?PassportFile $reverse_side = null;

    /**
     * Optional. Encrypted file with the selfie of the user holding a document, provided by the user; available if
     * requested for “passport”, “driver_license”, “identity_card” and “internal_passport”. The file can be decrypted
     * and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected ?PassportFile $selfie = null;

    /**
     * Optional. Array of encrypted files with translated versions of documents provided by the user; available if
     * requested for “passport”, “driver_license”, “identity_card”, “internal_passport”, “utility_bill”,
     * “bank_statement”, “rental_agreement”, “passport_registration” and “temporary_registration” types. Files can be
     * decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile[]
     */
    protected ?array $translation = null;

    /**
     * Base64-encoded element hash for using in PassportElementErrorUnspecified
     *
     * @var string
     */
    protected ?string $hash = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getData(): ?string
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData(?string $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhoneNumber(): ?string
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return $this
     */
    public function setPhoneNumber(?string $phone_number): static
    {
        $this->phone_number = $phone_number;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @param string $email
     *
     * @return $this
     */
    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return PassportFile[]
     */
    public function getFiles(): ?array
    {
        return $this->files;
    }

    /**
     * @param PassportFile[] $files
     *
     * @return $this
     */
    public function setFiles(?array $files): static
    {
        $this->files = $files;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getFrontSide(): ?PassportFile
    {
        return $this->front_side;
    }

    /**
     * @param PassportFile $front_side
     *
     * @return $this
     */
    public function setFrontSide(?PassportFile $front_side): static
    {
        $this->front_side = $front_side;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getReverseSide(): ?PassportFile
    {
        return $this->reverse_side;
    }

    /**
     * @param PassportFile $reverse_side
     *
     * @return $this
     */
    public function setReverseSide(?PassportFile $reverse_side): static
    {
        $this->reverse_side = $reverse_side;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getSelfie(): ?PassportFile
    {
        return $this->selfie;
    }

    /**
     * @param PassportFile $selfie
     *
     * @return $this
     */
    public function setSelfie(?PassportFile $selfie): static
    {
        $this->selfie = $selfie;

        return $this;
    }

    /**
     * @return PassportFile[]
     */
    public function getTranslation(): ?array
    {
        return $this->translation;
    }

    /**
     * @param PassportFile[] $translation
     *
     * @return $this
     */
    public function setTranslation(?array $translation): static
    {
        $this->translation = $translation;

        return $this;
    }

    /**
     * @return string
     */
    public function getHash(): ?string
    {
        return $this->hash;
    }

    /**
     * @param string $hash
     *
     * @return $this
     */
    public function setHash(?string $hash): static
    {
        $this->hash = $hash;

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
        $this->checkVarAndSet('type');
        $this->checkVarAndSet('hash');

        $this->checkVarAndSet('data', true);
        $this->checkVarAndSet('phone_number', true);
        $this->checkVarAndSet('email', true);
        $this->checkVarArrayAndSet('files', true, PassportFile::class);
        $this->checkVarAndSet('front_side', true, PassportFile::class);
        $this->checkVarAndSet('reverse_side', true, PassportFile::class);
        $this->checkVarAndSet('selfie', true, PassportFile::class);
        $this->checkVarArrayAndSet('translation', true, PassportFile::class);
    }
}
