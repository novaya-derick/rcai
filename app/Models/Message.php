<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['name', 'contact', 'topic', 'message', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];
}
