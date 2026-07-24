<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $fillable = [
        'user_id',
        'medical_specialization',
        'personal_brief',
        'status',
    ];

    /**
     * Get the user that owns the tutor profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the courses that the tutor teaches.
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get the withdrawal requests for the tutor.
     */
    public function withdrawRequests()
    {
        return $this->hasMany(WithdrawRequest::class);
    }
}
