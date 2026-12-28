<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFlow extends Model
{
    protected $fillable = [
        'name',
        'flow',
    ];

    protected $casts = [
        'flow' => 'array',
    ];
}
