<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['user_id', 'title', 'model', 'status'];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }
}
