<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    public const STATUSES = [
        'ready' => 'V uporabi',
        'maintenance' => 'Na servisu',
        'inactive' => 'Izven uporabe',
    ];

    protected $fillable = ['call_sign', 'name', 'registration', 'year', 'status'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
