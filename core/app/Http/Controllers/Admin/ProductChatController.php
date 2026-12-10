<?php

namespace App\Http\Controllers\Admin;

use App\GeneralSetting;
use App\Http\Controllers\Controller;
use App\ProductChat;
use App\ProductChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductChatController extends Controller
{
    public function index()
    {
        $page_title = 'Customer Chat';
        return view('admin.chat.index', compact('page_title'));
    }

    public function listChats(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $query = ProductChat::with(['user', 'product'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%$search%")
                        ->orWhere('firstname', 'like', "%$search%")
                        ->orWhere('lastname', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                })->orWhereHas('product', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%$search%");
                });
            });
        }

        $general = GeneralSetting::first();
        $chats = $query->limit(100)->get()->map(function ($chat) use ($general) {
            $user = $chat->user;
            $prod = $chat->product;
            return [
                'id'            => $chat->id,
                'customer_name' => $user ? trim($user->firstname . ' ' . $user->lastname) ?: $user->username : 'Customer',
                'username'      => $user ? $user->username : '-',
                'email'         => $user ? $user->email : '',
                'avatar'        => $user ? getAvatar('assets/images/user/profile/' . $user->image) : asset('assets/images/avatar.png'),
                'product_id'    => $chat->product_id,
                'product_name'  => $prod ? $prod->name : 'General Inquiry',
                'product_price' => $prod ? ($general->cur_sym . getAmount($prod->base_price, 2)) : null,
                'product_image' => $prod ? getImage(imagePath()['product']['path'] . '/thumb_' . $prod->main_image, imagePath()['product']['thumb']) : null,
                'product_url'   => $prod ? route('product.detail', ['id' => $prod->id, 'slug' => slug($prod->name)]) : null,
                'last_message'  => $chat->last_message ?: 'No messages yet',
                'last_time'     => $chat->last_message_at ? $chat->last_message_at->diffForHumans() : '',
                'unread_admin'  => (int) $chat->unread_admin,
            ];
        });

        return response()->json([
            'chats'        => $chats,
            'total_unread' => $chats->sum('unread_admin'),
        ]);
    }

    public function messages($chatId)
    {
        $chat = ProductChat::with(['user', 'product'])->findOrFail($chatId);

        // Mark customer messages as read by admin
        ProductChatMessage::where('chat_id', $chat->id)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($chat->unread_admin > 0) {
            $chat->unread_admin = 0;
            $chat->save();
        }

        $general = GeneralSetting::first();
        $messages = ProductChatMessage::with('product')
            ->where('chat_id', $chat->id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($m) use ($general) {
                $prod = $m->product;
                return [
                    'id'          => $m->id,
                    'sender_type' => $m->sender_type,
                    'message'     => $m->message,
                    'time'        => $m->created_at ? $m->created_at->format('H:i') : '',
                    'date'        => $m->created_at ? $m->created_at->format('d M Y') : '',
                    'product'     => $prod ? [
                        'name'  => $prod->name,
                        'price' => $general->cur_sym . getAmount($prod->base_price, 2),
                        'image' => getImage(imagePath()['product']['path'] . '/thumb_' . $prod->main_image, imagePath()['product']['thumb']),
                        'url'   => route('product.detail', ['id' => $prod->id, 'slug' => slug($prod->name)]),
                    ] : null,
                ];
            });

        $user = $chat->user;
        $prod = $chat->product;

        return response()->json([
            'chat' => [
                'id'            => $chat->id,
                'customer_name' => $user ? (trim($user->firstname . ' ' . $user->lastname) ?: $user->username) : 'Customer',
                'username'      => $user ? $user->username : '-',
                'email'         => $user ? $user->email : '',
                'avatar'        => $user ? getAvatar('assets/images/user/profile/' . $user->image) : asset('assets/images/avatar.png'),
                'product_name'  => $prod ? $prod->name : 'General Inquiry',
                'product_price' => $prod ? ($general->cur_sym . getAmount($prod->base_price, 2)) : null,
                'product_image' => $prod ? getImage(imagePath()['product']['path'] . '/thumb_' . $prod->main_image, imagePath()['product']['thumb']) : null,
                'product_url'   => $prod ? route('product.detail', ['id' => $prod->id, 'slug' => slug($prod->name)]) : null,
            ],
            'messages' => $messages,
        ]);
    }

    public function reply(Request $request, $chatId)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $chat = ProductChat::findOrFail($chatId);
        $admin = Auth::guard('admin')->user();
        $text = trim($request->input('message'));

        $msg = ProductChatMessage::create([
            'chat_id'     => $chat->id,
            'sender_type' => 'admin',
            'sender_id'   => $admin->id,
            'message'     => $text,
            'is_read'     => false,
        ]);

        $chat->last_message = $text;
        $chat->last_message_at = now();
        $chat->unread_user = $chat->unread_user + 1;
        $chat->save();

        return response()->json([
            'success' => true,
            'message' => [
                'id'          => $msg->id,
                'sender_type' => 'admin',
                'message'     => $msg->message,
                'time'        => $msg->created_at ? $msg->created_at->format('H:i') : '',
                'date'        => $msg->created_at ? $msg->created_at->format('d M Y') : '',
                'product'     => null,
            ],
        ]);
    }
}
