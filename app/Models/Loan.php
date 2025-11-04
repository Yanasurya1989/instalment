<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_name',
        'total_loan',
        'tenor_months',
        'remaining_loan',
    ];

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }
}
