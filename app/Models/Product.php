<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name', 'brand', 'price', 'current_stock_sacks', 
        'current_stock_pieces', 'critical_level_sacks', 'critical_level_pieces', 'is_active'
    ];

    // Add date casting for timestamps
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalStockAttribute()
    {
        return [
            'sacks' => $this->current_stock_sacks,
            'pieces' => $this->current_stock_pieces
        ];
    }

    // Updated to only check critical level for units that have stock
    public function getIsCriticalAttribute()
    {
        // Check if product has sacks and they are critical
        $sacksCritical = $this->current_stock_sacks > 0 && 
                         $this->current_stock_sacks <= $this->critical_level_sacks;
        
        // Check if product has pieces and they are critical  
        $piecesCritical = $this->current_stock_pieces > 0 && 
                          $this->current_stock_pieces <= $this->critical_level_pieces;
        
        return $sacksCritical || $piecesCritical;
    }

    // New method to get which specific unit is critical
    public function getCriticalUnitsAttribute()
    {
        $criticalUnits = [];
        
        if ($this->current_stock_sacks > 0 && $this->current_stock_sacks <= $this->critical_level_sacks) {
            $criticalUnits[] = 'sacks';
        }
        
        if ($this->current_stock_pieces > 0 && $this->current_stock_pieces <= $this->critical_level_pieces) {
            $criticalUnits[] = 'pieces';
        }
        
        return $criticalUnits;
    }

    // Check if specific unit is critical
    public function isUnitCritical($unit)
    {
        switch ($unit) {
            case 'sack':
                return $this->current_stock_sacks > 0 && 
                       $this->current_stock_sacks <= $this->critical_level_sacks;
            case 'piece':
                return $this->current_stock_pieces > 0 && 
                       $this->current_stock_pieces <= $this->critical_level_pieces;
            default:
                return false;
        }
    }
}