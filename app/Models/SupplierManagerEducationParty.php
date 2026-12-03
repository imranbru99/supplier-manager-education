<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationParty extends Model
{
    protected $table = 'b0365_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'window_start', 'sequence_no'];

    protected $casts = ['enrolled_on' => 'date', 'window_start' => 'datetime'];
}
