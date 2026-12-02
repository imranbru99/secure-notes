<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecureNote extends Model
{
    protected $table = 'secure_notes';

    protected $fillable = ['topic', 'body', 'locked', 'opened_on'];

    protected $casts = ['locked' => 'boolean', 'opened_on' => 'date'];
}
