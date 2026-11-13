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

/**
 * This object represents one result of an inline query. Telegram clients currently support results of the following 20
 * types:
 *  - InlineQueryResultCachedAudio
 *  - InlineQueryResultCachedDocument
 *  - InlineQueryResultCachedGif
 *  - InlineQueryResultCachedMpeg4Gif
 *  - InlineQueryResultCachedPhoto
 *  - InlineQueryResultCachedSticker
 *  - InlineQueryResultCachedVideo
 *  - InlineQueryResultCachedVoice
 *  - InlineQueryResultArticle
 *  - InlineQueryResultAudio
 *  - InlineQueryResultContact
 *  - InlineQueryResultGame
 *  - InlineQueryResultDocument
 *  - InlineQueryResultGif
 *  - InlineQueryResultLocation
 *  - InlineQueryResultMpeg4Gif
 *  - InlineQueryResultPhoto
 *  - InlineQueryResultVenue
 *  - InlineQueryResultVideo
 *  - InlineQueryResultVoice
 *
 * Note: All URLs passed in inline query results will be available to end users and therefore must be assumed to be
 * public.
 *
 * @see     https://core.telegram.org/bots/api#inlinequeryresult
 *
 * @package Telegram\Type
 */
abstract class InlineQueryResult extends Generic
{
    const string TYPE_AUDIO     = 'audio';
    const string TYPE_DOCUMENT  = 'document';
    const string TYPE_GIF       = 'gif';
    const string TYPE_MPEG4_GIF = 'mpeg4_gif';
    const string TYPE_PHOTO     = 'photo';
    const string TYPE_STICKER   = 'sticker';
    const string TYPE_VIDEO     = 'video';
    const string TYPE_VOICE     = 'voice';
    const string TYPE_ARTICLE   = 'article';
    const string TYPE_CONTACT   = 'contact';
    const string TYPE_GAME      = 'game';
    const string TYPE_LOCATION  = 'location';
    const string TYPE_VENUE     = 'venue';

    /**
     * Type of the result
     *
     * @var string
     */
    protected ?string $type = null;

    /**
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * Child type of the received data
     *
     * @param stdClass|null $data
     *
     * @return string|null
     */
    public static function getClass(?stdClass $data = null): ?string
    {
        if (!$data instanceof stdClass || !isset($data->type)) {
            return null;
        }

        switch ($data->type) {
            case self::TYPE_AUDIO:
                if (isset($data->audio_file_id)) {
                    return InlineQueryResultCachedAudio::class;
                }
                if (isset($data->audio_url)) {
                    return InlineQueryResultAudio::class;
                }
                return null;
            case self::TYPE_DOCUMENT:
                if (isset($data->document_file_id)) {
                    return InlineQueryResultCachedDocument::class;
                }
                if (isset($data->document_url)) {
                    return InlineQueryResultDocument::class;
                }
                return null;
            case self::TYPE_GIF:
                if (isset($data->gif_file_id)) {
                    return InlineQueryResultCachedGif::class;
                }
                if (isset($data->gif_url)) {
                    return InlineQueryResultGif::class;
                }
                return null;
            case self::TYPE_MPEG4_GIF:
                if (isset($data->mpeg4_file_id)) {
                    return InlineQueryResultCachedMpeg4Gif::class;
                }
                if (isset($data->mpeg4_url)) {
                    return InlineQueryResultMpeg4Gif::class;
                }
                return null;
            case self::TYPE_PHOTO:
                if (isset($data->photo_file_id)) {
                    return InlineQueryResultCachedPhoto::class;
                }
                if (isset($data->photo_url)) {
                    return InlineQueryResultPhoto::class;
                }
                return null;
            case self::TYPE_STICKER:
                return InlineQueryResultCachedSticker::class;
            case self::TYPE_VIDEO:
                if (isset($data->video_file_id)) {
                    return InlineQueryResultCachedVideo::class;
                }
                if (isset($data->video_url)) {
                    return InlineQueryResultVideo::class;
                }
                return null;
            case self::TYPE_VOICE:
                if (isset($data->voice_file_id)) {
                    return InlineQueryResultCachedVoice::class;
                }
                if (isset($data->voice_url)) {
                    return InlineQueryResultVoice::class;
                }
                return null;
            case self::TYPE_ARTICLE:
                return InlineQueryResultArticle::class;
            case self::TYPE_CONTACT:
                return InlineQueryResultContact::class;
            case self::TYPE_GAME:
                return InlineQueryResultGame::class;
            case self::TYPE_LOCATION:
                return InlineQueryResultLocation::class;
            case self::TYPE_VENUE:
                return InlineQueryResultVenue::class;
            default:
                return null;
        }
    }
}
