<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    /**
     * Un departamento tiene muchos empleados.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
