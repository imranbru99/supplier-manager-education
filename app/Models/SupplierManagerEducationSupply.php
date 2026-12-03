<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerEducationSupply extends Model
{
    protected $table = 'b0365_supply';

    protected $fillable = ['contact_name', 'contract_until', 'quality_ok', 'pack_qty', 'lead_days', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean', 'preferred' => 'boolean'];
}
