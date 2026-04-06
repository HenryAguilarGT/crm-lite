<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['company_name', 'owner_name', 'email', 'phone', 'logo'];

    public static function getSettings()
    {
        $settings = self::first();
        if (! $settings) {
            $settings = self::create([
                'company_name' => 'Mi Empresa',
            ]);
        }

        return $settings;
    }
}
