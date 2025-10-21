<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'phone',
        'email',
        'address',
        'facebook',
        'instagram',
        'youtube',
        'linkedin',
        'twitter',
    ];

    public static function getSettings()
    {
        return self::first() ?? self::create([
            'company_name' => 'Monrovia Matrix',
            'email' => 'info@monroviamatrix.com',
            'phone' => '+231 1234567890',
        ]);
    }

    
}
