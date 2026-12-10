<?php

namespace App\Models;

use App\Domain\Vehicle\AbstractServiceSchedule;
use App\Domain\Vehicle\CarServiceSchedule;
use App\Domain\Vehicle\MotorcycleServiceSchedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'plate_number',
        'vehicle_type',
        'brand',
        'model',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function isCar(): bool
    {
        return $this->vehicle_type === 'mobil';
    }

    public function toServiceSchedule(?int $odometer = 0): AbstractServiceSchedule
    {
        if ($this->isCar()) {
            return new CarServiceSchedule((string) $this->plate_number, $odometer ?? 0);
        }

        return new MotorcycleServiceSchedule((string) $this->plate_number, $odometer ?? 0);
    }
}
