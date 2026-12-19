<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = ['vehicle_id', 'title', 'serviced_at', 'cost', 'workshop', 'notes'];

    protected function casts(): array
    {
        return ['serviced_at' => 'date', 'cost' => 'decimal:2'];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
