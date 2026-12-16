<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['exam_id', 'name', 'days_of_week', 'specific_date'])]
class Subject extends Model
{
    protected function casts(): array
    {
        return [
            'days_of_week' => 'array',
        ];
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}