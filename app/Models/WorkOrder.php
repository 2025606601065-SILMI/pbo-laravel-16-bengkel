<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'vehicle_id',
        'mechanic_id',
        'odometer',
        'complaint',
        'status',
        'total_price',
        'is_paid',
    ];

    protected function casts(): array
    {
        return [
            'odometer' => 'integer',
            'total_price' => 'integer',
            'is_paid' => 'boolean',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(WorkOrderDetail::class);
    }
}