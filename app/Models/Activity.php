<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;  // ← esto faltaba

class Activity extends Model
{
    protected $fillable = [
        'subject_id', 'type', 'title',
        'grade', 'max_grade', 'activity_date', 'notes'
    ];

    protected $casts = ['activity_date' => 'date'];

    public function subject(): BelongsTo  // ← usar el import correcto
    {
        return $this->belongsTo(Subject::class);
    }

    public function getPercentageAttribute(): float
    {
        return ($this->max_grade > 0)
            ? round(($this->grade / $this->max_grade) * 100, 1)
            : 0;
    }

    
}