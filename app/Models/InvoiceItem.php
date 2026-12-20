<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id', 'menu_item_id', 'item_name',
        'unit_price', 'quantity', 'amount',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'amount'     => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}