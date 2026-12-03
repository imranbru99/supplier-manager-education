<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationRecord extends Model
{
    protected $table = 'b0365_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'present_flag', 'priority_band', 'money_amount'];

    protected $casts = ['session_on' => 'date', 'present_flag' => 'boolean', 'money_amount' => 'decimal:2'];
}
