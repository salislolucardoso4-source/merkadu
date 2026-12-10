@extends('admin.layouts.app')

@section('panel')
<div class="card shadow-sm border-0 overflow-hidden admin-chat-card">
    <div class="row g-0 admin-chat-layout">
        {{-- Left Pane: Conversation List --}}
        <div class="col-lg-4 col-md-5 border-end d-flex flex-column admin-chat-sidebar">
            <div class="p-3 border-bottom bg-light">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="search" id="adminChatSearch" class="form-control border-start-0" placeholder="@lang('Search customer or product')...">
                </div>
            </div>
            <div id="adminChatList" class="flex-grow-1 overflow-auto">
                <div class="text-center text-muted py-5 small">@lang('Loading conversations...')</div>
            </div>
        </div>

        {{-- Right Pane: Active Conversation --}}
        <div class="col-lg-8 col-md-7 d-flex flex-column admin-chat-main">
            {{-- Header --}}
            <div id="adminChatHeader" class="p-3 border-bottom bg-white d-none align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <img id="adminChatCustAvatar" src="" alt="" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;">
                    <div>
                        <div id="adminChatCustName" class="fw-bold text-body"></div>
                        <div id="adminChatCustMeta" class="text-muted small"></div>
                    </div>
                </div>
                <div id="adminChatProductChip" class="d-none align-items-center gap-2 bg-warning bg-opacity-10 border border-warning-subtle rounded-3 px-2 py-1">
                    <img id="adminChatProdImg" src="" alt="" class="rounded" style="width: 34px; height: 34px; object-fit: cover;">
                    <div class="small lh-sm">
                        <a id="adminChatProdName" href="#" target="_blank" class="fw-semibold text-decoration-none text-dark d-block"></a>
                        <span id="adminChatProdPrice" class="fw-bold text-danger"></span>
                    </div>
                </div>
            </div>

            {{-- Messages Container --}}
            <div id="adminChatMessages" class="flex-grow-1 overflow-auto p-3 d-flex flex-column gap-2" style="background: #f8fafc;">
                <div class="m-auto text-center text-muted py-5">
                    <i class="las la-comments d-block mb-2" style="font-size: 48px; color: #cbd5e1;"></i>
                    <p class="mb-0">@lang('Select a customer conversation on the left to reply.')</p>
                </div>
            </div>

            {{-- Reply Form --}}
            <form id="adminChatReplyForm" class="p-3 border-top bg-white d-none gap-2 align-items-center">
                <input type="text" id="adminChatReplyInput" class="form-control rounded-pill px-3" placeholder="@lang('Type your reply to customer...')" autocomplete="off" maxlength="2000">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #f97316, #ea580c); border: none;">
                    <i class="las la-paper-plane"></i> @lang('Send')
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .admin-chat-card {
        height: calc(100vh - 205px);
        min-height: 520px;
    }
    .admin-chat-layout,
    .admin-chat-sidebar,
    .admin-chat-main {
        height: 100%;
    }
    .admin-chat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .admin-chat-item:hover {
        background: #fff7ed;
    }
    .admin-chat-item.active {
        background: #ffedd5;
        border-left: 3px solid #ea580c;
    }
    .admin-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 75%;
    }
    .admin-msg-row.is-admin {
        align-self: flex-end;
        align-items: flex-end;
    }
    .admin-msg-row.is-user {
        align-self: flex-start;
        align-items: flex-start;
    }
    .admin-msg-bubble {
        padding: 9px 14px;
        border-radius: 14px;
        font-size: 0.9rem;
        line-height: 1.45;
        word-break: break-word;
    }
    .admin-msg-row.is-admin .admin-msg-bubble {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }
    .admin-msg-row.is-user .admin-msg-bubble {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }
    .admin-msg-time {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 3px;
    }
</style>
@endpush

@push('script')
<script>
    (function($) {
        'use strict';

        var activeChatId = null;
        var csrfToken = "{{ csrf_token() }}";
        var routes = {
            list: "{{ route('admin.chat.list') }}",
            messages: "{{ url('admin/chat') }}/__ID__/messages",
            reply: "{{ url('admin/chat') }}/__ID__/reply"
        };

        function esc(str) {
            return $('<div>').text(str || '').html();
        }

        function loadList(silent) {
            var q = $('#adminChatSearch').val() || '';
            $.get(routes.list, { q: q }, function(res) {
                var $list = $('#adminChatList');
                if (!res.chats || !res.chats.length) {
                    $list.html('<div class="text-center text-muted py-5 small">@lang("No customer chats yet.")</div>');
                    return;
                }
                var html = '';
                res.chats.forEach(function(c) {
                    var active = (activeChatId == c.id) ? ' active' : '';
                    var badge = c.unread_admin > 0 ? '<span class="badge rounded-pill text-bg-danger">' + c.unread_admin + '</span>' : '';
                    html += '<div class="admin-chat-item' + active + '" data-id="' + c.id + '">' +
                        '<img src="' + esc(c.avatar) + '" class="rounded-circle border flex-shrink-0" style="width:42px;height:42px;object-fit:cover;">' +
                        '<div class="flex-grow-1 min-w-0">' +
                            '<div class="d-flex justify-content-between align-items-center">' +
                                '<span class="fw-bold small text-truncate">' + esc(c.customer_name) + '</span>' +
                                '<span class="text-muted" style="font-size:11px;">' + esc(c.last_time) + '</span>' +
                            '</div>' +
                            '<div class="text-primary small fw-semibold text-truncate">' + esc(c.product_name) + '</div>' +
                            '<div class="d-flex justify-content-between align-items-center gap-1">' +
                                '<span class="text-muted small text-truncate">' + esc(c.last_message) + '</span>' +
                                badge +
                            '</div>' +
                        '</div>' +
                    '</div>';
                });
                $list.html(html);
                if (!silent && !activeChatId && res.chats.length) {
                    openChat(res.chats[0].id);
                }
            });
        }

        function openChat(chatId) {
            activeChatId = chatId;
            $('.admin-chat-item').removeClass('active');
            $('.admin-chat-item[data-id="' + chatId + '"]').addClass('active');
            $('#adminChatHeader').removeClass('d-none').addClass('d-flex');
            $('#adminChatReplyForm').removeClass('d-none').addClass('d-flex');
            loadMessages(chatId, false);
        }

        function loadMessages(chatId, silent) {
            var url = routes.messages.replace('__ID__', chatId);
            $.get(url, function(res) {
                if (res.chat) {
                    $('#adminChatCustAvatar').attr('src', res.chat.avatar);
                    $('#adminChatCustName').text(res.chat.customer_name);
                    $('#adminChatCustMeta').text('@' + res.chat.username + (res.chat.email ? ' · ' + res.chat.email : ''));
                    if (res.chat.product_image) {
                        $('#adminChatProdImg').attr('src', res.chat.product_image);
                        $('#adminChatProdName').text(res.chat.product_name).attr('href', res.chat.product_url);
                        $('#adminChatProdPrice').text(res.chat.product_price || '');
                        $('#adminChatProductChip').removeClass('d-none').addClass('d-flex');
                    } else {
                        $('#adminChatProductChip').addClass('d-none').removeClass('d-flex');
                    }
                }
                var $box = $('#adminChatMessages');
                var atBottom = ($box[0].scrollHeight - $box.scrollTop() - $box.outerHeight()) < 60;
                if (!res.messages || !res.messages.length) {
                    $box.html('<div class="m-auto text-center text-muted small">@lang("No messages in this conversation yet.")</div>');
                    return;
                }
                var html = '';
                res.messages.forEach(function(m) {
                    var cls = (m.sender_type === 'admin') ? 'is-admin' : 'is-user';
                    html += '<div class="admin-msg-row ' + cls + '">' +
                        '<div class="admin-msg-bubble">' + esc(m.message) + '</div>' +
                        '<div class="admin-msg-time">' + esc(m.time) + ' · ' + esc(m.date) + '</div>' +
                    '</div>';
                });
                $box.html(html);
                if (!silent || atBottom) {
                    $box.scrollTop($box[0].scrollHeight);
                }
            });
        }

        $(document).on('click', '.admin-chat-item', function() {
            openChat($(this).data('id'));
        });

        $('#adminChatSearch').on('input', function() {
            loadList(true);
        });

        $('#adminChatReplyForm').on('submit', function(e) {
            e.preventDefault();
            var text = ($('#adminChatReplyInput').val() || '').trim();
            if (!text || !activeChatId) return;
            $('#adminChatReplyInput').val('');
            $.ajax({
                url: routes.reply.replace('__ID__', activeChatId),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { message: text },
                success: function() {
                    loadMessages(activeChatId, false);
                    loadList(true);
                }
            });
        });

        loadList(false);
        setInterval(function() {
            loadList(true);
            if (activeChatId) {
                loadMessages(activeChatId, true);
            }
        }, 4000);
    })(jQuery);
</script>
@endpush
