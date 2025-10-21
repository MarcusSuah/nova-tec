<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'logo',
        'order',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($client) {
            if ($client->logo) {
                Storage::disk('public')->delete($client->logo);
            }
        });
    }
}
