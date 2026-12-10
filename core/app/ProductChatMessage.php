<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductChatMessage extends Model
{
    protected $guarded = ['id'];

    public function chat()
    {
        return $this->belongsTo(ProductChat::class, 'chat_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
