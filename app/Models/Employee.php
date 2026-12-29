<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'position',
        'hire_date',
        'is_active',
        'department_id',
    ];

    /**
     * Un empleado pertenece a un departamento.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
