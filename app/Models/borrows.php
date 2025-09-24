<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class borrows extends Model
{
    protected $fillable = [
        'user_id',
        'book_id', 
        'borrowed_at',
        'returned_at'
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function book()
    {
        return $this->belongsTo(\App\Models\books::class, 'book_id');
    }
}
