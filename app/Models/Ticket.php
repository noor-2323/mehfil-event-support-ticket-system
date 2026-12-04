<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'email',
        'event_type',
        'message',
    ];

    /**
     * Check whether an open ticket is overdue by more than 24 hours.
     */
    public function getIsOverdueAttribute()
    {
        return $this->status === 'Open'
            && $this->created_at->lt(now()->subHours(24));
    }

    public function replies()
    {
        return $this->hasMany(Reply::class);
    }
}