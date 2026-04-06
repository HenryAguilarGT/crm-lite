<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['contact_id', 'company_id', 'assigned_user_id', 'title', 'estimated_value', 'stage', 'status', 'expected_close_date', 'notes'];

    protected $casts = [
        'expected_close_date' => 'date',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
