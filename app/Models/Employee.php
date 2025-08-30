<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;
    protected $table = "employees";


    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // jobs
    public function jobs(): HasMany
    {
        return $this->hasMany (Jobs::class);
    }
}
