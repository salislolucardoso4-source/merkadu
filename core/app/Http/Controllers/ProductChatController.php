<?php

namespace App\Http\Controllers;

use App\Product;
use App\ProductChat;
use App\ProductChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductChatController extends Controller
{
    public function listChats()
    {
        $user = Auth::user();
        $chats = ProductChat::with(['product'])
            ->where('user_id', $user->id)
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get()
            ->map(function ($chat) {
                return $this->formatChat($chat);
            });

        $totalUnread = $chats->sum('unread_user');

        return response()->json([
            'chats'        => $chats,
            'total_unread' => $totalUnread,
        ]);
    }

    public function startOrGet(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
        ]);

        $user = Auth::user();
        $productId = $request->input('product_id');

        // One thread per (user, product) if product_id given, else general store chat
        $chat = ProductChat::firstOrCreate(
            [
                'user_id'    => $user->id,
                'product_id' => $productId ?: null,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        $chat->load('product');

        return response()->json([
            'chat' => $this->formatChat($chat),
        ]);
    }

    public function messages($chatId)
    {
        $user = Auth::user();
        $chat = ProductChat::with('product')
            ->where('id', $chatId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Mark admin replies as read by customer
        ProductChatMessage::where('chat_id', $chat->id)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($chat->unread_user > 0) {
            $chat->unread_user = 0;
            $chat->save();
        }

        $messages = ProductChatMessage::with('product')
            ->where('chat_id', $chat->id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($m) {
                return $this->formatMessage($m);
            });

        return response()->json([
            'chat'     => $this->formatChat($chat),
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, $chatId)
    {
        $request->validate([
            'message'    => 'required|string|max:2000',
            'product_id' => 'nullable|integer|exists:products,id',
        ]);

        $user = Auth::user();
        $chat = ProductChat::where('id', $chatId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $text = trim($request->input('message'));
        $msg = ProductChatMessage::create([
            'chat_id'     => $chat->id,
            'sender_type' => 'user',
            'sender_id'   => $user->id,
            'product_id'  => $request->input('product_id'),
            'message'     => $text,
            'is_read'     => false,
        ]);

        $chat->last_message = $text;
        $chat->last_message_at = now();
        $chat->unread_admin = $chat->unread_admin + 1;
        $chat->save();

        $msg->load('product');

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($msg),
        ]);
    }

    private function formatChat(ProductChat $chat): array
    {
        $general = \App\GeneralSetting::first();
        $product = $chat->product;

        return [
            'id'              => $chat->id,
            'product_id'      => $chat->product_id,
            'product_name'    => $product ? __($product->name) : __('Store Support'),
            'product_price'   => $product ? ($general->cur_sym . getAmount($product->base_price, 2)) : null,
            'product_image'   => $product ? getImage(imagePath()['product']['path'] . '/thumb_' . $product->main_image, imagePath()['product']['thumb']) : asset('assets/images/logoIcon/logo.png'),
            'product_url'     => $product ? route('product.detail', ['id' => $product->id, 'slug' => slug($product->name)]) : url('/'),
            'last_message'    => $chat->last_message ?: __('Start a conversation...'),
            'last_time'       => $chat->last_message_at ? $chat->last_message_at->format('H:i') : '',
            'unread_user'     => (int) $chat->unread_user,
        ];
    }

    private function formatMessage(ProductChatMessage $m): array
    {
        $general = \App\GeneralSetting::first();
        $prod = $m->product;

        return [
            'id'          => $m->id,
            'sender_type' => $m->sender_type,
            'message'     => $m->message,
            'time'        => $m->created_at ? $m->created_at->format('H:i') : '',
            'date'        => $m->created_at ? $m->created_at->format('d M Y') : '',
            'is_read'     => (bool) $m->is_read,
            'product'     => $prod ? [
                'id'    => $prod->id,
                'name'  => __($prod->name),
                'price' => $general->cur_sym . getAmount($prod->base_price, 2),
                'image' => getImage(imagePath()['product']['path'] . '/thumb_' . $prod->main_image, imagePath()['product']['thumb']),
                'url'   => route('product.detail', ['id' => $prod->id, 'slug' => slug($prod->name)]),
            ] : null,
        ];
    }
}
