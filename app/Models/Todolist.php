<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todolist extends Model
{
 protected $fillable = [
    'user_id',
    'title',
    'description',
    'is_done',
    'completed_at',
];
protected $casts = [
        'completed_at' => 'datetime',
        'is_done' => 'boolean',
    ];

}
