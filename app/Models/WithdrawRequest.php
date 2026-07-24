<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'tutor_id',
        'amount',
        'method',
        'details',
        'status',
    ];

    /**
     * Get the tutor who made this request.
     */
    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }
}
