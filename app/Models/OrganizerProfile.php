<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'org_name',
        'phone',
        'status',
        'reject_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}