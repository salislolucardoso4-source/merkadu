{{-- Shopee-style Floating Product Chat Widget --}}
<div id="mediruChatRoot" class="mediru-chat-root">
    {{-- Floating Launcher Button --}}
    <button type="button" id="mediruChatLauncher" class="mediru-chat-launcher" aria-label="@lang('Chat Seller')">
        <i class="las la-comments"></i>
        <span class="mediru-chat-launcher-text">@lang('Chat')</span>
        <span id="mediruChatUnreadBadge" class="mediru-chat-badge d-none">0</span>
    </button>

    {{-- Expandable Shopee-Style Chat Window --}}
    <div id="mediruChatWindow" class="mediru-chat-window d-none" role="dialog" aria-label="@lang('Chat Seller')">
        <div class="mediru-chat-header">
            <div class="mediru-chat-header-title">
                <i class="las la-store"></i>
                <span>@lang('Chat') &mdash; {{ $general->sitename }}</span>
            </div>
            <button type="button" id="mediruChatClose" class="mediru-chat-close" aria-label="Close">
                <i class="las la-times"></i>
            </button>
        </div>

        @guest
            <div class="mediru-chat-guest">
                <div class="mediru-chat-guest-icon"><i class="las la-comments"></i></div>
                <h5>@lang('Chat Directly with Seller')</h5>
                <p>@lang('Please login or create an account to chat with the product owner about stock, pricing, or delivery.')</p>
                <div class="mediru-chat-guest-actions">
                    <a href="{{ route('user.login') }}" class="mediru-chat-btn-primary">@lang('Login')</a>
                    <a href="{{ route('user.register') }}" class="mediru-chat-btn-outline">@lang('Register')</a>
                </div>
            </div>
        @else
            <div class="mediru-chat-body">
                {{-- Left Pane: Conversation List --}}
                <div class="mediru-chat-sidebar" id="mediruChatSidebar">
                    <div class="mediru-chat-sidebar-head">
                        <span>@lang('Conversations')</span>
                        <button type="button" id="mediruStartGeneralChat" title="@lang('New Chat')">
                            <i class="las la-plus"></i>
                        </button>
                    </div>
                    <div class="mediru-chat-list" id="mediruChatList">
                        <div class="mediru-chat-empty-list">@lang('Loading...')</div>
                    </div>
                </div>

                {{-- Right Pane: Active Thread --}}
                <div class="mediru-chat-main">
                    {{-- Pinned Product Context Bar --}}
                    <div id="mediruChatProductBar" class="mediru-chat-product-bar d-none">
                        <img id="mediruChatProdImg" src="" alt="">
                        <div class="mediru-chat-prod-info">
                            <a id="mediruChatProdName" href="#" target="_blank"></a>
                            <span id="mediruChatProdPrice"></span>
                        </div>
                    </div>

                    {{-- Messages Stream --}}
                    <div id="mediruChatMessages" class="mediru-chat-messages">
                        <div class="mediru-chat-placeholder">
                            <i class="las la-comments"></i>
                            <p>@lang('Select a conversation or click Chat Seller on any product.')</p>
                        </div>
                    </div>

                    {{-- Quick Reply Chips (Shopee-style) --}}
                    <div id="mediruChatQuickReplies" class="mediru-chat-quick-replies d-none">
                        <button type="button" class="mediru-quick-chip">@lang('Is this product available?')</button>
                        <button type="button" class="mediru-quick-chip">@lang('Can I order in bulk?')</button>
                        <button type="button" class="mediru-quick-chip">@lang('How long is delivery?')</button>
                    </div>

                    {{-- Input Composer --}}
                    <form id="mediruChatForm" class="mediru-chat-composer d-none">
                        <input type="text" id="mediruChatInput" placeholder="@lang('Type a message...')" autocomplete="off" maxlength="2000">
                        <button type="submit" id="mediruChatSendBtn" aria-label="@lang('Send')">
                            <i class="las la-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</div>

<style>
    .mediru-chat-root {
        position: fixed;
        right: 22px;
        bottom: 22px;
        z-index: 9990;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Keep ScrollToTop neatly above the Chat launcher */
    .scrollToTop.active {
        bottom: 84px !important;
        right: 26px !important;
    }

    .mediru-chat-launcher {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 12px 20px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 28px rgba(234, 88, 12, 0.42);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        position: relative;
    }

    .mediru-chat-launcher i {
        font-size: 22px;
        line-height: 1;
    }

    .mediru-chat-launcher:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(234, 88, 12, 0.52);
    }

    .mediru-chat-badge {
        position: absolute;
        top: -6px;
        right: -4px;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #dc2626;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
    }

    .mediru-chat-window {
        position: fixed;
        right: 22px;
        bottom: 82px;
        width: 660px;
        max-width: calc(100vw - 24px);
        height: 490px;
        max-height: calc(100vh - 110px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 22px 60px rgba(15, 23, 42, 0.24);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .mediru-chat-header {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .mediru-chat-header-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 15px;
    }

    .mediru-chat-header-title i {
        font-size: 20px;
    }

    .mediru-chat-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #ffffff;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
    }

    .mediru-chat-close:hover {
        background: rgba(255, 255, 255, 0.32);
    }

    .mediru-chat-body {
        display: flex;
        flex: 1;
        min-height: 0;
    }

    .mediru-chat-sidebar {
        width: 225px;
        border-right: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .mediru-chat-sidebar-head {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .mediru-chat-sidebar-head button {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #ea580c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .mediru-chat-list {
        flex: 1;
        overflow-y: auto;
    }

    .mediru-chat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .mediru-chat-item:hover {
        background: #fff7ed;
    }

    .mediru-chat-item.active {
        background: #ffedd5;
        border-left: 3px solid #ea580c;
    }

    .mediru-chat-item img {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }

    .mediru-chat-item-meta {
        flex: 1;
        min-width: 0;
    }

    .mediru-chat-item-name {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mediru-chat-item-last {
        font-size: 11.5px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mediru-chat-item-badge {
        background: #ea580c;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 999px;
    }

    .mediru-chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: #f1f5f9;
    }

    .mediru-chat-product-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        background: #fff7ed;
        border-bottom: 1px solid #fed7aa;
        flex-shrink: 0;
    }

    .mediru-chat-product-bar img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #fdba74;
    }

    .mediru-chat-prod-info {
        min-width: 0;
    }

    .mediru-chat-prod-info a {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mediru-chat-prod-info span {
        font-size: 12.5px;
        font-weight: 700;
        color: #ea580c;
    }

    .mediru-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .mediru-chat-placeholder,
    .mediru-chat-empty-list {
        margin: auto;
        text-align: center;
        color: #94a3b8;
        padding: 20px;
        font-size: 13px;
    }

    .mediru-chat-placeholder i {
        font-size: 40px;
        display: block;
        margin-bottom: 8px;
        color: #cbd5e1;
    }

    .mediru-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 82%;
    }

    .mediru-msg-row.is-user {
        align-self: flex-end;
        align-items: flex-end;
    }

    .mediru-msg-row.is-admin {
        align-self: flex-start;
        align-items: flex-start;
    }

    .mediru-msg-bubble {
        padding: 9px 13px;
        border-radius: 14px;
        font-size: 13.5px;
        line-height: 1.45;
        word-break: break-word;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }

    .mediru-msg-row.is-user .mediru-msg-bubble {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .mediru-msg-row.is-admin .mediru-msg-bubble {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }

    .mediru-msg-time {
        font-size: 10.5px;
        color: #94a3b8;
        margin-top: 3px;
        padding: 0 4px;
    }

    .mediru-chat-quick-replies {
        display: flex;
        gap: 6px;
        padding: 6px 12px;
        overflow-x: auto;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        flex-shrink: 0;
    }

    .mediru-quick-chip {
        white-space: nowrap;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #c2410c;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .mediru-quick-chip:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }

    .mediru-chat-composer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .mediru-chat-composer input {
        flex: 1;
        height: 38px;
        border: 1.5px solid #e2e8f0;
        border-radius: 999px;
        padding: 0 14px;
        font-size: 13.5px;
        outline: none;
        background: #f8fafc;
    }

    .mediru-chat-composer input:focus {
        border-color: #f97316;
        background: #ffffff;
    }

    .mediru-chat-composer button {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        font-size: 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    /* Guest Prompt */
    .mediru-chat-guest {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 32px 28px;
    }

    .mediru-chat-guest-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #fff7ed;
        color: #ea580c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 14px;
    }

    .mediru-chat-guest h5 {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .mediru-chat-guest p {
        font-size: 13.5px;
        color: #64748b;
        max-width: 340px;
        margin-bottom: 20px;
    }

    .mediru-chat-guest-actions {
        display: flex;
        gap: 10px;
    }

    .mediru-chat-btn-primary {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff !important;
        padding: 9px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
    }

    .mediru-chat-btn-outline {
        border: 1.5px solid #ea580c;
        color: #ea580c !important;
        padding: 9px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
    }

    /* Shopee-style Chat Seller Button on Product Details */
    .mediru-chat-seller-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 44px;
        padding: 0 18px;
        border-radius: 8px;
        border: 2px solid #ea580c;
        background: #fff7ed;
        color: #ea580c;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
        margin-left: 8px;
    }

    .mediru-chat-seller-btn i {
        font-size: 18px;
    }

    .mediru-chat-seller-btn:hover {
        background: #ea580c;
        color: #ffffff;
    }

    @media (max-width: 640px) {
        .mediru-chat-window {
            right: 10px;
            left: 10px;
            bottom: 76px;
            width: auto;
            height: 75vh;
        }
        .mediru-chat-sidebar {
            width: 145px;
        }
    }
</style>

@auth
<script>
    (function($) {
        'use strict';

        var activeChatId = null;
        var pollTimer = null;
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var routes = {
            list: "{{ route('user.chat.list') }}",
            start: "{{ route('user.chat.start') }}",
            messages: "{{ url('user/chat') }}/__ID__/messages",
            send: "{{ url('user/chat') }}/__ID__/send"
        };

        function escapeHtml(str) {
            return $('<div>').text(str || '').html();
        }

        function openWindow() {
            $('#mediruChatWindow').removeClass('d-none');
            loadChats();
            startPolling();
        }

        function closeWindow() {
            $('#mediruChatWindow').addClass('d-none');
            stopPolling();
        }

        function startPolling() {
            stopPolling();
            pollTimer = setInterval(function() {
                if (!$('#mediruChatWindow').hasClass('d-none')) {
                    loadChats(true);
                    if (activeChatId) {
                        loadMessages(activeChatId, true);
                    }
                }
            }, 4000);
        }

        function stopPolling() {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        }

        function updateBadge(count) {
            var $b = $('#mediruChatUnreadBadge');
            if (count > 0) {
                $b.text(count > 99 ? '99+' : count).removeClass('d-none');
            } else {
                $b.addClass('d-none');
            }
        }

        function loadChats(silent) {
            $.get(routes.list, function(res) {
                updateBadge(res.total_unread || 0);
                var $list = $('#mediruChatList');
                if (!res.chats || !res.chats.length) {
                    $list.html('<div class="mediru-chat-empty-list">@lang("No chats yet")</div>');
                    return;
                }
                var html = '';
                res.chats.forEach(function(c) {
                    var isActive = (activeChatId == c.id) ? ' active' : '';
                    var badge = c.unread_user > 0 ? '<span class="mediru-chat-item-badge">' + c.unread_user + '</span>' : '';
                    html += '<div class="mediru-chat-item' + isActive + '" data-id="' + c.id + '">' +
                        '<img src="' + escapeHtml(c.product_image) + '" alt="">' +
                        '<div class="mediru-chat-item-meta">' +
                            '<div class="mediru-chat-item-name">' + escapeHtml(c.product_name) + '</div>' +
                            '<div class="mediru-chat-item-last">' + escapeHtml(c.last_message) + '</div>' +
                        '</div>' +
                        badge +
                    '</div>';
                });
                $list.html(html);
                if (!silent && !activeChatId && res.chats.length) {
                    selectChat(res.chats[0].id);
                }
            });
        }

        function selectChat(chatId) {
            activeChatId = chatId;
            $('.mediru-chat-item').removeClass('active');
            $('.mediru-chat-item[data-id="' + chatId + '"]').addClass('active');
            $('#mediruChatForm, #mediruChatQuickReplies').removeClass('d-none');
            loadMessages(chatId, false);
        }

        function loadMessages(chatId, silent) {
            var url = routes.messages.replace('__ID__', chatId);
            $.get(url, function(res) {
                if (res.chat) {
                    if (res.chat.product_id) {
                        $('#mediruChatProdImg').attr('src', res.chat.product_image);
                        $('#mediruChatProdName').text(res.chat.product_name).attr('href', res.chat.product_url);
                        $('#mediruChatProdPrice').text(res.chat.product_price || '');
                        $('#mediruChatProductBar').removeClass('d-none');
                    } else {
                        $('#mediruChatProductBar').addClass('d-none');
                    }
                }
                var $box = $('#mediruChatMessages');
                var wasAtBottom = ($box[0].scrollHeight - $box.scrollTop() - $box.outerHeight()) < 60;
                if (!res.messages || !res.messages.length) {
                    $box.html('<div class="mediru-chat-placeholder"><i class="las la-comment-dots"></i><p>@lang("Say hello to the seller! Ask about stock, price, or shipping.")</p></div>');
                    return;
                }
                var html = '';
                res.messages.forEach(function(m) {
                    var cls = (m.sender_type === 'user') ? 'is-user' : 'is-admin';
                    html += '<div class="mediru-msg-row ' + cls + '">' +
                        '<div class="mediru-msg-bubble">' + escapeHtml(m.message) + '</div>' +
                        '<div class="mediru-msg-time">' + escapeHtml(m.time) + '</div>' +
                    '</div>';
                });
                $box.html(html);
                if (!silent || wasAtBottom) {
                    $box.scrollTop($box[0].scrollHeight);
                }
            });
        }

        function sendMessage(text) {
            text = (text || '').trim();
            if (!text || !activeChatId) return;
            var url = routes.send.replace('__ID__', activeChatId);
            $('#mediruChatInput').val('');
            $.ajax({
                url: url,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { message: text },
                success: function() {
                    loadMessages(activeChatId, false);
                    loadChats(true);
                }
            });
        }

        function startProductChat(productId) {
            openWindow();
            $.ajax({
                url: routes.start,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { product_id: productId || '' },
                success: function(res) {
                    if (res.chat) {
                        loadChats(true);
                        selectChat(res.chat.id);
                        $('#mediruChatInput').focus();
                    }
                }
            });
        }

        // Events
        $('#mediruChatLauncher').on('click', function() {
            if ($('#mediruChatWindow').hasClass('d-none')) {
                openWindow();
            } else {
                closeWindow();
            }
        });

        $('#mediruChatClose').on('click', closeWindow);

        $(document).on('click', '.mediru-chat-item', function() {
            selectChat($(this).data('id'));
        });

        $('#mediruStartGeneralChat').on('click', function() {
            startProductChat(null);
        });

        $(document).on('click', '.mediru-chat-seller-btn', function() {
            var pid = $(this).data('product-id');
            startProductChat(pid);
        });

        $('#mediruChatForm').on('submit', function(e) {
            e.preventDefault();
            sendMessage($('#mediruChatInput').val());
        });

        $(document).on('click', '.mediru-quick-chip', function() {
            sendMessage($(this).text());
        });

        // Background unread badge check on page load
        $.get(routes.list, function(res) {
            updateBadge(res.total_unread || 0);
        });
    })(jQuery);
</script>
@else
<script>
    (function($) {
        'use strict';
        $('#mediruChatLauncher, .mediru-chat-seller-btn').on('click', function() {
            $('#mediruChatWindow').toggleClass('d-none');
        });
        $('#mediruChatClose').on('click', function() {
            $('#mediruChatWindow').addClass('d-none');
        });
    })(jQuery);
</script>
@endauth
