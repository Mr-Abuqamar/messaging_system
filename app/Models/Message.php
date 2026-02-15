<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'recepient_id', 'parent_id', 'subject', 'content'];

    public function sender() {
        return $this->belongsTo(User::class);
    }

    public function recepient() {
        return $this->belongsTo(User::class);
    }

    public function parent() {
        return $this->belongsTo(Message::class);
    }

    public function reply() {
        return $this->hasMany(Message::class, 'parent_id');
    }

    public function attachment() {
        return $this->hasMany(Attachment::class);
    }


}