<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quantity',
        'sold',
        'reserved',
        'sale_start',
        'sale_end',
    ];

    protected $casts = [
        'price' => 'decimal:0',
        'sale_start' => 'datetime',
        'sale_end' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function availableQuantity(): int
    {
        return $this->quantity - $this->sold - $this->reserved;
    }
}