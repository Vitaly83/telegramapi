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

use stdClass;
use Telegram\Exception;

/**
 * A text with a bank card number.
 *
 * @see     https://core.telegram.org/bots/api#richtextbankcardnumber
 *
 * @package Telegram\Type
 */
class RichTextBankCardNumber extends RichText
{
    /**
     * Type of the rich text, always “bank_card_number”
     *
     * @var string
     */
    protected ?string $type = self::TYPE_BANK_CARD_NUMBER;

    /**
     * The text
     *
     * @var RichText
     */
    protected RichText|stdClass|null $text = null;

    /**
     * The bank card number
     *
     * @var string
     */
    protected ?string $bank_card_number = null;

    /**
     * @return RichText
     */
    public function getText(): RichText|stdClass|null
    {
        return $this->text;
    }

    /**
     * @param RichText $text
     *
     * @return $this
     */
    public function setText(RichText|stdClass|null $text): static
    {
        $this->text = $text;

        return $this;
    }

    /**
     * @return string
     */
    public function getBankCardNumber(): ?string
    {
        return $this->bank_card_number;
    }

    /**
     * @param string $bank_card_number
     *
     * @return $this
     */
    public function setBankCardNumber(?string $bank_card_number): static
    {
        $this->bank_card_number = $bank_card_number;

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
        $this->checkVarAndSet('text', false, RichText::class);
        $this->checkVarAndSet('bank_card_number');
    }
}
