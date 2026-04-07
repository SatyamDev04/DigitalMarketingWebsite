<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'consented_at',
        'ip_address',
    ];

    protected $casts = [
        'consented_at' => 'datetime',
    ];
}

