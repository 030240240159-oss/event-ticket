<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'order_item_id',
        'ticket_type_id',
        'token',
        'status',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }

    public function checkIns()
    {
        return $this->hasMany(CheckIn::class);
    }
}