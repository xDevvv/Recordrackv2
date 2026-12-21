<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $guarded = ['id'];

    public const ROSTER = ['student_number', 'first_name', 'middle_name', 'last_name', 'gender', 'pe_shirt', 'pe_pants', 'polo_blouse', 'slacks_skirt', 'shoes'];

    /** @return BelongsTo<Section, $this> */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
