<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;  // ← esto faltaba

class Subject extends Model
{
    protected $fillable = ['name', 'teacher', 'color'];

    public function activities(): HasMany  // ← usar el import correcto
    {
        return $this->hasMany(Activity::class);
    }

    public function getAverageAttribute(): float|null
    {
        return $this->activities->avg('grade');
    }

    
}

