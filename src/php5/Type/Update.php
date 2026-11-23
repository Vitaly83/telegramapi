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
 * This object represents an incoming update.
 * At most one of the optional fields can be present in any given update.
 *
 * @see     https://core.telegram.org/bots/api#update
 * @see     https://core.telegram.org/bots/api#available-types
 *
 * @package Telegram\Type
 */
class Update extends Generic
{
    /**
     * The update's unique identifier. Update identifiers start from a certain positive number and increase
     * sequentially. This identifier becomes especially handy if you're using webhooks, since it allows you to ignore
     * repeated updates or to restore the correct update sequence, should they get out of order. If there are no new
     * updates for at least a week, then identifier of the next update will be chosen randomly instead of sequentially.
     *
     * @var integer
     */
    protected $update_id;

    /**
     * Optional. New incoming message of any kind - text, photo, sticker, etc.
     *
     * @var Message
     */
    protected $message;

    /**
     * Optional. New version of a message that is known to the bot and was edited. This update may at times be triggered
     * by changes to message fields that are either unavailable or not actively used by your bot.
     *
     * @var Message
     */
    protected $edited_message;

    /**
     * Optional. New incoming channel post of any kind - text, photo, sticker, etc.
     *
     * @var Message
     */
    protected $channel_post;

    /**
     * Optional. New version of a channel post that is known to the bot and was edited. This update may at times be
     * triggered by changes to message fields that are either unavailable or not actively used by your bot.
     *
     * @var Message
     */
    protected $edited_channel_post;

    /**
     * Optional. The bot was connected to or disconnected from a business account, or a user edited an existing
     * connection with the bot
     *
     * @var BusinessConnection
     */
    protected $business_connection;

    /**
     * Optional. New message from a connected business account
     *
     * @var Message
     */
    protected $business_message;

    /**
     * Optional. New version of a message from a connected business account
     *
     * @var Message
     */
    protected $edited_business_message;

    /**
     * Optional. Messages were deleted from a connected business account
     *
     * @var BusinessMessagesDeleted
     */
    protected $deleted_business_messages;

    /**
     * Optional. New guest message. The bot can use the field Message.guest_query_id and the method answerGuestQuery to
     * send a message in response.
     *
     * @var Message
     */
    protected $guest_message;

    /**
     * Optional. A reaction to a message was changed by a user. The bot must be an administrator in the chat and must
     * explicitly specify "message_reaction" in the list of allowed_updates to receive these updates. The update isn't
     * received for reactions set by bots.
     *
     * @var MessageReactionUpdated
     */
    protected $message_reaction;

    /**
     * Optional. Reactions to a message with anonymous reactions were changed. The bot must be an administrator in the
     * chat and must explicitly specify "message_reaction_count" in the list of allowed_updates to receive these
     * updates. The updates are grouped and can be sent with delay up to a few minutes.
     *
     * @var MessageReactionCountUpdated
     */
    protected $message_reaction_count;

    /**
     * Optional. New incoming inline query
     *
     * @see https://core.telegram.org/bots/api#inline-mode
     *
     * @var InlineQuery
     */
    protected $inline_query;

    /**
     * Optional. The result of an inline query that was chosen by a user and sent to their chat partner. Please see our
     * documentation on the feedback collecting for details on how to enable these updates for your bot. The updates can
     * also be enabled using the parameter inline_feedback_share_denominator of the method setMySettings.
     *
     * @see https://core.telegram.org/bots/api#inline-mode
     * @see https://core.telegram.org/bots/inline#collecting-feedback
     *
     * @var ChosenInlineResult
     */
    protected $chosen_inline_result;

    /**
     * Optional. New incoming callback query
     *
     * @var CallbackQuery
     */
    protected $callback_query;

    /**
     * Optional. New incoming query from a widget in a message sent by the bot or via the bot
     *
     * @var WidgetQuery
     */
    protected $widget_query;

    /**
     * Optional. New incoming query from a forwarded message with a shared widget
     *
     * @var SharedWidgetQuery
     */
    protected $shared_widget_query;

    /**
     * Optional. New incoming shipping query. Only for invoices with flexible price.
     *
     * @var ShippingQuery
     */
    protected $shipping_query;

    /**
     * Optional. New incoming pre-checkout query. Contains full information about checkout.
     *
     * @var PreCheckoutQuery
     */
    protected $pre_checkout_query;

    /**
     * Optional. A user purchased paid media with a non-empty payload sent by the bot in a non-channel chat
     *
     * @var PaidMediaPurchased
     */
    protected $purchased_paid_media;

    /**
     * Optional. New poll state. Bots receive only updates about manually stopped polls and polls, which are sent by the
     * bot.
     *
     * @var Poll
     */
    protected $poll;

    /**
     * Optional. A user changed their answer in a non-anonymous poll. Bots receive new votes only in polls that were
     * sent by the bot itself.
     *
     * @var PollAnswer
     */
    protected $poll_answer;

    /**
     * Optional. The bot's chat member status was updated in a chat. For private chats, this update is received only
     * when the bot is blocked or unblocked by the user.
     *
     * @var ChatMemberUpdated
     */
    protected $my_chat_member;

    /**
     * Optional. A chat member's status was updated in a chat. The bot must be an administrator in the chat and must
     * explicitly specify "chat_member" in the list of allowed_updates to receive these updates.
     *
     * @var ChatMemberUpdated
     */
    protected $chat_member;

    /**
     * Optional. A request to join the chat has been sent. The bot must have the can_invite_users administrator right in
     * the chat to receive these updates.
     *
     * @var ChatJoinRequest
     */
    protected $chat_join_request;

    /**
     * Optional. A chat boost was added or changed. The bot must be an administrator in the chat to receive these
     * updates.
     *
     * @var ChatBoostUpdated
     */
    protected $chat_boost;

    /**
     * Optional. A boost was removed from a chat. The bot must be an administrator in the chat to receive these updates.
     *
     * @var ChatBoostRemoved
     */
    protected $removed_chat_boost;

    /**
     * Optional. A new bot was created to be managed by the bot, or token or owner of a managed bot was changed
     *
     * @var ManagedBotUpdated
     */
    protected $managed_bot;

    /**
     * Optional. User payment subscription has changed
     *
     * @var BotSubscriptionUpdated
     */
    protected $subscription;

    /**
     * Optional. A user asked the bot to stop the generation of a message
     *
     * @var MessageGenerationStopped
     */
    protected $stopped_message_generation;

    /**
     * @return integer
     */
    public function getUpdateId()
    {
        return $this->update_id;
    }

    /**
     * @param integer $update_id
     *
     * @return $this
     */
    public function setUpdateId($update_id)
    {
        $this->update_id = $update_id;

        return $this;
    }

    /**
     * @return Message
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * @param Message $message
     *
     * @return $this
     */
    public function setMessage($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedMessage()
    {
        return $this->edited_message;
    }

    /**
     * @param Message $edited_message
     *
     * @return $this
     */
    public function setEditedMessage($edited_message)
    {
        $this->edited_message = $edited_message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getChannelPost()
    {
        return $this->channel_post;
    }

    /**
     * @param Message $channel_post
     *
     * @return $this
     */
    public function setChannelPost($channel_post)
    {
        $this->channel_post = $channel_post;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedChannelPost()
    {
        return $this->edited_channel_post;
    }

    /**
     * @param Message $edited_channel_post
     *
     * @return $this
     */
    public function setEditedChannelPost($edited_channel_post)
    {
        $this->edited_channel_post = $edited_channel_post;

        return $this;
    }

    /**
     * @return BusinessConnection
     */
    public function getBusinessConnection()
    {
        return $this->business_connection;
    }

    /**
     * @param BusinessConnection $business_connection
     *
     * @return $this
     */
    public function setBusinessConnection($business_connection)
    {
        $this->business_connection = $business_connection;

        return $this;
    }

    /**
     * @return Message
     */
    public function getBusinessMessage()
    {
        return $this->business_message;
    }

    /**
     * @param Message $business_message
     *
     * @return $this
     */
    public function setBusinessMessage($business_message)
    {
        $this->business_message = $business_message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedBusinessMessage()
    {
        return $this->edited_business_message;
    }

    /**
     * @param Message $edited_business_message
     *
     * @return $this
     */
    public function setEditedBusinessMessage($edited_business_message)
    {
        $this->edited_business_message = $edited_business_message;

        return $this;
    }

    /**
     * @return BusinessMessagesDeleted
     */
    public function getDeletedBusinessMessages()
    {
        return $this->deleted_business_messages;
    }

    /**
     * @param BusinessMessagesDeleted $deleted_business_messages
     *
     * @return $this
     */
    public function setDeletedBusinessMessages($deleted_business_messages)
    {
        $this->deleted_business_messages = $deleted_business_messages;

        return $this;
    }

    /**
     * @return Message
     */
    public function getGuestMessage()
    {
        return $this->guest_message;
    }

    /**
     * @param Message $guest_message
     *
     * @return $this
     */
    public function setGuestMessage($guest_message)
    {
        $this->guest_message = $guest_message;

        return $this;
    }

    /**
     * @return MessageReactionUpdated
     */
    public function getMessageReaction()
    {
        return $this->message_reaction;
    }

    /**
     * @param MessageReactionUpdated $message_reaction
     *
     * @return $this
     */
    public function setMessageReaction($message_reaction)
    {
        $this->message_reaction = $message_reaction;

        return $this;
    }

    /**
     * @return MessageReactionCountUpdated
     */
    public function getMessageReactionCount()
    {
        return $this->message_reaction_count;
    }

    /**
     * @param MessageReactionCountUpdated $message_reaction_count
     *
     * @return $this
     */
    public function setMessageReactionCount($message_reaction_count)
    {
        $this->message_reaction_count = $message_reaction_count;

        return $this;
    }

    /**
     * @return InlineQuery
     */
    public function getInlineQuery()
    {
        return $this->inline_query;
    }

    /**
     * @param InlineQuery $inline_query
     *
     * @return $this
     */
    public function setInlineQuery($inline_query)
    {
        $this->inline_query = $inline_query;

        return $this;
    }

    /**
     * @return ChosenInlineResult
     */
    public function getChosenInlineResult()
    {
        return $this->chosen_inline_result;
    }

    /**
     * @param ChosenInlineResult $chosen_inline_result
     *
     * @return $this
     */
    public function setChosenInlineResult($chosen_inline_result)
    {
        $this->chosen_inline_result = $chosen_inline_result;

        return $this;
    }

    /**
     * @return CallbackQuery
     */
    public function getCallbackQuery()
    {
        return $this->callback_query;
    }

    /**
     * @param CallbackQuery $callback_query
     *
     * @return $this
     */
    public function setCallbackQuery($callback_query)
    {
        $this->callback_query = $callback_query;

        return $this;
    }

    /**
     * @return WidgetQuery
     */
    public function getWidgetQuery()
    {
        return $this->widget_query;
    }

    /**
     * @param WidgetQuery $widget_query
     *
     * @return $this
     */
    public function setWidgetQuery($widget_query)
    {
        $this->widget_query = $widget_query;

        return $this;
    }

    /**
     * @return SharedWidgetQuery
     */
    public function getSharedWidgetQuery()
    {
        return $this->shared_widget_query;
    }

    /**
     * @param SharedWidgetQuery $shared_widget_query
     *
     * @return $this
     */
    public function setSharedWidgetQuery($shared_widget_query)
    {
        $this->shared_widget_query = $shared_widget_query;

        return $this;
    }

    /**
     * @return ShippingQuery
     */
    public function getShippingQuery()
    {
        return $this->shipping_query;
    }

    /**
     * @param ShippingQuery $shipping_query
     *
     * @return $this
     */
    public function setShippingQuery($shipping_query)
    {
        $this->shipping_query = $shipping_query;

        return $this;
    }

    /**
     * @return PreCheckoutQuery
     */
    public function getPreCheckoutQuery()
    {
        return $this->pre_checkout_query;
    }

    /**
     * @param PreCheckoutQuery $pre_checkout_query
     *
     * @return $this
     */
    public function setPreCheckoutQuery($pre_checkout_query)
    {
        $this->pre_checkout_query = $pre_checkout_query;

        return $this;
    }

    /**
     * @return PaidMediaPurchased
     */
    public function getPurchasedPaidMedia()
    {
        return $this->purchased_paid_media;
    }

    /**
     * @param PaidMediaPurchased $purchased_paid_media
     *
     * @return $this
     */
    public function setPurchasedPaidMedia($purchased_paid_media)
    {
        $this->purchased_paid_media = $purchased_paid_media;

        return $this;
    }

    /**
     * @return Poll
     */
    public function getPoll()
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll($poll)
    {
        $this->poll = $poll;

        return $this;
    }

    /**
     * @return PollAnswer
     */
    public function getPollAnswer()
    {
        return $this->poll_answer;
    }

    /**
     * @param PollAnswer $poll_answer
     *
     * @return $this
     */
    public function setPollAnswer($poll_answer)
    {
        $this->poll_answer = $poll_answer;

        return $this;
    }

    /**
     * @return ChatMemberUpdated
     */
    public function getMyChatMember()
    {
        return $this->my_chat_member;
    }

    /**
     * @param ChatMemberUpdated $my_chat_member
     *
     * @return $this
     */
    public function setMyChatMember($my_chat_member)
    {
        $this->my_chat_member = $my_chat_member;

        return $this;
    }

    /**
     * @return ChatMemberUpdated
     */
    public function getChatMember()
    {
        return $this->chat_member;
    }

    /**
     * @param ChatMemberUpdated $chat_member
     *
     * @return $this
     */
    public function setChatMember($chat_member)
    {
        $this->chat_member = $chat_member;

        return $this;
    }

    /**
     * @return ChatJoinRequest
     */
    public function getChatJoinRequest()
    {
        return $this->chat_join_request;
    }

    /**
     * @param ChatJoinRequest $chat_join_request
     *
     * @return $this
     */
    public function setChatJoinRequest($chat_join_request)
    {
        $this->chat_join_request = $chat_join_request;

        return $this;
    }

    /**
     * @return ChatBoostUpdated
     */
    public function getChatBoost()
    {
        return $this->chat_boost;
    }

    /**
     * @param ChatBoostUpdated $chat_boost
     *
     * @return $this
     */
    public function setChatBoost($chat_boost)
    {
        $this->chat_boost = $chat_boost;

        return $this;
    }

    /**
     * @return ChatBoostRemoved
     */
    public function getRemovedChatBoost()
    {
        return $this->removed_chat_boost;
    }

    /**
     * @param ChatBoostRemoved $removed_chat_boost
     *
     * @return $this
     */
    public function setRemovedChatBoost($removed_chat_boost)
    {
        $this->removed_chat_boost = $removed_chat_boost;

        return $this;
    }

    /**
     * @return ManagedBotUpdated
     */
    public function getManagedBot()
    {
        return $this->managed_bot;
    }

    /**
     * @param ManagedBotUpdated $managed_bot
     *
     * @return $this
     */
    public function setManagedBot($managed_bot)
    {
        $this->managed_bot = $managed_bot;

        return $this;
    }

    /**
     * @return BotSubscriptionUpdated
     */
    public function getSubscription()
    {
        return $this->subscription;
    }

    /**
     * @param BotSubscriptionUpdated $subscription
     *
     * @return $this
     */
    public function setSubscription($subscription)
    {
        $this->subscription = $subscription;

        return $this;
    }

    /**
     * @return MessageGenerationStopped
     */
    public function getStoppedMessageGeneration()
    {
        return $this->stopped_message_generation;
    }

    /**
     * @param MessageGenerationStopped $stopped_message_generation
     *
     * @return $this
     */
    public function setStoppedMessageGeneration($stopped_message_generation)
    {
        $this->stopped_message_generation = $stopped_message_generation;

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
        $this->checkVarAndSet('update_id');

        $this->checkVarAndSet('message', true, Message::class);
        $this->checkVarAndSet('edited_message', true, Message::class);
        $this->checkVarAndSet('channel_post', true, Message::class);
        $this->checkVarAndSet('edited_channel_post', true, Message::class);
        $this->checkVarAndSet('business_connection', true, BusinessConnection::class);
        $this->checkVarAndSet('business_message', true, Message::class);
        $this->checkVarAndSet('edited_business_message', true, Message::class);
        $this->checkVarAndSet('deleted_business_messages', true, BusinessMessagesDeleted::class);
        $this->checkVarAndSet('guest_message', true, Message::class);
        $this->checkVarAndSet('message_reaction', true, MessageReactionUpdated::class);
        $this->checkVarAndSet('message_reaction_count', true, MessageReactionCountUpdated::class);
        $this->checkVarAndSet('inline_query', true, InlineQuery::class);
        $this->checkVarAndSet('chosen_inline_result', true, ChosenInlineResult::class);
        $this->checkVarAndSet('callback_query', true, CallbackQuery::class);
        $this->checkVarAndSet('widget_query', true, WidgetQuery::class);
        $this->checkVarAndSet('shared_widget_query', true, SharedWidgetQuery::class);
        $this->checkVarAndSet('shipping_query', true, ShippingQuery::class);
        $this->checkVarAndSet('pre_checkout_query', true, PreCheckoutQuery::class);
        $this->checkVarAndSet('purchased_paid_media', true, PaidMediaPurchased::class);
        $this->checkVarAndSet('poll', true, Poll::class);
        $this->checkVarAndSet('poll_answer', true, PollAnswer::class);
        $this->checkVarAndSet('my_chat_member', true, ChatMemberUpdated::class);
        $this->checkVarAndSet('chat_member', true, ChatMemberUpdated::class);
        $this->checkVarAndSet('chat_join_request', true, ChatJoinRequest::class);
        $this->checkVarAndSet('chat_boost', true, ChatBoostUpdated::class);
        $this->checkVarAndSet('removed_chat_boost', true, ChatBoostRemoved::class);
        $this->checkVarAndSet('managed_bot', true, ManagedBotUpdated::class);
        $this->checkVarAndSet('subscription', true, BotSubscriptionUpdated::class);
        $this->checkVarAndSet('stopped_message_generation', true, MessageGenerationStopped::class);
    }
}
