<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationCash extends Model
{
    protected $table = 'b0365_cash';

    protected $fillable = ['currency_code', 'money_note', 'due_on', 'net_amount', 'paid_amount', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
