<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
        'status',
        'user_agent',
        'ip_hash',
    ];

    /** Store only hashed IP – never raw */
    public static function hashIp(string $ip): string
    {
        return hash('sha256', $ip);
    }
}
