<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationDiary extends Model
{
    protected $table = 'b0365_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'severity', 'minutes_spent', 'cost_impact'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
