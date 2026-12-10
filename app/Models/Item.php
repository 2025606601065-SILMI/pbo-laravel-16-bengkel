<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'buy_price',
        'sell_price',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'buy_price' => 'integer',
            'sell_price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function workOrderDetails(): HasMany
    {
        return $this->hasMany(WorkOrderDetail::class);
    }

    public function isPart(): bool
    {
        return $this->category === 'part';
    }

    public function isService(): bool
    {
        return $this->category === 'service';
    }
}