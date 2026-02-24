<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'user_id',
        'symptoms',
        'current_medications',
        'description',
        'answers',
        'status',
        'prescription_image',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }
}
