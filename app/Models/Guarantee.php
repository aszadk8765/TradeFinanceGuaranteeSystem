<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guarantee extends Model
{
    protected $fillable = [
    'reference_id',
    'type',
    'amount',
    'currency',
    'valid_until',
    'applicant_name',
    'applicant_address',
    'beneficiary_name',
    'beneficiary_address',
    'status'
];
}
