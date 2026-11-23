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
    protected ?int $update_id = null;

    /**
     * Optional. New incoming message of any kind - text, photo, sticker, etc.
     *
     * @var Message
     */
    protected ?Message $message = null;

    /**
     * Optional. New version of a message that is known to the bot and was edited. This update may at times be triggered
     * by changes to message fields that are either unavailable or not actively used by your bot.
     *
     * @var Message
     */
    protected ?Message $edited_message = null;

    /**
     * Optional. New incoming channel post of any kind - text, photo, sticker, etc.
     *
     * @var Message
     */
    protected ?Message $channel_post = null;

    /**
     * Optional. New version of a channel post that is known to the bot and was edited. This update may at times be
     * triggered by changes to message fields that are either unavailable or not actively used by your bot.
     *
     * @var Message
     */
    protected ?Message $edited_channel_post = null;

    /**
     * Optional. The bot was connected to or disconnected from a business account, or a user edited an existing
     * connection with the bot
     *
     * @var BusinessConnection
     */
    protected ?BusinessConnection $business_connection = null;

    /**
     * Optional. New message from a connected business account
     *
     * @var Message
     */
    protected ?Message $business_message = null;

    /**
     * Optional. New version of a message from a connected business account
     *
     * @var Message
     */
    protected ?Message $edited_business_message = null;

    /**
     * Optional. Messages were deleted from a connected business account
     *
     * @var BusinessMessagesDeleted
     */
    protected ?BusinessMessagesDeleted $deleted_business_messages = null;

    /**
     * Optional. New guest message. The bot can use the field Message.guest_query_id and the method answerGuestQuery to
     * send a message in response.
     *
     * @var Message
     */
    protected ?Message $guest_message = null;

    /**
     * Optional. A reaction to a message was changed by a user. The bot must be an administrator in the chat and must
     * explicitly specify "message_reaction" in the list of allowed_updates to receive these updates. The update isn't
     * received for reactions set by bots.
     *
     * @var MessageReactionUpdated
     */
    protected ?MessageReactionUpdated $message_reaction = null;

    /**
     * Optional. Reactions to a message with anonymous reactions were changed. The bot must be an administrator in the
     * chat and must explicitly specify "message_reaction_count" in the list of allowed_updates to receive these
     * updates. The updates are grouped and can be sent with delay up to a few minutes.
     *
     * @var MessageReactionCountUpdated
     */
    protected ?MessageReactionCountUpdated $message_reaction_count = null;

    /**
     * Optional. New incoming inline query
     *
     * @see https://core.telegram.org/bots/api#inline-mode
     *
     * @var InlineQuery
     */
    protected ?InlineQuery $inline_query = null;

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
    protected ?ChosenInlineResult $chosen_inline_result = null;

    /**
     * Optional. New incoming callback query
     *
     * @var CallbackQuery
     */
    protected ?CallbackQuery $callback_query = null;

    /**
     * Optional. New incoming query from a widget in a message sent by the bot or via the bot
     *
     * @var WidgetQuery
     */
    protected ?WidgetQuery $widget_query = null;

    /**
     * Optional. New incoming query from a forwarded message with a shared widget
     *
     * @var SharedWidgetQuery
     */
    protected ?SharedWidgetQuery $shared_widget_query = null;

    /**
     * Optional. New incoming shipping query. Only for invoices with flexible price.
     *
     * @var ShippingQuery
     */
    protected ?ShippingQuery $shipping_query = null;

    /**
     * Optional. New incoming pre-checkout query. Contains full information about checkout.
     *
     * @var PreCheckoutQuery
     */
    protected ?PreCheckoutQuery $pre_checkout_query = null;

    /**
     * Optional. A user purchased paid media with a non-empty payload sent by the bot in a non-channel chat
     *
     * @var PaidMediaPurchased
     */
    protected ?PaidMediaPurchased $purchased_paid_media = null;

    /**
     * Optional. New poll state. Bots receive only updates about manually stopped polls and polls, which are sent by the
     * bot.
     *
     * @var Poll
     */
    protected ?Poll $poll = null;

    /**
     * Optional. A user changed their answer in a non-anonymous poll. Bots receive new votes only in polls that were
     * sent by the bot itself.
     *
     * @var PollAnswer
     */
    protected ?PollAnswer $poll_answer = null;

    /**
     * Optional. The bot's chat member status was updated in a chat. For private chats, this update is received only
     * when the bot is blocked or unblocked by the user.
     *
     * @var ChatMemberUpdated
     */
    protected ?ChatMemberUpdated $my_chat_member = null;

    /**
     * Optional. A chat member's status was updated in a chat. The bot must be an administrator in the chat and must
     * explicitly specify "chat_member" in the list of allowed_updates to receive these updates.
     *
     * @var ChatMemberUpdated
     */
    protected ?ChatMemberUpdated $chat_member = null;

    /**
     * Optional. A request to join the chat has been sent. The bot must have the can_invite_users administrator right in
     * the chat to receive these updates.
     *
     * @var ChatJoinRequest
     */
    protected ?ChatJoinRequest $chat_join_request = null;

    /**
     * Optional. A chat boost was added or changed. The bot must be an administrator in the chat to receive these
     * updates.
     *
     * @var ChatBoostUpdated
     */
    protected ?ChatBoostUpdated $chat_boost = null;

    /**
     * Optional. A boost was removed from a chat. The bot must be an administrator in the chat to receive these updates.
     *
     * @var ChatBoostRemoved
     */
    protected ?ChatBoostRemoved $removed_chat_boost = null;

    /**
     * Optional. A new bot was created to be managed by the bot, or token or owner of a managed bot was changed
     *
     * @var ManagedBotUpdated
     */
    protected ?ManagedBotUpdated $managed_bot = null;

    /**
     * Optional. User payment subscription has changed
     *
     * @var BotSubscriptionUpdated
     */
    protected ?BotSubscriptionUpdated $subscription = null;

    /**
     * Optional. A user asked the bot to stop the generation of a message
     *
     * @var MessageGenerationStopped
     */
    protected ?MessageGenerationStopped $stopped_message_generation = null;

    /**
     * @return integer
     */
    public function getUpdateId(): ?int
    {
        return $this->update_id;
    }

    /**
     * @param integer $update_id
     *
     * @return $this
     */
    public function setUpdateId(?int $update_id): static
    {
        $this->update_id = $update_id;

        return $this;
    }

    /**
     * @return Message
     */
    public function getMessage(): ?Message
    {
        return $this->message;
    }

    /**
     * @param Message $message
     *
     * @return $this
     */
    public function setMessage(?Message $message): static
    {
        $this->message = $message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedMessage(): ?Message
    {
        return $this->edited_message;
    }

    /**
     * @param Message $edited_message
     *
     * @return $this
     */
    public function setEditedMessage(?Message $edited_message): static
    {
        $this->edited_message = $edited_message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getChannelPost(): ?Message
    {
        return $this->channel_post;
    }

    /**
     * @param Message $channel_post
     *
     * @return $this
     */
    public function setChannelPost(?Message $channel_post): static
    {
        $this->channel_post = $channel_post;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedChannelPost(): ?Message
    {
        return $this->edited_channel_post;
    }

    /**
     * @param Message $edited_channel_post
     *
     * @return $this
     */
    public function setEditedChannelPost(?Message $edited_channel_post): static
    {
        $this->edited_channel_post = $edited_channel_post;

        return $this;
    }

    /**
     * @return BusinessConnection
     */
    public function getBusinessConnection(): ?BusinessConnection
    {
        return $this->business_connection;
    }

    /**
     * @param BusinessConnection $business_connection
     *
     * @return $this
     */
    public function setBusinessConnection(?BusinessConnection $business_connection): static
    {
        $this->business_connection = $business_connection;

        return $this;
    }

    /**
     * @return Message
     */
    public function getBusinessMessage(): ?Message
    {
        return $this->business_message;
    }

    /**
     * @param Message $business_message
     *
     * @return $this
     */
    public function setBusinessMessage(?Message $business_message): static
    {
        $this->business_message = $business_message;

        return $this;
    }

    /**
     * @return Message
     */
    public function getEditedBusinessMessage(): ?Message
    {
        return $this->edited_business_message;
    }

    /**
     * @param Message $edited_business_message
     *
     * @return $this
     */
    public function setEditedBusinessMessage(?Message $edited_business_message): static
    {
        $this->edited_business_message = $edited_business_message;

        return $this;
    }

    /**
     * @return BusinessMessagesDeleted
     */
    public function getDeletedBusinessMessages(): ?BusinessMessagesDeleted
    {
        return $this->deleted_business_messages;
    }

    /**
     * @param BusinessMessagesDeleted $deleted_business_messages
     *
     * @return $this
     */
    public function setDeletedBusinessMessages(?BusinessMessagesDeleted $deleted_business_messages): static
    {
        $this->deleted_business_messages = $deleted_business_messages;

        return $this;
    }

    /**
     * @return Message
     */
    public function getGuestMessage(): ?Message
    {
        return $this->guest_message;
    }

    /**
     * @param Message $guest_message
     *
     * @return $this
     */
    public function setGuestMessage(?Message $guest_message): static
    {
        $this->guest_message = $guest_message;

        return $this;
    }

    /**
     * @return MessageReactionUpdated
     */
    public function getMessageReaction(): ?MessageReactionUpdated
    {
        return $this->message_reaction;
    }

    /**
     * @param MessageReactionUpdated $message_reaction
     *
     * @return $this
     */
    public function setMessageReaction(?MessageReactionUpdated $message_reaction): static
    {
        $this->message_reaction = $message_reaction;

        return $this;
    }

    /**
     * @return MessageReactionCountUpdated
     */
    public function getMessageReactionCount(): ?MessageReactionCountUpdated
    {
        return $this->message_reaction_count;
    }

    /**
     * @param MessageReactionCountUpdated $message_reaction_count
     *
     * @return $this
     */
    public function setMessageReactionCount(?MessageReactionCountUpdated $message_reaction_count): static
    {
        $this->message_reaction_count = $message_reaction_count;

        return $this;
    }

    /**
     * @return InlineQuery
     */
    public function getInlineQuery(): ?InlineQuery
    {
        return $this->inline_query;
    }

    /**
     * @param InlineQuery $inline_query
     *
     * @return $this
     */
    public function setInlineQuery(?InlineQuery $inline_query): static
    {
        $this->inline_query = $inline_query;

        return $this;
    }

    /**
     * @return ChosenInlineResult
     */
    public function getChosenInlineResult(): ?ChosenInlineResult
    {
        return $this->chosen_inline_result;
    }

    /**
     * @param ChosenInlineResult $chosen_inline_result
     *
     * @return $this
     */
    public function setChosenInlineResult(?ChosenInlineResult $chosen_inline_result): static
    {
        $this->chosen_inline_result = $chosen_inline_result;

        return $this;
    }

    /**
     * @return CallbackQuery
     */
    public function getCallbackQuery(): ?CallbackQuery
    {
        return $this->callback_query;
    }

    /**
     * @param CallbackQuery $callback_query
     *
     * @return $this
     */
    public function setCallbackQuery(?CallbackQuery $callback_query): static
    {
        $this->callback_query = $callback_query;

        return $this;
    }

    /**
     * @return WidgetQuery
     */
    public function getWidgetQuery(): ?WidgetQuery
    {
        return $this->widget_query;
    }

    /**
     * @param WidgetQuery $widget_query
     *
     * @return $this
     */
    public function setWidgetQuery(?WidgetQuery $widget_query): static
    {
        $this->widget_query = $widget_query;

        return $this;
    }

    /**
     * @return SharedWidgetQuery
     */
    public function getSharedWidgetQuery(): ?SharedWidgetQuery
    {
        return $this->shared_widget_query;
    }

    /**
     * @param SharedWidgetQuery $shared_widget_query
     *
     * @return $this
     */
    public function setSharedWidgetQuery(?SharedWidgetQuery $shared_widget_query): static
    {
        $this->shared_widget_query = $shared_widget_query;

        return $this;
    }

    /**
     * @return ShippingQuery
     */
    public function getShippingQuery(): ?ShippingQuery
    {
        return $this->shipping_query;
    }

    /**
     * @param ShippingQuery $shipping_query
     *
     * @return $this
     */
    public function setShippingQuery(?ShippingQuery $shipping_query): static
    {
        $this->shipping_query = $shipping_query;

        return $this;
    }

    /**
     * @return PreCheckoutQuery
     */
    public function getPreCheckoutQuery(): ?PreCheckoutQuery
    {
        return $this->pre_checkout_query;
    }

    /**
     * @param PreCheckoutQuery $pre_checkout_query
     *
     * @return $this
     */
    public function setPreCheckoutQuery(?PreCheckoutQuery $pre_checkout_query): static
    {
        $this->pre_checkout_query = $pre_checkout_query;

        return $this;
    }

    /**
     * @return PaidMediaPurchased
     */
    public function getPurchasedPaidMedia(): ?PaidMediaPurchased
    {
        return $this->purchased_paid_media;
    }

    /**
     * @param PaidMediaPurchased $purchased_paid_media
     *
     * @return $this
     */
    public function setPurchasedPaidMedia(?PaidMediaPurchased $purchased_paid_media): static
    {
        $this->purchased_paid_media = $purchased_paid_media;

        return $this;
    }

    /**
     * @return Poll
     */
    public function getPoll(): ?Poll
    {
        return $this->poll;
    }

    /**
     * @param Poll $poll
     *
     * @return $this
     */
    public function setPoll(?Poll $poll): static
    {
        $this->poll = $poll;

        return $this;
    }

    /**
     * @return PollAnswer
     */
    public function getPollAnswer(): ?PollAnswer
    {
        return $this->poll_answer;
    }

    /**
     * @param PollAnswer $poll_answer
     *
     * @return $this
     */
    public function setPollAnswer(?PollAnswer $poll_answer): static
    {
        $this->poll_answer = $poll_answer;

        return $this;
    }

    /**
     * @return ChatMemberUpdated
     */
    public function getMyChatMember(): ?ChatMemberUpdated
    {
        return $this->my_chat_member;
    }

    /**
     * @param ChatMemberUpdated $my_chat_member
     *
     * @return $this
     */
    public function setMyChatMember(?ChatMemberUpdated $my_chat_member): static
    {
        $this->my_chat_member = $my_chat_member;

        return $this;
    }

    /**
     * @return ChatMemberUpdated
     */
    public function getChatMember(): ?ChatMemberUpdated
    {
        return $this->chat_member;
    }

    /**
     * @param ChatMemberUpdated $chat_member
     *
     * @return $this
     */
    public function setChatMember(?ChatMemberUpdated $chat_member): static
    {
        $this->chat_member = $chat_member;

        return $this;
    }

    /**
     * @return ChatJoinRequest
     */
    public function getChatJoinRequest(): ?ChatJoinRequest
    {
        return $this->chat_join_request;
    }

    /**
     * @param ChatJoinRequest $chat_join_request
     *
     * @return $this
     */
    public function setChatJoinRequest(?ChatJoinRequest $chat_join_request): static
    {
        $this->chat_join_request = $chat_join_request;

        return $this;
    }

    /**
     * @return ChatBoostUpdated
     */
    public function getChatBoost(): ?ChatBoostUpdated
    {
        return $this->chat_boost;
    }

    /**
     * @param ChatBoostUpdated $chat_boost
     *
     * @return $this
     */
    public function setChatBoost(?ChatBoostUpdated $chat_boost): static
    {
        $this->chat_boost = $chat_boost;

        return $this;
    }

    /**
     * @return ChatBoostRemoved
     */
    public function getRemovedChatBoost(): ?ChatBoostRemoved
    {
        return $this->removed_chat_boost;
    }

    /**
     * @param ChatBoostRemoved $removed_chat_boost
     *
     * @return $this
     */
    public function setRemovedChatBoost(?ChatBoostRemoved $removed_chat_boost): static
    {
        $this->removed_chat_boost = $removed_chat_boost;

        return $this;
    }

    /**
     * @return ManagedBotUpdated
     */
    public function getManagedBot(): ?ManagedBotUpdated
    {
        return $this->managed_bot;
    }

    /**
     * @param ManagedBotUpdated $managed_bot
     *
     * @return $this
     */
    public function setManagedBot(?ManagedBotUpdated $managed_bot): static
    {
        $this->managed_bot = $managed_bot;

        return $this;
    }

    /**
     * @return BotSubscriptionUpdated
     */
    public function getSubscription(): ?BotSubscriptionUpdated
    {
        return $this->subscription;
    }

    /**
     * @param BotSubscriptionUpdated $subscription
     *
     * @return $this
     */
    public function setSubscription(?BotSubscriptionUpdated $subscription): static
    {
        $this->subscription = $subscription;

        return $this;
    }

    /**
     * @return MessageGenerationStopped
     */
    public function getStoppedMessageGeneration(): ?MessageGenerationStopped
    {
        return $this->stopped_message_generation;
    }

    /**
     * @param MessageGenerationStopped $stopped_message_generation
     *
     * @return $this
     */
    public function setStoppedMessageGeneration(?MessageGenerationStopped $stopped_message_generation): static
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
    #[\Override]
    protected function _check(): void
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
