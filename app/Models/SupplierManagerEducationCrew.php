<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationCrew extends Model
{
    protected $table = 'b0365_crew';

    protected $fillable = ['phone_no', 'station_name', 'overtime_ok', 'crew_note', 'language_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
