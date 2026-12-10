<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductChat extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function messages()
    {
        return $this->hasMany(ProductChatMessage::class, 'chat_id')->orderBy('id', 'asc');
    }
}
