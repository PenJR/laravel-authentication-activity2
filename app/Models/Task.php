<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes; // Enable soft deletes

    protected $fillable = [
        'user_id',
        'title',
    ];

    protected $dates = ['deleted_at']; // To handle the deleted_at column
}

