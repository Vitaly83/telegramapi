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
    const TYPE_PERSONAL_DETAILS       = 'personal_details';
    const TYPE_PASSPORT               = 'passport';
    const TYPE_DRIVER_LICENSE         = 'driver_license';
    const TYPE_IDENTITY_CARD          = 'identity_card';
    const TYPE_INTERNAL_PASSPORT      = 'internal_passport';
    const TYPE_ADDRESS                = 'address';
    const TYPE_UTILITY_BILL           = 'utility_bill';
    const TYPE_BANK_STATEMENT         = 'bank_statement';
    const TYPE_RENTAL_AGREEMENT       = 'rental_agreement';
    const TYPE_PASSPORT_REGISTRATION  = 'passport_registration';
    const TYPE_TEMPORARY_REGISTRATION = 'temporary_registration';
    const TYPE_PHONE_NUMBER           = 'phone_number';
    const TYPE_EMAIL                  = 'email';

    /**
     * Element type. One of “personal_details”, “passport”, “driver_license”, “identity_card”, “internal_passport”,
     * “address”, “utility_bill”, “bank_statement”, “rental_agreement”, “passport_registration”,
     * “temporary_registration”, “phone_number”, “email”.
     *
     * @var string
     */
    protected $type;

    /**
     * Optional. Base64-encoded encrypted Telegram Passport element data provided by the user; available only for
     * “personal_details”, “passport”, “driver_license”, “identity_card”, “internal_passport” and “address” types. Can
     * be decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var string
     */
    protected $data;

    /**
     * Optional. User's verified phone number; available only for “phone_number” type
     *
     * @var string
     */
    protected $phone_number;

    /**
     * Optional. User's verified email address; available only for “email” type
     *
     * @var string
     */
    protected $email;

    /**
     * Optional. Array of encrypted files with documents provided by the user; available only for “utility_bill”,
     * “bank_statement”, “rental_agreement”, “passport_registration” and “temporary_registration” types. Files can be
     * decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile[]
     */
    protected $files;

    /**
     * Optional. Encrypted file with the front side of the document, provided by the user; available only for
     * “passport”, “driver_license”, “identity_card” and “internal_passport”. The file can be decrypted and verified
     * using the accompanying EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected $front_side;

    /**
     * Optional. Encrypted file with the reverse side of the document, provided by the user; available only for
     * “driver_license” and “identity_card”. The file can be decrypted and verified using the accompanying
     * EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected $reverse_side;

    /**
     * Optional. Encrypted file with the selfie of the user holding a document, provided by the user; available if
     * requested for “passport”, “driver_license”, “identity_card” and “internal_passport”. The file can be decrypted
     * and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile
     */
    protected $selfie;

    /**
     * Optional. Array of encrypted files with translated versions of documents provided by the user; available if
     * requested for “passport”, “driver_license”, “identity_card”, “internal_passport”, “utility_bill”,
     * “bank_statement”, “rental_agreement”, “passport_registration” and “temporary_registration” types. Files can be
     * decrypted and verified using the accompanying EncryptedCredentials.
     *
     * @var PassportFile[]
     */
    protected $translation;

    /**
     * Base64-encoded element hash for using in PassportElementErrorUnspecified
     *
     * @var string
     */
    protected $hash;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     *
     * @return $this
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return string
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $data
     *
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return string
     */
    public function getPhoneNumber()
    {
        return $this->phone_number;
    }

    /**
     * @param string $phone_number
     *
     * @return $this
     */
    public function setPhoneNumber($phone_number)
    {
        $this->phone_number = $phone_number;

        return $this;
    }

    /**
     * @return string
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param string $email
     *
     * @return $this
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return PassportFile[]
     */
    public function getFiles()
    {
        return $this->files;
    }

    /**
     * @param PassportFile[] $files
     *
     * @return $this
     */
    public function setFiles($files)
    {
        $this->files = $files;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getFrontSide()
    {
        return $this->front_side;
    }

    /**
     * @param PassportFile $front_side
     *
     * @return $this
     */
    public function setFrontSide($front_side)
    {
        $this->front_side = $front_side;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getReverseSide()
    {
        return $this->reverse_side;
    }

    /**
     * @param PassportFile $reverse_side
     *
     * @return $this
     */
    public function setReverseSide($reverse_side)
    {
        $this->reverse_side = $reverse_side;

        return $this;
    }

    /**
     * @return PassportFile
     */
    public function getSelfie()
    {
        return $this->selfie;
    }

    /**
     * @param PassportFile $selfie
     *
     * @return $this
     */
    public function setSelfie($selfie)
    {
        $this->selfie = $selfie;

        return $this;
    }

    /**
     * @return PassportFile[]
     */
    public function getTranslation()
    {
        return $this->translation;
    }

    /**
     * @param PassportFile[] $translation
     *
     * @return $this
     */
    public function setTranslation($translation)
    {
        $this->translation = $translation;

        return $this;
    }

    /**
     * @return string
     */
    public function getHash()
    {
        return $this->hash;
    }

    /**
     * @param string $hash
     *
     * @return $this
     */
    public function setHash($hash)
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
    protected function _check()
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
