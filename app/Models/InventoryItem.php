<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'name', 'category', 'unit', 'quantity_in_stock',
        'minimum_stock_level', 'quantity_per_test',
        'expiry_date', 'supplier_name', 'unit_cost',
        'status', 'added_by',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
        ];
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    // Auto-update status based on stock level
    public function updateStatus(): void
    {
        if ($this->quantity_in_stock <= 0) {
            $this->status = 'out_of_stock';
        } elseif ($this->quantity_in_stock <= $this->minimum_stock_level) {
            $this->status = 'low_stock';
        } else {
            $this->status = 'available';
        }
        $this->save();
    }
}