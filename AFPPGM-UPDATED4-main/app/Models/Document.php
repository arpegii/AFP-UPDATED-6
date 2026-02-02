<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

protected $fillable = [
    'document_number',
    'title',
    'content',
    'type',
    'sender_unit',
    'receiver_unit',
    'unit',
    'file_path',
    'user_id',
];


    public function user()
    {
    return $this->belongsTo(User::class, 'user_id');
    }
}
