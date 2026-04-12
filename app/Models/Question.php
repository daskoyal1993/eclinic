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
        'approved_at',
        'prescribed_at',
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }
    //..only pending question can be editiable....
    public function isEditable()
    {
        return $this->status === 'pending';
    }
    //automatically convert json to array.. model property
    protected $casts = [
        'answers' => 'array',
        'approved_at' => 'datetime',
        'prescribed_at' => 'datetime',
    ];
}
