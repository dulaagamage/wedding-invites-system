<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeddingInvitation extends Model
{
    protected $table = 'wedding_invitations';
    
    protected $fillable = [
        'token',
        'bride_name',
        'groom_name',
        'wedding_date',
        'wedding_time',
        'venue_address',
        'map_link'
    ];
}