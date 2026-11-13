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
 * Describes a story area pointing to a suggested reaction. Currently, a story can have up to 5 suggested reaction
 * areas.
 *
 * @see     https://core.telegram.org/bots/api#storyareatypesuggestedreaction
 *
 * @package Telegram\Type
 */
class StoryAreaTypeSuggestedReaction extends StoryAreaType
{
    /**
     * Type of the area, always “suggested_reaction”
     *
     * @var string
     */
    protected $type = self::TYPE_SUGGESTED_REACTION;

    /**
     * Type of the reaction
     *
     * @var ReactionType
     */
    protected $reaction_type;

    /**
     * Optional. Pass True if the reaction area has a dark background
     *
     * @var boolean
     */
    protected $is_dark;

    /**
     * Optional. Pass True if reaction area corner is flipped
     *
     * @var boolean
     */
    protected $is_flipped;

    /**
     * @return ReactionType
     */
    public function getReactionType()
    {
        return $this->reaction_type;
    }

    /**
     * @param ReactionType $reaction_type
     *
     * @return $this
     */
    public function setReactionType($reaction_type)
    {
        $this->reaction_type = $reaction_type;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsDark()
    {
        return $this->is_dark;
    }

    /**
     * @param boolean $is_dark
     *
     * @return $this
     */
    public function setIsDark($is_dark)
    {
        $this->is_dark = $is_dark;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isIsFlipped()
    {
        return $this->is_flipped;
    }

    /**
     * @param boolean $is_flipped
     *
     * @return $this
     */
    public function setIsFlipped($is_flipped)
    {
        $this->is_flipped = $is_flipped;

        return $this;
    }

    /**
     * Alias of isIsDark()
     *
     * @return boolean
     */
    public function isDark()
    {
        return $this->is_dark;
    }

    /**
     * Alias of isIsFlipped()
     *
     * @return boolean
     */
    public function isFlipped()
    {
        return $this->is_flipped;
    }

    /**
     * Run checks
     *
     * @return void
     * @throws Exception
     */
    protected function _check()
    {
        //$this->checkVarAndSet('type');
        $this->checkVarAndSet('reaction_type', false, ReactionType::class);

        $this->checkVarAndSet('is_dark', true);
        $this->checkVarAndSet('is_flipped', true);
    }
}
