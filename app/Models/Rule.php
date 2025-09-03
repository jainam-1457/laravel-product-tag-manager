<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'conditions', 'apply_tags'
    ];

    protected $casts = [
        'conditions' => 'array',
    ];
}
