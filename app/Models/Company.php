<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name', 'industry', 'phone', 'email', 'website', 'address', 'notes', 'assigned_user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
